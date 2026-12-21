import { cookies } from "next/headers";
import { getDB, getSettings } from "./db";
import type { CartItem, CartState, CartTotals, Coupon, OrderItem } from "./types";
import { resolveImageUrl } from "./utils";

const CART_COOKIE = "aurixc_cart_id";

function generateCartId(): string {
  const bytes = new Uint8Array(16);
  crypto.getRandomValues(bytes);
  return Array.from(bytes, (b) => b.toString(16).padStart(2, "0")).join("");
}

export async function getOrCreateCartId(): Promise<string> {
  const cookieStore = await cookies();
  let cartId = cookieStore.get(CART_COOKIE)?.value;
  if (!cartId) {
    cartId = generateCartId();
    cookieStore.set(CART_COOKIE, cartId, {
      httpOnly: true,
      sameSite: "lax",
      secure: process.env.NODE_ENV === "production",
      path: "/",
      maxAge: 60 * 60 * 24 * 30,
    });
  }
  return cartId;
}

export async function getCartState(): Promise<CartState> {
  const cookieStore = await cookies();
  const cartId = cookieStore.get(CART_COOKIE)?.value;
  if (!cartId) {
    return { items: {}, coupon_code: null, pending_order_number: null };
  }

  const db = getDB();
  const row = await db
    .prepare("SELECT items_json, coupon_code, pending_order_number FROM carts WHERE id = ?")
    .bind(cartId)
    .first<{ items_json: string; coupon_code: string | null; pending_order_number: string | null }>();

  if (!row) {
    return { items: {}, coupon_code: null, pending_order_number: null };
  }

  try {
    const items = JSON.parse(row.items_json || "{}") as Record<string, CartItem>;
    return {
      items,
      coupon_code: row.coupon_code,
      pending_order_number: row.pending_order_number,
    };
  } catch {
    return { items: {}, coupon_code: null, pending_order_number: null };
  }
}

export async function saveCartState(state: CartState): Promise<void> {
  const cartId = await getOrCreateCartId();
  const db = getDB();
  await db
    .prepare(
      `INSERT INTO carts (id, items_json, coupon_code, pending_order_number, updated_at)
       VALUES (?, ?, ?, ?, datetime('now'))
       ON CONFLICT(id) DO UPDATE SET
         items_json = excluded.items_json,
         coupon_code = excluded.coupon_code,
         pending_order_number = excluded.pending_order_number,
         updated_at = datetime('now')`
    )
    .bind(cartId, JSON.stringify(state.items), state.coupon_code, state.pending_order_number)
    .run();
}

export async function clearCart(): Promise<void> {
  await saveCartState({ items: {}, coupon_code: null, pending_order_number: null });
}

export function isCouponValidFor(coupon: Coupon, subtotal: number): boolean {
  if (!coupon.is_active) return false;
  if (coupon.expires_at && new Date(coupon.expires_at).getTime() < Date.now()) return false;
  if (coupon.usage_limit !== null && coupon.used_count >= coupon.usage_limit) return false;
  if (coupon.min_spend !== null && subtotal < coupon.min_spend) return false;
  return true;
}

export function calculateCouponDiscount(coupon: Coupon, subtotal: number): number {
  if (!isCouponValidFor(coupon, subtotal)) return 0;
  if (coupon.type === "percent") {
    let discount = Math.round(((subtotal * coupon.value) / 100) * 100) / 100;
    if (coupon.max_discount !== null && discount > coupon.max_discount) {
      discount = coupon.max_discount;
    }
    return discount;
  }
  return Math.min(coupon.value, subtotal);
}

export async function getCartTotals(): Promise<CartTotals> {
  const state = await getCartState();
  const settings = await getSettings();
  const items = Object.values(state.items);
  const count = items.reduce((sum, item) => sum + item.quantity, 0);
  const subtotal = items.reduce((sum, item) => sum + item.price * item.quantity, 0);

  let discount = 0;
  let validCouponCode: string | null = null;

  if (state.coupon_code && subtotal > 0) {
    const db = getDB();
    const coupon = await db
      .prepare("SELECT * FROM coupons WHERE code = ?")
      .bind(state.coupon_code.toUpperCase())
      .first<Coupon>();
    if (coupon && isCouponValidFor(coupon, subtotal)) {
      discount = calculateCouponDiscount(coupon, subtotal);
      validCouponCode = coupon.code;
    }
  }

  const freeShippingThreshold = Number(settings.free_shipping_threshold || 3000);
  const standardShipping = Number(settings.shipping_cost_standard || 60);
  const shippingFee = subtotal === 0 || subtotal >= freeShippingThreshold ? 0 : standardShipping;
  const total = Math.max(0, subtotal - discount + shippingFee);

  return {
    items,
    count,
    subtotal,
    discount,
    coupon_code: validCouponCode,
    shippingFee,
    freeShippingThreshold,
    total,
  };
}

export async function restoreCartFromOrder(orderNumber: string): Promise<boolean> {
  const db = getDB();
  const order = await db
    .prepare("SELECT id, order_number, coupon_code FROM orders WHERE order_number = ?")
    .bind(orderNumber)
    .first<{ id: number; order_number: string; coupon_code: string | null }>();

  if (!order) return false;
  const { results: orderItems } = await db
    .prepare("SELECT * FROM order_items WHERE order_id = ?")
    .bind(order.id)
    .all<OrderItem>();

  if (!orderItems.length) return false;

  const state = await getCartState();
  if (Object.keys(state.items).length === 0) {
    const items: Record<string, CartItem> = {};
    for (const item of orderItems) {
      const size = item.size || "Standard";
      const color = item.color || "Default";
      const key = `${item.product_id ?? item.id}-${size}-${color}`.toLowerCase().replace(/\s+/g, "_");
      items[key] = {
        key,
        product_id: item.product_id ?? 0,
        name: item.product_name,
        slug: "",
        price: item.price,
        image: resolveImageUrl(item.product_image),
        quantity: item.quantity,
        size,
        color,
      };
    }
    state.items = items;
    state.coupon_code = order.coupon_code;
  }
  state.pending_order_number = order.order_number;
  await saveCartState(state);
  return true;
}

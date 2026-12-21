import { NextRequest, NextResponse } from "next/server";
import { getCurrentUser } from "@/lib/auth";
import { clearCart, getCartState, getCartTotals, saveCartState } from "@/lib/cart";
import { getDB } from "@/lib/db";
import { generateOrderNumber } from "@/lib/utils";

export async function POST(req: NextRequest): Promise<Response> {
  const totals = await getCartTotals();
  if (totals.items.length === 0) {
    return NextResponse.json({ error: "Your bag is empty." }, { status: 400 });
  }

  const body = (await req.json().catch(() => ({}))) as {
    customer_name?: string;
    customer_email?: string;
    customer_phone?: string;
    shipping_address?: string;
    shipping_city?: string;
    shipping_postal_code?: string;
    order_notes?: string;
    payment_method?: "cod" | "shurjopay";
    terms_agreement?: boolean;
  };

  if (
    !body.customer_name?.trim() ||
    !body.customer_email?.trim() ||
    !body.customer_phone?.trim() ||
    !body.shipping_address?.trim() ||
    !body.shipping_city?.trim()
  ) {
    return NextResponse.json({ error: "Please fill in all required customer and delivery fields." }, { status: 422 });
  }
  if (!body.terms_agreement) {
    return NextResponse.json(
      { error: "You must agree to the Terms & Conditions, Privacy Policy, and Return Policy." },
      { status: 422 }
    );
  }
  const paymentMethod = body.payment_method === "shurjopay" ? "shurjopay" : "cod";

  const user = await getCurrentUser();
  const db = getDB();
  const orderNumber = generateOrderNumber();

  if (totals.coupon_code) {
    await db
      .prepare("UPDATE coupons SET used_count = used_count + 1, updated_at = datetime('now') WHERE code = ?")
      .bind(totals.coupon_code)
      .run();
  }

  const insertOrder = await db
    .prepare(
      `INSERT INTO orders (
        order_number, user_id, customer_name, customer_email, customer_phone,
        shipping_address, shipping_city, shipping_postal_code, shipping_country,
        subtotal, shipping_fee, discount_amount, coupon_code, total_amount,
        payment_method, payment_status, status, order_notes
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Bangladesh', ?, ?, ?, ?, ?, ?, 'pending', 'pending', ?)`
    )
    .bind(
      orderNumber,
      user?.id ?? null,
      body.customer_name.trim(),
      body.customer_email.trim(),
      body.customer_phone.trim(),
      body.shipping_address.trim(),
      body.shipping_city.trim(),
      body.shipping_postal_code?.trim() || null,
      totals.subtotal,
      totals.shippingFee,
      totals.discount,
      totals.coupon_code,
      totals.total,
      paymentMethod,
      body.order_notes?.trim() || null
    )
    .run();

  const orderId = Number(insertOrder.meta.last_row_id);

  const itemStmts = totals.items.map((item) =>
    db
      .prepare(
        `INSERT INTO order_items (
          order_id, product_id, product_name, product_image, size, color, price, quantity, subtotal
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`
      )
      .bind(
        orderId,
        item.product_id || null,
        item.name,
        item.image,
        item.size,
        item.color,
        item.price,
        item.quantity,
        item.price * item.quantity
      )
  );
  if (itemStmts.length > 0) {
    await db.batch(itemStmts);
  }

  if (paymentMethod === "shurjopay") {
    const state = await getCartState();
    state.pending_order_number = orderNumber;
    await saveCartState(state);
    return NextResponse.json({
      order_number: orderNumber,
      redirect_url: `/payment/shurjopay/initiate/${orderNumber}`,
    });
  }

  await clearCart();
  return NextResponse.json({
    order_number: orderNumber,
    redirect_url: `/order/success/${orderNumber}`,
  });
}

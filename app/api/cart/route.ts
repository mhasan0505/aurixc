import { NextRequest, NextResponse } from "next/server";
import { getCartState, getCartTotals, saveCartState } from "@/lib/cart";
import { getDB, mapProductRow } from "@/lib/db";
import { getEffectivePrice, resolveImageUrl } from "@/lib/utils";

export async function GET(): Promise<Response> {
  const totals = await getCartTotals();
  return NextResponse.json(totals);
}

export async function POST(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as {
    product_id?: number;
    quantity?: number;
    size?: string;
    color?: string;
  };

  const productId = Number(body.product_id);
  const quantity = Math.max(1, Number(body.quantity || 1));
  if (!productId) {
    return NextResponse.json({ error: "Product ID is required." }, { status: 400 });
  }

  const db = getDB();
  const row = await db
    .prepare("SELECT * FROM products WHERE id = ? AND is_active = 1")
    .bind(productId)
    .first<Record<string, unknown>>();

  if (!row) {
    return NextResponse.json({ error: "Product not found." }, { status: 404 });
  }

  const product = mapProductRow(row);
  const size = body.size?.trim() || product.sizes[0] || "Standard";
  const color = body.color?.trim() || product.colors[0] || "Default";
  const key = `${product.id}-${size}-${color}`.toLowerCase().replace(/\s+/g, "_");

  const state = await getCartState();
  if (state.items[key]) {
    state.items[key].quantity += quantity;
  } else {
    state.items[key] = {
      key,
      product_id: product.id,
      name: product.name,
      slug: product.slug,
      price: getEffectivePrice(product.price, product.sale_price),
      image: resolveImageUrl(product.featured_image),
      quantity,
      size,
      color,
    };
  }

  await saveCartState(state);
  const totals = await getCartTotals();
  return NextResponse.json({ message: "Added to bag.", ...totals });
}

export async function PATCH(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as {
    quantities?: Record<string, number>;
  };

  const quantities = body.quantities;
  if (!quantities || typeof quantities !== "object") {
    return NextResponse.json({ error: "Invalid quantities payload." }, { status: 400 });
  }

  const state = await getCartState();
  for (const [key, qty] of Object.entries(quantities)) {
    if (state.items[key]) {
      const parsed = Math.max(1, Math.floor(Number(qty) || 1));
      state.items[key].quantity = parsed;
    }
  }

  await saveCartState(state);
  const totals = await getCartTotals();
  return NextResponse.json({ message: "Bag updated.", ...totals });
}

export async function DELETE(req: NextRequest): Promise<Response> {
  const key = req.nextUrl.searchParams.get("key");
  if (!key) {
    return NextResponse.json({ error: "Cart item key is required." }, { status: 400 });
  }

  const state = await getCartState();
  delete state.items[key];
  await saveCartState(state);
  const totals = await getCartTotals();
  return NextResponse.json({ message: "Item removed from bag.", ...totals });
}

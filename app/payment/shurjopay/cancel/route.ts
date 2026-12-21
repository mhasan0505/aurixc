import { NextRequest, NextResponse } from "next/server";
import { getCartState, restoreCartFromOrder } from "@/lib/cart";
import { getDB } from "@/lib/db";
import type { Order } from "@/lib/types";

async function handleCancel(req: NextRequest): Promise<Response> {
  let spOrderId = req.nextUrl.searchParams.get("order_id");
  if (!spOrderId && req.method === "POST") {
    const form = await req.formData().catch(() => null);
    spOrderId = form?.get("order_id")?.toString() ?? null;
  }

  const db = getDB();
  let order: Order | null = null;
  if (spOrderId) {
    order =
      (await db.prepare("SELECT * FROM orders WHERE shurjopay_order_id = ?").bind(spOrderId).first<Order>()) ||
      (await db.prepare("SELECT * FROM orders WHERE order_number = ?").bind(spOrderId).first<Order>());
  }
  if (!order) {
    const state = await getCartState();
    if (state.pending_order_number) {
      order = await db
        .prepare("SELECT * FROM orders WHERE order_number = ?")
        .bind(state.pending_order_number)
        .first<Order>();
    }
  }

  if (order) {
    if (order.payment_status === "pending") {
      await db
        .prepare("UPDATE orders SET payment_status = 'cancelled', updated_at = datetime('now') WHERE id = ?")
        .bind(order.id)
        .run();
    }
    await restoreCartFromOrder(order.order_number);
    const url = new URL("/checkout", req.url);
    url.searchParams.set("order", order.order_number);
    url.searchParams.set("info", "Payment was cancelled. Your bag has been restored.");
    return NextResponse.redirect(url);
  }

  return NextResponse.redirect(new URL("/cart?info=Payment+cancelled", req.url));
}

export async function GET(req: NextRequest): Promise<Response> {
  return handleCancel(req);
}

export async function POST(req: NextRequest): Promise<Response> {
  return handleCancel(req);
}

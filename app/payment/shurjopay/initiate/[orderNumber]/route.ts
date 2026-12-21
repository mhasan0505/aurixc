import { NextRequest, NextResponse } from "next/server";
import { restoreCartFromOrder } from "@/lib/cart";
import { getDB } from "@/lib/db";
import { initiateShurjopayPayment } from "@/lib/shurjopay";
import type { Order } from "@/lib/types";

export async function GET(
  req: NextRequest,
  context: { params: Promise<{ orderNumber: string }> }
): Promise<Response> {
  const { orderNumber } = await context.params;
  const db = getDB();
  const order = await db
    .prepare("SELECT * FROM orders WHERE order_number = ?")
    .bind(orderNumber)
    .first<Order>();

  if (!order) {
    return NextResponse.redirect(new URL("/cart", req.url));
  }
  if (order.payment_status === "paid") {
    return NextResponse.redirect(new URL(`/order/success/${order.order_number}`, req.url));
  }

  const clientIp = req.headers.get("cf-connecting-ip") || req.headers.get("x-forwarded-for")?.split(",")[0]?.trim() || "127.0.0.1";
  const result = await initiateShurjopayPayment(order, req.nextUrl.origin, clientIp);

  if (result.status === "success" && result.checkout_url) {
    if (result.sp_order_id) {
      await db
        .prepare("UPDATE orders SET shurjopay_order_id = ?, updated_at = datetime('now') WHERE id = ?")
        .bind(result.sp_order_id, order.id)
        .run();
    }
    return NextResponse.redirect(result.checkout_url);
  }

  await restoreCartFromOrder(order.order_number);
  const url = new URL("/checkout", req.url);
  url.searchParams.set("order", order.order_number);
  url.searchParams.set("error", result.message || "Payment gateway could not be reached.");
  return NextResponse.redirect(url);
}

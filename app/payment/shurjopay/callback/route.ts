import { NextRequest, NextResponse } from "next/server";
import { clearCart, restoreCartFromOrder } from "@/lib/cart";
import { getDB } from "@/lib/db";
import { verifyShurjopayPayment } from "@/lib/shurjopay";
import type { Order } from "@/lib/types";

async function handleCallback(req: NextRequest): Promise<Response> {
  let spOrderId = req.nextUrl.searchParams.get("order_id");
  if (!spOrderId && req.method === "POST") {
    const contentType = req.headers.get("content-type") || "";
    if (contentType.includes("application/json")) {
      const json = (await req.json().catch(() => ({}))) as { order_id?: string };
      spOrderId = json.order_id ?? null;
    } else {
      const form = await req.formData().catch(() => null);
      spOrderId = form?.get("order_id")?.toString() ?? null;
    }
  }

  if (!spOrderId) {
    return NextResponse.redirect(new URL("/?error=Missing+payment+reference", req.url));
  }

  const verification = await verifyShurjopayPayment(spOrderId);
  const db = getDB();

  let order: Order | null = null;
  if (verification.customer_order_id) {
    order = await db
      .prepare("SELECT * FROM orders WHERE order_number = ?")
      .bind(verification.customer_order_id)
      .first<Order>();
  }
  if (!order) {
    order = await db
      .prepare("SELECT * FROM orders WHERE shurjopay_order_id = ?")
      .bind(spOrderId)
      .first<Order>();
  }

  if (!order) {
    return NextResponse.redirect(new URL("/?error=Order+not+found+for+payment", req.url));
  }

  if (verification.success) {
    const trxId = verification.bank_trx_id || verification.shurjopay_order_id || spOrderId;
    await db
      .prepare(
        `UPDATE orders
         SET payment_status = 'paid',
             status = 'processing',
             transaction_id = ?,
             shurjopay_order_id = ?,
             bank_trx_id = ?,
             sp_code = ?,
             payment_data = ?,
             updated_at = datetime('now')
         WHERE id = ?`
      )
      .bind(
        trxId,
        verification.shurjopay_order_id || spOrderId,
        verification.bank_trx_id || null,
        verification.sp_code || "1000",
        JSON.stringify(verification.raw ?? {}),
        order.id
      )
      .run();

    await clearCart();
    return NextResponse.redirect(new URL(`/order/success/${order.order_number}?paid=1`, req.url));
  }

  await db
    .prepare(
      `UPDATE orders
       SET payment_status = 'failed',
           payment_data = ?,
           updated_at = datetime('now')
       WHERE id = ?`
    )
    .bind(JSON.stringify(verification.raw ?? { order_id: spOrderId }), order.id)
    .run();

  await restoreCartFromOrder(order.order_number);
  const url = new URL("/checkout", req.url);
  url.searchParams.set("order", order.order_number);
  url.searchParams.set("error", verification.message || "Payment verification failed.");
  return NextResponse.redirect(url);
}

export async function GET(req: NextRequest): Promise<Response> {
  return handleCallback(req);
}

export async function POST(req: NextRequest): Promise<Response> {
  return handleCallback(req);
}

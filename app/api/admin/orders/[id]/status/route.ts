import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";

const ORDER_STATUSES = new Set(["pending", "processing", "shipped", "delivered", "cancelled"]);
const PAYMENT_STATUSES = new Set(["pending", "paid", "failed", "refunded", "cancelled"]);

export async function PATCH(
  req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const body = (await req.json().catch(() => ({}))) as { status?: string; payment_status?: string };

  if (!body.status || !ORDER_STATUSES.has(body.status) || !body.payment_status || !PAYMENT_STATUSES.has(body.payment_status)) {
    return NextResponse.json({ error: "Invalid order or payment status." }, { status: 422 });
  }

  const db = getDB();
  await db
    .prepare("UPDATE orders SET status = ?, payment_status = ?, updated_at = datetime('now') WHERE id = ?")
    .bind(body.status, body.payment_status, Number(id))
    .run();

  return NextResponse.json({ message: "Order status updated." });
}

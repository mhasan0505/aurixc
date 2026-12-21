import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function PUT(
  req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const code = String(body.code || "").trim().toUpperCase();
  const type = body.type === "fixed" ? "fixed" : "percent";
  const value = Number(body.value);

  if (!code || Number.isNaN(value) || value <= 0) {
    return NextResponse.json({ error: "Code and positive value are required." }, { status: 422 });
  }

  const db = getDB();
  try {
    await db
      .prepare(
        `UPDATE coupons SET
          code = ?, type = ?, value = ?, min_spend = ?, max_discount = ?,
          usage_limit = ?, expires_at = ?, is_active = ?, updated_at = datetime('now')
         WHERE id = ?`
      )
      .bind(
        code,
        type,
        value,
        body.min_spend !== "" && body.min_spend != null ? Number(body.min_spend) : null,
        body.max_discount !== "" && body.max_discount != null ? Number(body.max_discount) : null,
        body.usage_limit !== "" && body.usage_limit != null ? Number(body.usage_limit) : null,
        String(body.expires_at || "").trim() || null,
        body.is_active ? 1 : 0,
        Number(id)
      )
      .run();
    return NextResponse.json({ message: "Coupon updated." });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to update coupon" },
      { status: 400 }
    );
  }
}

export async function DELETE(
  _req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const db = getDB();
  await db.prepare("DELETE FROM coupons WHERE id = ?").bind(Number(id)).run();
  return NextResponse.json({ message: "Coupon deleted." });
}

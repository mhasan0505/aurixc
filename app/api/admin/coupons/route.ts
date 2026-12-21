import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const code = String(body.code || "").trim().toUpperCase();
  const type = body.type === "fixed" ? "fixed" : "percent";
  const value = Number(body.value);

  if (!code || Number.isNaN(value) || value <= 0) {
    return NextResponse.json({ error: "Code and positive value are required." }, { status: 422 });
  }

  const db = getDB();
  try {
    const res = await db
      .prepare(
        `INSERT INTO coupons (code, type, value, min_spend, max_discount, usage_limit, expires_at, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)`
      )
      .bind(
        code,
        type,
        value,
        body.min_spend !== "" && body.min_spend != null ? Number(body.min_spend) : null,
        body.max_discount !== "" && body.max_discount != null ? Number(body.max_discount) : null,
        body.usage_limit !== "" && body.usage_limit != null ? Number(body.usage_limit) : null,
        String(body.expires_at || "").trim() || null,
        body.is_active === false ? 0 : 1
      )
      .run();
    return NextResponse.json({ id: Number(res.meta.last_row_id), message: "Coupon created." }, { status: 201 });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to create coupon" },
      { status: 400 }
    );
  }
}

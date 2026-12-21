import { NextRequest, NextResponse } from "next/server";
import { getCartState, getCartTotals, isCouponValidFor, saveCartState } from "@/lib/cart";
import { getDB } from "@/lib/db";
import type { Coupon } from "@/lib/types";

export async function POST(req: NextRequest): Promise<Response> {
  const body = (await req.json().catch(() => ({}))) as { code?: string };
  const code = body.code?.trim().toUpperCase();
  if (!code) {
    return NextResponse.json({ error: "Please enter a voucher code." }, { status: 400 });
  }

  const totals = await getCartTotals();
  const db = getDB();
  const coupon = await db.prepare("SELECT * FROM coupons WHERE code = ?").bind(code).first<Coupon>();

  if (!coupon) {
    return NextResponse.json({ error: "Voucher code not found." }, { status: 404 });
  }
  if (!isCouponValidFor(coupon, totals.subtotal)) {
    const minMsg = coupon.min_spend ? ` Minimum spend is ৳${coupon.min_spend}.` : "";
    return NextResponse.json({ error: `This voucher is not valid for your current bag.${minMsg}` }, { status: 422 });
  }

  const state = await getCartState();
  state.coupon_code = coupon.code;
  await saveCartState(state);
  const updated = await getCartTotals();
  return NextResponse.json({ message: `Voucher ${coupon.code} applied!`, ...updated });
}

export async function DELETE(): Promise<Response> {
  const state = await getCartState();
  state.coupon_code = null;
  await saveCartState(state);
  const updated = await getCartTotals();
  return NextResponse.json({ message: "Voucher removed.", ...updated });
}

import { getDB } from "@/lib/db";
import type { Coupon } from "@/lib/types";
import { CouponsManager } from "@/components/admin/CouponsManager";

export const dynamic = "force-dynamic";

export default async function AdminCouponsPage() {
  const db = getDB();
  const { results: coupons } = await db
    .prepare("SELECT * FROM coupons ORDER BY id DESC")
    .all<Coupon>();

  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Discount Coupons</h2>
      <CouponsManager coupons={coupons} />
    </div>
  );
}

import { getDB } from "@/lib/db";
import type { Banner } from "@/lib/types";
import { BannersManager } from "@/components/admin/BannersManager";

export const dynamic = "force-dynamic";

export default async function AdminBannersPage() {
  const db = getDB();
  const { results: banners } = await db
    .prepare("SELECT * FROM banners ORDER BY sort_order ASC, id ASC")
    .all<Banner>();

  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Hero Banners</h2>
      <BannersManager banners={banners} />
    </div>
  );
}

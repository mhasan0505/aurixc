import { getDB } from "@/lib/db";
import type { Lookbook } from "@/lib/types";
import { LookbooksManager } from "@/components/admin/LookbooksManager";

export const dynamic = "force-dynamic";

export default async function AdminLookbooksPage() {
  const db = getDB();
  const { results: lookbooks } = await db
    .prepare("SELECT * FROM lookbooks ORDER BY sort_order ASC, id DESC")
    .all<Lookbook>();

  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Lookbook Campaigns</h2>
      <LookbooksManager lookbooks={lookbooks} />
    </div>
  );
}

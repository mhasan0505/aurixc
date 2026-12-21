import { getDB } from "@/lib/db";
import type { Category } from "@/lib/types";
import { CategoriesManager } from "@/components/admin/CategoriesManager";

export const dynamic = "force-dynamic";

export default async function AdminCategoriesPage() {
  const db = getDB();
  const { results: categories } = await db
    .prepare(
      `SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS products_count
       FROM categories c
       ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.sort_order ASC`
    )
    .all<Category>();

  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Categories &amp; Departments</h2>
      <CategoriesManager categories={categories} />
    </div>
  );
}

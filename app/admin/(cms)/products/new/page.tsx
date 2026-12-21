import Link from "next/link";
import { getDB } from "@/lib/db";
import type { Category } from "@/lib/types";
import { ProductForm } from "@/components/admin/ProductForm";

export const dynamic = "force-dynamic";

export default async function NewProductPage() {
  const db = getDB();
  const { results: categories } = await db
    .prepare("SELECT * FROM categories WHERE is_active = 1 ORDER BY parent_id ASC, sort_order ASC")
    .all<Category>();

  return (
    <div className="space-y-5">
      <div>
        <Link href="/admin/products" className="text-xs font-bold text-slate-500 hover:text-slate-950">
          ← Back to Products
        </Link>
        <h2 className="font-heading font-black text-2xl text-slate-950 mt-1">Add New Product</h2>
      </div>
      <ProductForm categories={categories} />
    </div>
  );
}

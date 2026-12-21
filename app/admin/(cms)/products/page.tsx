import Link from "next/link";
import { Plus } from "lucide-react";
import { getDB, mapProductRow } from "@/lib/db";
import type { Category } from "@/lib/types";
import { formatPrice, resolveImageUrl } from "@/lib/utils";
import { DeleteButton } from "@/components/admin/DeleteButton";

export const dynamic = "force-dynamic";

export default async function AdminProductsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const search = typeof params.search === "string" ? params.search.trim() : "";
  const categoryId = typeof params.category_id === "string" ? params.category_id : "";

  const db = getDB();
  const { results: categories } = await db
    .prepare("SELECT * FROM categories ORDER BY parent_id ASC, sort_order ASC")
    .all<Category>();

  const where: string[] = ["1=1"];
  const binds: unknown[] = [];
  if (search) {
    where.push("(p.name LIKE ? OR p.sku LIKE ?)");
    binds.push(`%${search}%`, `%${search}%`);
  }
  if (categoryId) {
    const cid = Number(categoryId);
    const childIds = categories.filter((c) => c.parent_id === cid).map((c) => c.id);
    const allIds = [cid, ...childIds];
    where.push(`p.category_id IN (${allIds.map(() => "?").join(",")})`);
    binds.push(...allIds);
  }

  const { results: rows } = await db
    .prepare(
      `SELECT p.*, c.name AS category_name
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
       WHERE ${where.join(" AND ")}
       ORDER BY p.id DESC
       LIMIT 100`
    )
    .bind(...binds)
    .all<Record<string, unknown>>();
  const products = rows.map(mapProductRow);

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <h2 className="font-heading font-black text-2xl text-slate-950">Products Catalog</h2>
        <Link
          href="/admin/products/new"
          className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204]"
        >
          <Plus className="w-4 h-4" /> Add Product
        </Link>
      </div>

      <form action="/admin/products" method="GET" className="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
        <input
          type="text"
          name="search"
          defaultValue={search}
          placeholder="Search name or SKU..."
          className="px-3 py-2 rounded-xl border border-slate-200"
        />
        <select name="category_id" defaultValue={categoryId} className="px-3 py-2 rounded-xl border border-slate-200">
          <option value="">All Categories</option>
          {categories.map((c) => (
            <option key={c.id} value={c.id}>{c.parent_id ? `— ${c.name}` : c.name}</option>
          ))}
        </select>
        <button type="submit" className="px-4 py-2 rounded-xl bg-slate-950 text-white font-bold">
          Filter
        </button>
      </form>

      <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden light-card-shadow">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[700px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Product</th>
                <th className="px-5 py-3">SKU</th>
                <th className="px-5 py-3">Category</th>
                <th className="px-5 py-3">Price</th>
                <th className="px-5 py-3">Stock</th>
                <th className="px-5 py-3">Status</th>
                <th className="px-5 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {products.map((p) => (
                <tr key={p.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3 flex items-center gap-3">
                    <img
                      src={resolveImageUrl(p.featured_image)}
                      alt={p.name}
                      className="w-10 h-10 rounded-lg object-contain bg-slate-50 border border-slate-200 p-0.5 shrink-0"
                    />
                    <span className="font-bold text-slate-950 line-clamp-1">{p.name}</span>
                  </td>
                  <td className="px-5 py-3 font-mono text-slate-500">{p.sku}</td>
                  <td className="px-5 py-3">{p.category_name || "—"}</td>
                  <td className="px-5 py-3 font-bold">
                    {formatPrice(p.sale_price ?? p.price)}
                    {p.sale_price && <span className="text-slate-400 line-through ml-1 font-normal">{formatPrice(p.price)}</span>}
                  </td>
                  <td className="px-5 py-3">
                    <span className={`font-bold ${p.stock <= 5 ? "text-rose-600" : "text-slate-800"}`}>{p.stock}</span>
                  </td>
                  <td className="px-5 py-3">
                    <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${p.is_active ? "bg-emerald-100 text-emerald-800" : "bg-slate-100 text-slate-600"}`}>
                      {p.is_active ? "Active" : "Draft"}
                    </span>
                  </td>
                  <td className="px-5 py-3 text-right">
                    <div className="inline-flex items-center gap-2">
                      <Link href={`/admin/products/${p.id}/edit`} className="font-bold text-[#b89104] hover:underline">
                        Edit
                      </Link>
                      <DeleteButton endpoint={`/api/admin/products/${p.id}`} />
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

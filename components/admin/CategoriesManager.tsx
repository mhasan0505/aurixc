"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import type { Category } from "@/lib/types";
import { DeleteButton } from "./DeleteButton";

export function CategoriesManager({ categories }: { categories: Category[] }) {
  const router = useRouter();
  const parents = categories.filter((c) => c.parent_id === null);
  const [form, setForm] = useState({
    name: "",
    slug: "",
    parent_id: "",
    image: "",
    description: "",
    sort_order: "0",
    is_featured: false,
    is_active: true,
  });
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleCreate = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    setError(null);
    const res = await fetch("/api/admin/categories", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    const data = (await res.json()) as { error?: string };
    setSaving(false);
    if (!res.ok) {
      setError(data.error || "Could not create category.");
      return;
    }
    setForm({ name: "", slug: "", parent_id: "", image: "", description: "", sort_order: "0", is_featured: false, is_active: true });
    router.refresh();
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <form onSubmit={handleCreate} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs h-fit">
        <h3 className="font-heading font-bold text-sm text-slate-950">Add Category</h3>
        {error && <p className="text-rose-600 font-semibold">{error}</p>}
        <input required placeholder="Category Name *" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <input placeholder="Slug (optional)" value={form.slug} onChange={(e) => setForm({ ...form, slug: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
        <select value={form.parent_id} onChange={(e) => setForm({ ...form, parent_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200">
          <option value="">Top-Level Department</option>
          {parents.map((p) => (
            <option key={p.id} value={p.id}>{p.name}</option>
          ))}
        </select>
        <input placeholder="Image URL/Path" value={form.image} onChange={(e) => setForm({ ...form, image: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <textarea rows={2} placeholder="Description" value={form.description} onChange={(e) => setForm({ ...form, description: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <input type="number" placeholder="Sort Order" value={form.sort_order} onChange={(e) => setForm({ ...form, sort_order: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <label className="flex items-center gap-2"><input type="checkbox" checked={form.is_featured} onChange={(e) => setForm({ ...form, is_featured: e.target.checked })} /> Featured on Home</label>
        <button type="submit" disabled={saving} className="w-full py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black">
          {saving ? "Saving..." : "Create Category"}
        </button>
      </form>

      <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[520px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Name</th>
                <th className="px-5 py-3">Slug</th>
                <th className="px-5 py-3">Products</th>
                <th className="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {categories.map((c) => (
                <tr key={c.id}>
                  <td className="px-5 py-3 font-bold text-slate-950">{c.parent_id ? `↳ ${c.name}` : c.name}</td>
                  <td className="px-5 py-3 font-mono text-slate-500">{c.slug}</td>
                  <td className="px-5 py-3">{c.products_count ?? 0}</td>
                  <td className="px-5 py-3 text-right">
                    <DeleteButton endpoint={`/api/admin/categories/${c.id}`} />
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

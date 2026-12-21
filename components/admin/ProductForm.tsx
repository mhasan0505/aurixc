"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Upload } from "lucide-react";
import type { Category, Product } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";

export function ProductForm({
  categories,
  product,
}: {
  categories: Category[];
  product?: Product;
}) {
  const router = useRouter();
  const [form, setForm] = useState({
    name: product?.name || "",
    category_id: String(product?.category_id || categories[0]?.id || ""),
    sku: product?.sku || "",
    price: product ? String(product.price) : "",
    sale_price: product?.sale_price ? String(product.sale_price) : "",
    stock: product ? String(product.stock) : "10",
    gender: product?.gender || "unisex",
    material: product?.material || "",
    short_description: product?.short_description || "",
    description: product?.description || "",
    sizes: product?.sizes?.join(", ") || "Standard",
    colors: product?.colors?.join(", ") || "Default",
    featured_image: product?.featured_image || "",
    gallery_urls: product?.images?.map((i) => i.image_path).join("\n") || "",
    is_featured: product ? product.is_featured === 1 : false,
    is_new_arrival: product ? product.is_new_arrival === 1 : false,
    is_bestseller: product ? product.is_bestseller === 1 : false,
    is_active: product ? product.is_active === 1 : true,
  });

  const [uploading, setUploading] = useState(false);
  const [uploadingGallery, setUploadingGallery] = useState(false);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = "";
    if (!file) return;
    setUploading(true);
    setError(null);
    const fd = new FormData();
    fd.append("file", file);
    fd.append("folder", "products");
    const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
    const data = (await res.json()) as { url?: string; error?: string };
    setUploading(false);
    if (!res.ok || !data.url) {
      setError(data.error || "Upload failed");
    } else {
      setForm((f) => ({ ...f, featured_image: data.url! }));
    }
  };

  const handleGalleryUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = Array.from(e.target.files || []);
    e.target.value = "";
    if (files.length === 0) return;
    setUploadingGallery(true);
    setError(null);
    const uploaded: string[] = [];
    for (const file of files) {
      const fd = new FormData();
      fd.append("file", file);
      fd.append("folder", "products");
      const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
      const data = (await res.json()) as { url?: string; error?: string };
      if (!res.ok || !data.url) {
        setError(data.error || `Failed to upload ${file.name}`);
        break;
      }
      uploaded.push(data.url);
    }
    setUploadingGallery(false);
    if (uploaded.length > 0) {
      setForm((f) => {
        const existing = f.gallery_urls.split("\n").map((s) => s.trim()).filter(Boolean);
        return {
          ...f,
          featured_image: f.featured_image || uploaded[0],
          gallery_urls: [...existing, ...uploaded].join("\n"),
        };
      });
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    setError(null);
    const endpoint = product ? `/api/admin/products/${product.id}` : "/api/admin/products";
    const method = product ? "PUT" : "POST";

    const res = await fetch(endpoint, {
      method,
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    const data = (await res.json()) as { error?: string };
    setSaving(false);
    if (!res.ok) {
      setError(data.error || "Could not save product.");
      return;
    }
    router.push("/admin/products");
    router.refresh();
  };

  return (
    <form onSubmit={handleSubmit} className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 space-y-5 max-w-4xl">
      {error && (
        <div className="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
          {error}
        </div>
      )}

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
        <div className="sm:col-span-2">
          <label className="block font-bold text-slate-700 mb-1">Product Name *</label>
          <input
            required
            type="text"
            value={form.name}
            onChange={(e) => setForm({ ...form, name: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Category *</label>
          <select
            required
            value={form.category_id}
            onChange={(e) => setForm({ ...form, category_id: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          >
            {categories.map((c) => (
              <option key={c.id} value={c.id}>
                {c.parent_id ? `— ${c.name}` : c.name}
              </option>
            ))}
          </select>
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">SKU (Auto-generated if blank)</label>
          <input
            type="text"
            value={form.sku}
            onChange={(e) => setForm({ ...form, sku: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Regular Price (৳) *</label>
          <input
            required
            type="number"
            step="0.01"
            value={form.price}
            onChange={(e) => setForm({ ...form, price: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Sale Price (৳)</label>
          <input
            type="number"
            step="0.01"
            value={form.sale_price}
            onChange={(e) => setForm({ ...form, sale_price: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Stock *</label>
          <input
            required
            type="number"
            value={form.stock}
            onChange={(e) => setForm({ ...form, stock: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Gender</label>
          <select
            value={form.gender}
            onChange={(e) => setForm({ ...form, gender: e.target.value as "men" | "women" | "unisex" })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          >
            <option value="unisex">Unisex</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
          </select>
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Sizes (comma separated)</label>
          <input
            type="text"
            value={form.sizes}
            onChange={(e) => setForm({ ...form, sizes: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div>
          <label className="block font-bold text-slate-700 mb-1">Colors (comma separated)</label>
          <input
            type="text"
            value={form.colors}
            onChange={(e) => setForm({ ...form, colors: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div className="sm:col-span-2">
          <label className="block font-bold text-slate-700 mb-1">Material / Spec</label>
          <input
            type="text"
            value={form.material}
            onChange={(e) => setForm({ ...form, material: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div className="sm:col-span-2">
          <label className="block font-bold text-slate-700 mb-1">Short Description</label>
          <textarea
            rows={2}
            value={form.short_description}
            onChange={(e) => setForm({ ...form, short_description: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        <div className="sm:col-span-2">
          <label className="block font-bold text-slate-700 mb-1">Full Description</label>
          <textarea
            rows={4}
            value={form.description}
            onChange={(e) => setForm({ ...form, description: e.target.value })}
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"
          />
        </div>

        {/* Image URL + R2 Upload */}
        <div className="sm:col-span-2 space-y-2">
          <label className="block font-bold text-slate-700">Featured Image (URL or Upload to Cloudflare R2)</label>
          <div className="flex flex-col sm:flex-row sm:items-center gap-3">
            <input
              type="text"
              value={form.featured_image}
              onChange={(e) => setForm({ ...form, featured_image: e.target.value })}
              placeholder="images/aurixc/... or /api/media/..."
              className="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl border border-slate-200"
            />
            <label className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-950 text-white font-bold cursor-pointer hover:bg-slate-800 shrink-0">
              <Upload className="w-4 h-4 text-[#F1C207]" />
              {uploading ? "Uploading..." : "Upload to R2"}
              <input type="file" accept="image/*" onChange={handleUpload} className="hidden" />
            </label>
          </div>
          {form.featured_image && (
            <img
              src={resolveImageUrl(form.featured_image)}
              alt="Preview"
              className="w-24 h-24 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1"
            />
          )}
        </div>

        <div className="sm:col-span-2 space-y-2">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <label className="block font-bold text-slate-700">Gallery Images (one URL per line or upload multiple to R2)</label>
            <label className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 text-white font-bold cursor-pointer hover:bg-slate-800 shrink-0">
              <Upload className="w-3.5 h-3.5 text-[#F1C207]" />
              {uploadingGallery ? "Uploading..." : "Upload Gallery"}
              <input type="file" accept="image/*" multiple onChange={handleGalleryUpload} className="hidden" />
            </label>
          </div>
          <textarea
            rows={3}
            value={form.gallery_urls}
            onChange={(e) => setForm({ ...form, gallery_urls: e.target.value })}
            placeholder="/api/media/products/..."
            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono"
          />
          {form.gallery_urls.trim() && (
            <div className="flex flex-wrap gap-2">
              {form.gallery_urls
                .split("\n")
                .map((u) => u.trim())
                .filter(Boolean)
                .map((u, idx) => (
                  <img
                    key={`${u}-${idx}`}
                    src={resolveImageUrl(u)}
                    alt=""
                    className="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1"
                  />
                ))}
            </div>
          )}
        </div>
      </div>

      {/* Flags */}
      <div className="flex flex-wrap gap-5 pt-2 text-xs font-semibold text-slate-700">
        {[
          { key: "is_active", label: "Active (Visible)" },
          { key: "is_featured", label: "Featured" },
          { key: "is_new_arrival", label: "New Arrival" },
          { key: "is_bestseller", label: "Bestseller" },
        ].map((flag) => (
          <label key={flag.key} className="inline-flex items-center gap-2 cursor-pointer">
            <input
              type="checkbox"
              checked={Boolean(form[flag.key as keyof typeof form])}
              onChange={(e) => setForm({ ...form, [flag.key]: e.target.checked })}
            />
            {flag.label}
          </label>
        ))}
      </div>

      <div className="flex items-center gap-3 pt-2">
        <button
          type="submit"
          disabled={saving}
          className="px-6 py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204] disabled:opacity-50"
        >
          {saving ? "Saving..." : product ? "Update Product" : "Create Product"}
        </button>
      </div>
    </form>
  );
}

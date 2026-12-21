"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Upload } from "lucide-react";
import type { Banner } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";
import { DeleteButton } from "./DeleteButton";

export function BannersManager({ banners }: { banners: Banner[] }) {
  const router = useRouter();
  const [form, setForm] = useState({
    title: "",
    subtitle: "",
    tag: "",
    button_text: "Explore Collection",
    button_url: "/shop",
    image_path: "",
    sort_order: "0",
    is_active: true,
  });
  const [saving, setSaving] = useState(false);
  const [uploading, setUploading] = useState(false);

  const handleUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setUploading(true);
    const fd = new FormData();
    fd.append("file", file);
    fd.append("folder", "banners");
    const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
    const data = (await res.json()) as { url?: string };
    setUploading(false);
    if (res.ok && data.url) setForm((f) => ({ ...f, image_path: data.url! }));
  };

  const handleCreate = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    const res = await fetch("/api/admin/banners", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    setSaving(false);
    if (res.ok) {
      setForm({ title: "", subtitle: "", tag: "", button_text: "Explore Collection", button_url: "/shop", image_path: "", sort_order: "0", is_active: true });
      router.refresh();
    }
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <form onSubmit={handleCreate} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs h-fit">
        <h3 className="font-heading font-bold text-sm text-slate-950">Add Hero Banner</h3>
        <input required placeholder="Headline Title *" value={form.title} onChange={(e) => setForm({ ...form, title: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <input placeholder="Tag (e.g. NEW COLLECTION)" value={form.tag} onChange={(e) => setForm({ ...form, tag: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <textarea rows={2} placeholder="Subtitle" value={form.subtitle} onChange={(e) => setForm({ ...form, subtitle: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <input placeholder="Button Text" value={form.button_text} onChange={(e) => setForm({ ...form, button_text: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
          <input placeholder="Button URL" value={form.button_url} onChange={(e) => setForm({ ...form, button_url: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
        </div>
        <div className="flex gap-2">
          <input required placeholder="Image URL/Path *" value={form.image_path} onChange={(e) => setForm({ ...form, image_path: e.target.value })} className="flex-1 min-w-0 px-3 py-2 rounded-xl border border-slate-200" />
          <label className="px-3 py-2 rounded-xl bg-slate-950 text-white font-bold cursor-pointer inline-flex items-center gap-1 shrink-0">
            <Upload className="w-3.5 h-3.5 text-[#F1C207]" /> {uploading ? "..." : "R2"}
            <input type="file" accept="image/*" onChange={handleUpload} className="hidden" />
          </label>
        </div>
        <input type="number" placeholder="Sort Order" value={form.sort_order} onChange={(e) => setForm({ ...form, sort_order: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <button type="submit" disabled={saving} className="w-full py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black">
          {saving ? "Saving..." : "Create Banner"}
        </button>
      </form>

      <div className="lg:col-span-2 space-y-4">
        {banners.map((b) => (
          <div key={b.id} className="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <img src={resolveImageUrl(b.image_path)} alt={b.title} className="w-full sm:w-28 h-32 sm:h-16 rounded-xl object-cover shrink-0" />
            <div className="flex-1 min-w-0">
              <p className="text-[10px] font-bold uppercase text-[#b89104]">{b.tag || "Banner"}</p>
              <p className="font-heading font-bold text-sm text-slate-950 truncate">{b.title}</p>
              <p className="text-xs text-slate-500 truncate">{b.button_text} → {b.button_url}</p>
            </div>
            <div className="self-end sm:self-center shrink-0">
              <DeleteButton endpoint={`/api/admin/banners/${b.id}`} />
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

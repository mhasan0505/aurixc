"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Upload } from "lucide-react";
import type { Lookbook } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";
import { DeleteButton } from "./DeleteButton";

export function LookbooksManager({ lookbooks }: { lookbooks: Lookbook[] }) {
  const router = useRouter();
  const [form, setForm] = useState({
    title: "",
    season: "",
    excerpt: "",
    content: "",
    image_path: "",
    sort_order: "0",
    is_published: true,
  });
  const [saving, setSaving] = useState(false);
  const [uploading, setUploading] = useState(false);

  const handleUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setUploading(true);
    const fd = new FormData();
    fd.append("file", file);
    fd.append("folder", "lookbooks");
    const res = await fetch("/api/admin/upload", { method: "POST", body: fd });
    const data = (await res.json()) as { url?: string };
    setUploading(false);
    if (res.ok && data.url) setForm((f) => ({ ...f, image_path: data.url! }));
  };

  const handleCreate = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    const res = await fetch("/api/admin/lookbooks", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    setSaving(false);
    if (res.ok) {
      setForm({ title: "", season: "", excerpt: "", content: "", image_path: "", sort_order: "0", is_published: true });
      router.refresh();
    }
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <form onSubmit={handleCreate} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs h-fit">
        <h3 className="font-heading font-bold text-sm text-slate-950">Add Editorial Lookbook</h3>
        <input required placeholder="Title *" value={form.title} onChange={(e) => setForm({ ...form, title: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <input placeholder="Season / Label" value={form.season} onChange={(e) => setForm({ ...form, season: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <textarea rows={2} placeholder="Short Excerpt" value={form.excerpt} onChange={(e) => setForm({ ...form, excerpt: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <textarea rows={4} placeholder="Editorial Story" value={form.content} onChange={(e) => setForm({ ...form, content: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200" />
        <div className="flex gap-2">
          <input required placeholder="Cover Image URL/Path *" value={form.image_path} onChange={(e) => setForm({ ...form, image_path: e.target.value })} className="flex-1 min-w-0 px-3 py-2 rounded-xl border border-slate-200" />
          <label className="px-3 py-2 rounded-xl bg-slate-950 text-white font-bold cursor-pointer inline-flex items-center gap-1 shrink-0">
            <Upload className="w-3.5 h-3.5 text-[#F1C207]" /> {uploading ? "..." : "R2"}
            <input type="file" accept="image/*" onChange={handleUpload} className="hidden" />
          </label>
        </div>
        <button type="submit" disabled={saving} className="w-full py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black">
          {saving ? "Saving..." : "Publish Lookbook"}
        </button>
      </form>

      <div className="lg:col-span-2 space-y-4">
        {lookbooks.map((lb) => (
          <div key={lb.id} className="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <img src={resolveImageUrl(lb.image_path)} alt={lb.title} className="w-full sm:w-28 h-32 sm:h-16 rounded-xl object-cover shrink-0" />
            <div className="flex-1 min-w-0">
              <p className="text-[10px] font-bold uppercase text-[#b89104]">{lb.season || "Editorial"}</p>
              <p className="font-heading font-bold text-sm text-slate-950 truncate">{lb.title}</p>
              <p className="text-xs text-slate-500 truncate">/{lb.slug}</p>
            </div>
            <div className="self-end sm:self-center shrink-0">
              <DeleteButton endpoint={`/api/admin/lookbooks/${lb.id}`} />
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

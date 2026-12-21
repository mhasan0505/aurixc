"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import type { Coupon } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { DeleteButton } from "./DeleteButton";

export function CouponsManager({ coupons }: { coupons: Coupon[] }) {
  const router = useRouter();
  const [form, setForm] = useState({
    code: "",
    type: "percent" as "percent" | "fixed",
    value: "",
    min_spend: "",
    max_discount: "",
    usage_limit: "",
    expires_at: "",
    is_active: true,
  });
  const [saving, setSaving] = useState(false);

  const handleCreate = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    const res = await fetch("/api/admin/coupons", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    setSaving(false);
    if (res.ok) {
      setForm({ code: "", type: "percent", value: "", min_spend: "", max_discount: "", usage_limit: "", expires_at: "", is_active: true });
      router.refresh();
    }
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <form onSubmit={handleCreate} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs h-fit">
        <h3 className="font-heading font-bold text-sm text-slate-950">Create Discount Coupon</h3>
        <input required placeholder="Code (e.g. SAVE15) *" value={form.code} onChange={(e) => setForm({ ...form, code: e.target.value.toUpperCase() })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono uppercase" />
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <select value={form.type} onChange={(e) => setForm({ ...form, type: e.target.value as "percent" | "fixed" })} className="px-3 py-2 rounded-xl border border-slate-200">
            <option value="percent">Percent (%)</option>
            <option value="fixed">Fixed (৳)</option>
          </select>
          <input required type="number" step="0.01" placeholder="Value *" value={form.value} onChange={(e) => setForm({ ...form, value: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <input type="number" placeholder="Min Spend (৳)" value={form.min_spend} onChange={(e) => setForm({ ...form, min_spend: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
          <input type="number" placeholder="Max Discount (৳)" value={form.max_discount} onChange={(e) => setForm({ ...form, max_discount: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <input type="number" placeholder="Usage Limit" value={form.usage_limit} onChange={(e) => setForm({ ...form, usage_limit: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
          <input type="date" value={form.expires_at} onChange={(e) => setForm({ ...form, expires_at: e.target.value })} className="px-3 py-2 rounded-xl border border-slate-200" />
        </div>
        <button type="submit" disabled={saving} className="w-full py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black">
          {saving ? "Saving..." : "Create Coupon"}
        </button>
      </form>

      <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[560px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Code</th>
                <th className="px-5 py-3">Discount</th>
                <th className="px-5 py-3">Usage</th>
                <th className="px-5 py-3">Expires</th>
                <th className="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {coupons.map((c) => (
                <tr key={c.id}>
                  <td className="px-5 py-3 font-mono font-bold text-slate-950">{c.code}</td>
                  <td className="px-5 py-3 font-bold">
                    {c.type === "percent" ? `${c.value}%` : formatPrice(c.value)}
                    {c.min_spend ? <span className="text-slate-400 font-normal"> (min {formatPrice(c.min_spend)})</span> : null}
                  </td>
                  <td className="px-5 py-3">{c.used_count} / {c.usage_limit ?? "∞"}</td>
                  <td className="px-5 py-3 text-slate-500">{formatDate(c.expires_at)}</td>
                  <td className="px-5 py-3 text-right">
                    <DeleteButton endpoint={`/api/admin/coupons/${c.id}`} />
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

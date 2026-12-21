"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import type { StoreSettings } from "@/lib/types";

export function SettingsForm({ initial }: { initial: StoreSettings }) {
  const router = useRouter();
  const [form, setForm] = useState<StoreSettings>(initial);
  const [saving, setSaving] = useState(false);
  const [status, setStatus] = useState<{ type: "success" | "error"; text: string } | null>(null);

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    setStatus(null);
    const res = await fetch("/api/admin/settings", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form),
    });
    const data = (await res.json()) as { message?: string; error?: string };
    setSaving(false);
    setStatus(
      res.ok
        ? { type: "success", text: data.message || "Settings saved!" }
        : { type: "error", text: data.error || "Could not save settings." }
    );
    if (res.ok) router.refresh();
  };

  return (
    <form onSubmit={handleSave} className="space-y-6 max-w-4xl text-xs">
      {status && (
        <div
          className={`px-4 py-3 rounded-xl border font-semibold ${
            status.type === "success"
              ? "bg-emerald-50 border-emerald-200 text-emerald-800"
              : "bg-rose-50 border-rose-200 text-rose-800"
          }`}
        >
          {status.text}
        </div>
      )}

      {/* Store Identity & Shipping */}
      <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h3 className="font-heading font-bold text-base text-slate-950">Store Identity &amp; Shipping Rules</h3>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          {[
            { key: "store_name", label: "Store Name" },
            { key: "store_tagline", label: "Tagline" },
            { key: "store_email", label: "Support Email" },
            { key: "store_phone", label: "Helpline Phone" },
            { key: "trade_license_no", label: "Trade License No" },
            { key: "managing_director_name", label: "Company / Legal Name" },
            { key: "shipping_cost_standard", label: "Standard Shipping Fee (৳)" },
            { key: "free_shipping_threshold", label: "Free Shipping Threshold (৳)" },
            { key: "delivery_time_inside_dhaka", label: "Delivery Inside Dhaka" },
            { key: "delivery_time_outside_dhaka", label: "Delivery Outside Dhaka" },
          ].map((field) => (
            <div key={field.key}>
              <label className="block font-bold text-slate-700 mb-1">{field.label}</label>
              <input
                value={form[field.key] || ""}
                onChange={(e) => setForm({ ...form, [field.key]: e.target.value })}
                className="w-full px-3 py-2 rounded-xl border border-slate-200"
              />
            </div>
          ))}
          <div className="sm:col-span-2">
            <label className="block font-bold text-slate-700 mb-1">Store Address</label>
            <input
              value={form.store_address || ""}
              onChange={(e) => setForm({ ...form, store_address: e.target.value })}
              className="w-full px-3 py-2 rounded-xl border border-slate-200"
            />
          </div>
        </div>
      </div>

      <button
        type="submit"
        disabled={saving}
        className="px-6 py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204] disabled:opacity-50"
      >
        {saving ? "Saving..." : "Save All Settings"}
      </button>
    </form>
  );
}

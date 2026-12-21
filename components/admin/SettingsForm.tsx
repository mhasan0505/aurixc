"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Zap } from "lucide-react";
import type { StoreSettings } from "@/lib/types";
import { PAYMENT_LOGOS } from "@/lib/utils";

export function SettingsForm({ initial }: { initial: StoreSettings }) {
  const router = useRouter();
  const [form, setForm] = useState<StoreSettings>(initial);
  const [saving, setSaving] = useState(false);
  const [testing, setTesting] = useState(false);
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

  const handleTestShurjopay = async () => {
    setTesting(true);
    setStatus(null);
    const res = await fetch("/api/admin/settings/shurjopay/test", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        shurjopay_environment: form.shurjopay_environment,
        shurjopay_server_url: form.shurjopay_server_url,
        shurjopay_username: form.shurjopay_username,
        shurjopay_password: form.shurjopay_password,
        shurjopay_prefix: form.shurjopay_prefix,
      }),
    });
    const data = (await res.json()) as { success?: boolean; message?: string; storeId?: number };
    setTesting(false);
    setStatus(
      data.success
        ? { type: "success", text: `shurjoPay Connected! Store ID: ${data.storeId} (${data.message})` }
        : { type: "error", text: data.message || "shurjoPay connection failed." }
    );
  };

  const applyPreset = (env: "sandbox" | "live") => {
    setForm((f) => ({
      ...f,
      shurjopay_environment: env,
      shurjopay_server_url:
        env === "live"
          ? "https://engine.shurjopayment.com/api"
          : "https://sandbox.shurjopayment.com/api",
    }));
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

      {/* shurjoPay Section */}
      <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 className="font-heading font-bold text-base text-slate-950">shurjoPay v2 REST API</h3>
            <p className="text-slate-500">Configure sandbox or live merchant credentials.</p>
          </div>
          <div className="flex items-center gap-2">
            <button type="button" onClick={() => applyPreset("sandbox")} className="px-3 py-1.5 rounded-lg border border-slate-200 font-bold hover:bg-slate-50">
              Sandbox Preset
            </button>
            <button type="button" onClick={() => applyPreset("live")} className="px-3 py-1.5 rounded-lg border border-slate-200 font-bold hover:bg-slate-50">
              Live Preset
            </button>
            <button
              type="button"
              disabled={testing}
              onClick={handleTestShurjopay}
              className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-slate-950 text-[#F1C207] font-bold hover:bg-slate-800"
            >
              <Zap className="w-3.5 h-3.5" /> {testing ? "Testing..." : "Test Connection"}
            </button>
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label className="block font-bold text-slate-700 mb-1">Environment</label>
            <select
              value={form.shurjopay_environment}
              onChange={(e) => setForm({ ...form, shurjopay_environment: e.target.value })}
              className="w-full px-3 py-2 rounded-xl border border-slate-200"
            >
              <option value="sandbox">sandbox</option>
              <option value="live">live</option>
            </select>
          </div>
          <div>
            <label className="block font-bold text-slate-700 mb-1">API Server URL</label>
            <input value={form.shurjopay_server_url} onChange={(e) => setForm({ ...form, shurjopay_server_url: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
          </div>
          <div>
            <label className="block font-bold text-slate-700 mb-1">Merchant Username</label>
            <input value={form.shurjopay_username} onChange={(e) => setForm({ ...form, shurjopay_username: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
          </div>
          <div>
            <label className="block font-bold text-slate-700 mb-1">Merchant Password</label>
            <input type="password" value={form.shurjopay_password} onChange={(e) => setForm({ ...form, shurjopay_password: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
          </div>
          <div>
            <label className="block font-bold text-slate-700 mb-1">Order Prefix</label>
            <input value={form.shurjopay_prefix} onChange={(e) => setForm({ ...form, shurjopay_prefix: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
          </div>
          <div>
            <label className="block font-bold text-slate-700 mb-1">Store ID</label>
            <input value={form.shurjopay_store_id} onChange={(e) => setForm({ ...form, shurjopay_store_id: e.target.value })} className="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono" />
          </div>
        </div>

        <div className="flex flex-wrap gap-1.5 pt-2">
          {PAYMENT_LOGOS.map((l) => (
            <img key={l.name} src={l.src} alt={l.name} className="h-5 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-200" />
          ))}
        </div>
      </div>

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

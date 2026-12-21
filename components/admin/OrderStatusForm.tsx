"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";

export function OrderStatusForm({
  orderId,
  initialStatus,
  initialPaymentStatus,
}: {
  orderId: number;
  initialStatus: string;
  initialPaymentStatus: string;
}) {
  const router = useRouter();
  const [status, setStatus] = useState(initialStatus);
  const [paymentStatus, setPaymentStatus] = useState(initialPaymentStatus);
  const [saving, setSaving] = useState(false);
  const [msg, setMsg] = useState<string | null>(null);

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    setMsg(null);
    const res = await fetch(`/api/admin/orders/${orderId}/status`, {
      method: "PATCH",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ status, payment_status: paymentStatus }),
    });
    setSaving(false);
    if (res.ok) {
      setMsg("Status updated!");
      router.refresh();
    } else {
      setMsg("Failed to update status.");
    }
  };

  return (
    <form onSubmit={handleSave} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
      <h3 className="font-heading font-bold text-sm text-slate-950">Update Status</h3>
      <div className="space-y-3 text-xs">
        <div>
          <label className="block font-bold text-slate-700 mb-1">Fulfillment Status</label>
          <select
            value={status}
            onChange={(e) => setStatus(e.target.value)}
            className="w-full px-3 py-2 rounded-xl border border-slate-200"
          >
            {["pending", "processing", "shipped", "delivered", "cancelled"].map((s) => (
              <option key={s} value={s}>{s}</option>
            ))}
          </select>
        </div>
        <div>
          <label className="block font-bold text-slate-700 mb-1">Payment Status</label>
          <select
            value={paymentStatus}
            onChange={(e) => setPaymentStatus(e.target.value)}
            className="w-full px-3 py-2 rounded-xl border border-slate-200"
          >
            {["pending", "paid", "failed", "refunded", "cancelled"].map((s) => (
              <option key={s} value={s}>{s}</option>
            ))}
          </select>
        </div>
      </div>
      {msg && <p className="text-xs font-semibold text-emerald-700">{msg}</p>}
      <button
        type="submit"
        disabled={saving}
        className="w-full py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204]"
      >
        {saving ? "Saving..." : "Save Changes"}
      </button>
    </form>
  );
}

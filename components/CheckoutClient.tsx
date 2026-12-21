"use client";

import Link from "next/link";
import { useState } from "react";
import { Lock, Truck } from "lucide-react";
import type { CartTotals, User } from "@/lib/types";
import { formatPrice, PAYMENT_LOGOS } from "@/lib/utils";

export function CheckoutClient({
  cart,
  user,
  flashError,
  flashInfo,
}: {
  cart: CartTotals;
  user: User | null;
  flashError?: string;
  flashInfo?: string;
}) {
  const [form, setForm] = useState({
    customer_name: user?.name || "",
    customer_email: user?.email || "",
    customer_phone: user?.phone || "",
    shipping_address: user?.address || "",
    shipping_city: user?.city || "Dhaka",
    shipping_postal_code: "",
    order_notes: "",
    payment_method: "shurjopay" as "shurjopay" | "cod",
    terms_agreement: false,
  });
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(flashError || null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);
    setSubmitting(true);
    try {
      const res = await fetch("/api/checkout", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(form),
      });
      const data = (await res.json()) as { error?: string; redirect_url?: string };
      if (!res.ok || !data.redirect_url) {
        setError(data.error || "Could not place order.");
        setSubmitting(false);
        return;
      }
      window.location.href = data.redirect_url;
    } catch {
      setError("Network error while placing order.");
      setSubmitting(false);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-6">
      {error && (
        <div className="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
          {error}
        </div>
      )}
      {flashInfo && (
        <div className="px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold">
          {flashInfo}
        </div>
      )}

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div className="lg:col-span-2 space-y-6">
          {/* Step 1: Customer Details */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 light-card-shadow">
            <h2 className="font-heading font-bold text-base text-slate-950 flex items-center gap-2.5">
              <span className="w-6 h-6 rounded-full bg-slate-950 text-[#F1C207] text-xs font-black inline-flex items-center justify-center">
                1
              </span>
              Customer Details
            </h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                <input
                  required
                  type="text"
                  value={form.customer_name}
                  onChange={(e) => setForm({ ...form, customer_name: e.target.value })}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                <input
                  required
                  type="email"
                  value={form.customer_email}
                  onChange={(e) => setForm({ ...form, customer_email: e.target.value })}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Phone Number *</label>
                <input
                  required
                  type="tel"
                  value={form.customer_phone}
                  onChange={(e) => setForm({ ...form, customer_phone: e.target.value })}
                  placeholder="01XXXXXXXXX"
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
            </div>
          </div>

          {/* Step 2: Delivery Destination */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 light-card-shadow">
            <h2 className="font-heading font-bold text-base text-slate-950 flex items-center gap-2.5">
              <span className="w-6 h-6 rounded-full bg-slate-950 text-[#F1C207] text-xs font-black inline-flex items-center justify-center">
                2
              </span>
              Delivery Destination
            </h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-slate-700 mb-1">Street Address *</label>
                <textarea
                  required
                  rows={2}
                  value={form.shipping_address}
                  onChange={(e) => setForm({ ...form, shipping_address: e.target.value })}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">City / District *</label>
                <input
                  required
                  type="text"
                  value={form.shipping_city}
                  onChange={(e) => setForm({ ...form, shipping_city: e.target.value })}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1">Postal Code</label>
                <input
                  type="text"
                  value={form.shipping_postal_code}
                  onChange={(e) => setForm({ ...form, shipping_postal_code: e.target.value })}
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-slate-700 mb-1">Order Notes (Optional)</label>
                <input
                  type="text"
                  value={form.order_notes}
                  onChange={(e) => setForm({ ...form, order_notes: e.target.value })}
                  placeholder="Delivery instructions or gift note"
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#F1C207]"
                />
              </div>
            </div>
          </div>

          {/* Step 3: Payment Selection */}
          <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 light-card-shadow">
            <h2 className="font-heading font-bold text-base text-slate-950 flex items-center gap-2.5">
              <span className="w-6 h-6 rounded-full bg-slate-950 text-[#F1C207] text-xs font-black inline-flex items-center justify-center">
                3
              </span>
              Payment Selection
            </h2>

            <div className="space-y-3">
              {/* shurjoPay */}
              <label
                className={`block rounded-2xl border-2 p-4 cursor-pointer transition-colors ${
                  form.payment_method === "shurjopay"
                    ? "border-[#F1C207] bg-amber-50/40"
                    : "border-slate-200 hover:border-slate-300"
                }`}
              >
                <div className="flex items-start gap-3">
                  <input
                    type="radio"
                    name="payment_method"
                    checked={form.payment_method === "shurjopay"}
                    onChange={() => setForm({ ...form, payment_method: "shurjopay" })}
                    className="mt-1"
                  />
                  <div className="flex-1 space-y-3">
                    <div className="flex items-center justify-between gap-2 flex-wrap">
                      <div>
                        <p className="font-heading font-bold text-sm text-slate-950">
                          Online Payment via shurjoPay
                        </p>
                        <p className="text-xs text-slate-500">
                          Pay securely with bKash, Nagad, Rocket, Upay, Visa, Mastercard, or Amex
                        </p>
                      </div>
                      <img src="/payment_logo/shurjopay.png" alt="shurjoPay" className="h-7 object-contain" />
                    </div>
                    <div className="flex flex-wrap gap-1.5">
                      {PAYMENT_LOGOS.map((logo) => (
                        <img
                          key={logo.name}
                          src={logo.src}
                          alt={logo.name}
                          className="h-5 w-auto object-contain bg-white px-1.5 py-0.5 rounded border border-slate-200/80"
                        />
                      ))}
                    </div>
                  </div>
                </div>
              </label>

              {/* Cash on Delivery */}
              <label
                className={`block rounded-2xl border-2 p-4 cursor-pointer transition-colors ${
                  form.payment_method === "cod"
                    ? "border-[#F1C207] bg-amber-50/40"
                    : "border-slate-200 hover:border-slate-300"
                }`}
              >
                <div className="flex items-center gap-3">
                  <input
                    type="radio"
                    name="payment_method"
                    checked={form.payment_method === "cod"}
                    onChange={() => setForm({ ...form, payment_method: "cod" })}
                  />
                  <Truck className="w-5 h-5 text-slate-700 shrink-0" />
                  <div>
                    <p className="font-heading font-bold text-sm text-slate-950">Cash on Delivery</p>
                    <p className="text-xs text-slate-500">Pay in cash when your parcel arrives at your doorstep</p>
                  </div>
                </div>
              </label>
            </div>
          </div>
        </div>

        {/* Sticky Order Summary */}
        <div>
          <div className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 sticky top-24 light-card-shadow">
            <h3 className="font-heading font-bold text-base text-slate-950">Order Summary</h3>
            <div className="divide-y divide-slate-100 max-h-64 overflow-y-auto">
              {cart.items.map((item) => (
                <div key={item.key} className="py-2.5 flex items-center justify-between gap-3 text-xs">
                  <div className="min-w-0">
                    <p className="font-semibold text-slate-900 truncate">{item.name}</p>
                    <p className="text-[11px] text-slate-500">
                      {item.size} · {item.color} × {item.quantity}
                    </p>
                  </div>
                  <span className="font-bold text-slate-950 shrink-0">
                    {formatPrice(item.price * item.quantity)}
                  </span>
                </div>
              ))}
            </div>

            <div className="pt-3 border-t border-slate-200 space-y-2 text-xs">
              <div className="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span className="font-bold text-slate-950">{formatPrice(cart.subtotal)}</span>
              </div>
              {cart.discount > 0 && (
                <div className="flex justify-between text-emerald-700">
                  <span>Discount ({cart.coupon_code})</span>
                  <span className="font-bold">-{formatPrice(cart.discount)}</span>
                </div>
              )}
              <div className="flex justify-between text-slate-600">
                <span>Delivery</span>
                <span className="font-bold text-slate-950">
                  {cart.shippingFee === 0 ? "FREE" : formatPrice(cart.shippingFee)}
                </span>
              </div>
              <div className="pt-2 border-t border-slate-200 flex justify-between items-center">
                <span className="font-heading font-bold text-sm text-slate-950">Total</span>
                <span className="font-heading font-black text-xl text-slate-950">
                  {formatPrice(cart.total)}
                </span>
              </div>
            </div>

            <label className="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer pt-2">
              <input
                type="checkbox"
                checked={form.terms_agreement}
                onChange={(e) => setForm({ ...form, terms_agreement: e.target.checked })}
                className="mt-0.5"
              />
              <span>
                I agree to the{" "}
                <Link href="/terms-and-conditions" className="underline font-semibold text-slate-900">
                  Terms &amp; Conditions
                </Link>
                ,{" "}
                <Link href="/privacy-policy" className="underline font-semibold text-slate-900">
                  Privacy Policy
                </Link>{" "}
                and{" "}
                <Link href="/return-and-refund-policy" className="underline font-semibold text-slate-900">
                  Return Policy
                </Link>
                .
              </span>
            </label>

            <button
              type="submit"
              disabled={submitting}
              className="w-full py-3.5 px-5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204] disabled:opacity-50 inline-flex items-center justify-center gap-2 transition-colors"
            >
              <Lock className="w-4 h-4" />
              {submitting ? "Processing..." : "Complete Order & Pay"}
            </button>
          </div>
        </div>
      </div>
    </form>
  );
}

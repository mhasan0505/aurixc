"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
import { ArrowRight, ShoppingBag, Tag, Trash2 } from "lucide-react";
import type { CartTotals } from "@/lib/types";
import { formatPrice } from "@/lib/utils";

export function CartClient({ initialCart }: { initialCart: CartTotals }) {
  const router = useRouter();
  const [cart, setCart] = useState<CartTotals>(initialCart);
  const [quantities, setQuantities] = useState<Record<string, number>>(
    Object.fromEntries(initialCart.items.map((item) => [item.key, item.quantity]))
  );
  const [couponInput, setCouponInput] = useState("");
  const [busy, setBusy] = useState(false);
  const [message, setMessage] = useState<{ type: "success" | "error"; text: string } | null>(null);

  const updateBag = async () => {
    setBusy(true);
    setMessage(null);
    try {
      const res = await fetch("/api/cart", {
        method: "PATCH",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ quantities }),
      });
      const data = (await res.json()) as CartTotals & { error?: string; message?: string };
      if (!res.ok) {
        setMessage({ type: "error", text: data.error || "Could not update bag." });
      } else {
        setCart(data);
        setMessage({ type: "success", text: data.message || "Bag updated." });
        router.refresh();
      }
    } finally {
      setBusy(false);
    }
  };

  const removeItem = async (key: string) => {
    setBusy(true);
    setMessage(null);
    try {
      const res = await fetch(`/api/cart?key=${encodeURIComponent(key)}`, { method: "DELETE" });
      const data = (await res.json()) as CartTotals & { message?: string };
      if (res.ok) {
        setCart(data);
        setQuantities(Object.fromEntries(data.items.map((i) => [i.key, i.quantity])));
        setMessage({ type: "success", text: data.message || "Item removed." });
        router.refresh();
      }
    } finally {
      setBusy(false);
    }
  };

  const applyCoupon = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!couponInput.trim()) return;
    setBusy(true);
    setMessage(null);
    try {
      const res = await fetch("/api/cart/coupon", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ code: couponInput }),
      });
      const data = (await res.json()) as CartTotals & { error?: string; message?: string };
      if (!res.ok) {
        setMessage({ type: "error", text: data.error || "Invalid voucher code." });
      } else {
        setCart(data);
        setCouponInput("");
        setMessage({ type: "success", text: data.message || "Voucher applied." });
        router.refresh();
      }
    } finally {
      setBusy(false);
    }
  };

  const removeCoupon = async () => {
    setBusy(true);
    try {
      const res = await fetch("/api/cart/coupon", { method: "DELETE" });
      const data = (await res.json()) as CartTotals;
      if (res.ok) {
        setCart(data);
        setMessage({ type: "success", text: "Voucher removed." });
        router.refresh();
      }
    } finally {
      setBusy(false);
    }
  };

  if (cart.items.length === 0) {
    return (
      <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-12 text-center space-y-4 max-w-lg mx-auto light-card-shadow">
        <div className="w-14 h-14 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
          <ShoppingBag className="w-7 h-7" />
        </div>
        <h2 className="font-heading font-black text-2xl text-slate-950">Your Bag is Empty</h2>
        <p className="text-sm text-slate-500">
          Explore our curated collections across fashion, electronics, crockeries, and cosmetics.
        </p>
        <Link
          href="/shop"
          className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204]"
        >
          Browse Catalog <ArrowRight className="w-4 h-4" />
        </Link>
      </div>
    );
  }

  const remainingForFree = Math.max(0, cart.freeShippingThreshold - cart.subtotal);

  return (
    <div className="space-y-5">
      {message && (
        <div
          className={`px-4 py-3 rounded-xl border text-xs font-semibold ${
            message.type === "success"
              ? "bg-emerald-50 border-emerald-200 text-emerald-800"
              : "bg-rose-50 border-rose-200 text-rose-800"
          }`}
        >
          {message.text}
        </div>
      )}

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Items List */}
        <div className="lg:col-span-2 space-y-4">
          <div className="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 light-card-shadow">
            {cart.items.map((item) => (
              <div key={item.key} className="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                <div className="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
                  <img
                    src={item.image}
                    alt={item.name}
                    className="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-slate-50 border border-slate-100 object-contain p-1.5 shrink-0"
                  />
                  <div className="flex-1 min-w-0 space-y-1">
                    <Link
                      href={item.slug ? `/shop/${item.slug}` : "/shop"}
                      className="font-heading font-bold text-sm text-slate-950 hover:text-[#b89104] line-clamp-2 sm:line-clamp-1"
                    >
                      {item.name}
                    </Link>
                    <p className="text-xs text-slate-500">
                      Variant: <span className="font-semibold text-slate-700">{item.size}</span> ·{" "}
                      Color: <span className="font-semibold text-slate-700">{item.color}</span>
                    </p>
                    <p className="font-heading font-black text-sm text-slate-950">
                      {formatPrice(item.price)}
                    </p>
                  </div>
                </div>

                <div className="flex items-center justify-between sm:justify-end gap-2 sm:gap-3 pl-19 sm:pl-0">
                  <input
                    type="number"
                    min={1}
                    value={quantities[item.key] ?? item.quantity}
                    onChange={(e) =>
                      setQuantities((prev) => ({
                        ...prev,
                        [item.key]: Math.max(1, Number(e.target.value) || 1),
                      }))
                    }
                    className="w-16 px-2.5 py-2 rounded-xl border border-slate-200 text-center text-xs font-bold"
                  />
                  <button
                    type="button"
                    disabled={busy}
                    onClick={() => removeItem(item.key)}
                    className="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                    aria-label="Remove item"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              </div>
            ))}
          </div>

          <div className="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
            <Link
              href="/shop"
              className="text-xs font-bold text-slate-600 hover:text-slate-950 text-center sm:text-left py-1"
            >
              ← Continue Shopping
            </Link>
            <button
              type="button"
              disabled={busy}
              onClick={updateBag}
              className="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 disabled:opacity-50"
            >
              Update Bag Quantities
            </button>
          </div>
        </div>

        {/* Summary & Voucher */}
        <div className="space-y-5">
          {/* Voucher Card */}
          <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 light-card-shadow">
            <h3 className="font-heading font-bold text-sm text-slate-950 flex items-center gap-2">
              <Tag className="w-4 h-4 text-[#b89104]" /> Discount Voucher
            </h3>
            {cart.coupon_code ? (
              <div className="flex items-center justify-between bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2.5 text-xs">
                <span className="font-mono font-bold text-emerald-800">{cart.coupon_code} applied</span>
                <button
                  type="button"
                  onClick={removeCoupon}
                  className="text-rose-600 font-bold hover:underline"
                >
                  Remove
                </button>
              </div>
            ) : (
              <form onSubmit={applyCoupon} className="flex gap-2">
                <input
                  type="text"
                  value={couponInput}
                  onChange={(e) => setCouponInput(e.target.value)}
                  placeholder="e.g. AURIXC10"
                  className="flex-1 min-w-0 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-mono uppercase focus:outline-none focus:border-[#F1C207]"
                />
                <button
                  type="submit"
                  disabled={busy}
                  className="px-4 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shrink-0"
                >
                  Apply
                </button>
              </form>
            )}
          </div>

          {/* Order Summary */}
          <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-4 light-card-shadow">
            <h3 className="font-heading font-bold text-base text-slate-950">Order Summary</h3>
            <div className="space-y-2.5 text-xs">
              <div className="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span className="font-bold text-slate-950">{formatPrice(cart.subtotal)}</span>
              </div>
              {cart.discount > 0 && (
                <div className="flex justify-between text-emerald-700">
                  <span>Voucher Discount ({cart.coupon_code})</span>
                  <span className="font-bold">-{formatPrice(cart.discount)}</span>
                </div>
              )}
              <div className="flex justify-between text-slate-600">
                <span>Shipping</span>
                <span className="font-bold text-slate-950">
                  {cart.shippingFee === 0 ? "FREE" : formatPrice(cart.shippingFee)}
                </span>
              </div>
            </div>

            {remainingForFree > 0 ? (
              <p className="text-[11px] bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-3 py-2">
                Add <strong>{formatPrice(remainingForFree)}</strong> more to unlock{" "}
                <strong>FREE shipping</strong>!
              </p>
            ) : (
              <p className="text-[11px] bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-3 py-2 font-semibold">
                You&apos;ve unlocked FREE nationwide shipping!
              </p>
            )}

            <div className="pt-3 border-t border-slate-200 flex items-center justify-between">
              <span className="font-heading font-bold text-sm text-slate-950">Grand Total</span>
              <span className="font-heading font-black text-xl text-slate-950">
                {formatPrice(cart.total)}
              </span>
            </div>

            <Link
              href="/checkout"
              className="w-full py-3.5 px-5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204] inline-flex items-center justify-center gap-2 transition-colors"
            >
              Proceed to Checkout <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}

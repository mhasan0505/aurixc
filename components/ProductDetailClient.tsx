"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Check, ShoppingBag, ShieldCheck, Truck, Minus, Plus } from "lucide-react";
import type { Product } from "@/lib/types";
import {
  formatPrice,
  getDiscountPercentage,
  getEffectivePrice,
  resolveImageUrl,
} from "@/lib/utils";

export function ProductDetailClient({ product }: { product: Product }) {
  const router = useRouter();
  const gallery =
    product.images && product.images.length > 0
      ? product.images.map((img) => resolveImageUrl(img.image_path))
      : [resolveImageUrl(product.featured_image)];

  const [selectedImage, setSelectedImage] = useState(gallery[0]);
  const [selectedSize, setSelectedSize] = useState(product.sizes[0] || "Standard");
  const [selectedColor, setSelectedColor] = useState(product.colors[0] || "Default");
  const [quantity, setQuantity] = useState(1);
  const [loading, setLoading] = useState(false);
  const [feedback, setFeedback] = useState<string | null>(null);

  const effectivePrice = getEffectivePrice(product.price, product.sale_price);
  const discountPct = getDiscountPercentage(product.price, product.sale_price);

  const handleAddToCart = async () => {
    setLoading(true);
    setFeedback(null);
    try {
      const res = await fetch("/api/cart", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          product_id: product.id,
          quantity,
          size: selectedSize,
          color: selectedColor,
        }),
      });
      const data = (await res.json()) as { error?: string; message?: string };
      if (!res.ok) {
        setFeedback(data.error || "Could not add item to bag.");
      } else {
        router.push("/cart");
        router.refresh();
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-10">
      {/* Gallery */}
      <div className="space-y-3 sm:space-y-4">
        <div className="relative aspect-square rounded-2xl sm:rounded-3xl bg-white border border-slate-200 overflow-hidden light-card-shadow">
          <img
            src={selectedImage}
            alt={product.name}
            className="w-full h-full object-contain p-4 sm:p-6"
          />
          {product.stock <= 0 && (
            <div className="absolute inset-0 bg-slate-950/50 backdrop-blur-xs flex items-center justify-center">
              <span className="px-5 py-2 rounded-full bg-rose-600 text-white font-heading font-bold text-sm">
                Out of Stock
              </span>
            </div>
          )}
        </div>

        {gallery.length > 1 && (
          <div className="flex items-center gap-2.5 sm:gap-3 overflow-x-auto pb-1 no-scrollbar">
            {gallery.map((src, idx) => (
              <button
                key={`${src}-${idx}`}
                type="button"
                onClick={() => setSelectedImage(src)}
                className={`w-16 h-16 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl border-2 bg-white p-1.5 shrink-0 overflow-hidden transition-all ${
                  selectedImage === src
                    ? "border-[#F1C207] ring-2 ring-[#F1C207]/30"
                    : "border-slate-200 hover:border-slate-400"
                }`}
              >
                <img src={src} alt="" className="w-full h-full object-contain" />
              </button>
            ))}
          </div>
        )}
      </div>

      {/* Product Info & Add to Cart */}
      <div className="space-y-6">
        <div className="space-y-2">
          <div className="flex flex-wrap items-center gap-2 text-xs">
            <span className="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 font-bold">
              {product.category_name || "Aurixc"}
            </span>
            <span className="font-mono text-slate-400">SKU: {product.sku}</span>
          </div>
          <h1 className="font-heading font-black text-2xl sm:text-3xl text-slate-950 tracking-tight">
            {product.name}
          </h1>
        </div>

        {/* Price */}
        <div className="flex flex-wrap items-baseline gap-2.5 sm:gap-3">
          <span className="font-heading font-black text-2xl sm:text-3xl text-slate-950">
            {formatPrice(effectivePrice)}
          </span>
          {discountPct > 0 && (
            <>
              <span className="text-base sm:text-lg text-slate-400 line-through">
                {formatPrice(product.price)}
              </span>
              <span className="px-2.5 py-0.5 rounded-lg bg-rose-100 text-rose-700 text-xs font-bold">
                Save {discountPct}%
              </span>
            </>
          )}
        </div>

        {/* Availability */}
        <div
          className={`px-4 py-2.5 rounded-xl border text-xs font-semibold flex items-center gap-2 ${
            product.stock > 0
              ? "bg-emerald-50 border-emerald-200 text-emerald-800"
              : "bg-rose-50 border-rose-200 text-rose-800"
          }`}
        >
          <Check className="w-4 h-4" />
          {product.stock > 0
            ? `In Stock (${product.stock} units ready for dispatch)`
            : "Currently Sold Out"}
        </div>

        {product.short_description && (
          <p className="text-sm text-slate-600 leading-relaxed">{product.short_description}</p>
        )}

        {/* Variants */}
        <div className="space-y-4 pt-2">
          {product.sizes.length > 0 && (
            <div className="space-y-2">
              <label className="text-xs font-bold uppercase tracking-wider text-slate-700">
                Size / Variant
              </label>
              <div className="flex flex-wrap gap-2">
                {product.sizes.map((size) => (
                  <button
                    key={size}
                    type="button"
                    onClick={() => setSelectedSize(size)}
                    className={`px-3.5 py-2 rounded-xl text-xs font-bold border transition-colors ${
                      selectedSize === size
                        ? "bg-slate-950 text-white border-slate-950"
                        : "bg-white text-slate-700 border-slate-200 hover:border-slate-400"
                    }`}
                  >
                    {size}
                  </button>
                ))}
              </div>
            </div>
          )}

          {product.colors.length > 0 && (
            <div className="space-y-2">
              <label className="text-xs font-bold uppercase tracking-wider text-slate-700">
                Color / Finish
              </label>
              <div className="flex flex-wrap gap-2">
                {product.colors.map((color) => (
                  <button
                    key={color}
                    type="button"
                    onClick={() => setSelectedColor(color)}
                    className={`px-3.5 py-2 rounded-xl text-xs font-bold border transition-colors ${
                      selectedColor === color
                        ? "bg-slate-950 text-white border-slate-950"
                        : "bg-white text-slate-700 border-slate-200 hover:border-slate-400"
                    }`}
                  >
                    {color}
                  </button>
                ))}
              </div>
            </div>
          )}

          {/* Quantity + Add to Bag */}
          <div className="flex flex-wrap sm:flex-nowrap items-center gap-3 pt-2">
            <div className="inline-flex items-center rounded-xl border border-slate-300 bg-white shrink-0">
              <button
                type="button"
                onClick={() => setQuantity((q) => Math.max(1, q - 1))}
                className="p-3 text-slate-600 hover:text-slate-950"
                aria-label="Decrease quantity"
              >
                <Minus className="w-4 h-4" />
              </button>
              <span className="w-10 text-center font-bold text-sm">{quantity}</span>
              <button
                type="button"
                onClick={() => setQuantity((q) => Math.min(Math.max(1, product.stock), q + 1))}
                className="p-3 text-slate-600 hover:text-slate-950"
                aria-label="Increase quantity"
              >
                <Plus className="w-4 h-4" />
              </button>
            </div>

            <button
              type="button"
              disabled={loading || product.stock <= 0}
              onClick={handleAddToCart}
              className="flex-1 min-w-[180px] py-3.5 px-6 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204] disabled:opacity-50 inline-flex items-center justify-center gap-2 transition-colors"
            >
              <ShoppingBag className="w-4 h-4" />
              {loading ? "Adding..." : "Add to Bag"}
            </button>
          </div>

          {feedback && (
            <p className="text-xs font-semibold text-rose-600">{feedback}</p>
          )}
        </div>

        {/* Accordions */}
        <div className="space-y-3 pt-4 border-t border-slate-200">
          <details open className="bg-white rounded-2xl border border-slate-200 p-4">
            <summary className="font-heading font-bold text-sm text-slate-950 cursor-pointer">
              Product Details & Specifications
            </summary>
            <div className="mt-3 text-xs text-slate-600 space-y-2 leading-relaxed">
              {product.description && <p>{product.description}</p>}
              {product.material && (
                <p>
                  <strong className="text-slate-900">Material / Spec:</strong> {product.material}
                </p>
              )}
            </div>
          </details>

          <details className="bg-white rounded-2xl border border-slate-200 p-4">
            <summary className="font-heading font-bold text-sm text-slate-950 cursor-pointer">
              Delivery & Return Policy
            </summary>
            <div className="mt-3 text-xs text-slate-600 space-y-2 leading-relaxed">
              <p className="flex items-center gap-2">
                <Truck className="w-4 h-4 text-[#b89104]" /> 1–2 days inside Dhaka, 2–4 days nationwide.
              </p>
              <p className="flex items-center gap-2">
                <ShieldCheck className="w-4 h-4 text-[#b89104]" /> 7-day hassle-free return and exchange.
              </p>
            </div>
          </details>
        </div>
      </div>
    </div>
  );
}

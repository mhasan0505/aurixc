import Link from "next/link";
import { ArrowRight } from "lucide-react";
import type { Product } from "@/lib/types";
import {
  formatPrice,
  getDiscountPercentage,
  getEffectivePrice,
  resolveImageUrl,
} from "@/lib/utils";

export function ProductCard({ product }: { product: Product }) {
  const effectivePrice = getEffectivePrice(product.price, product.sale_price);
  const discountPct = getDiscountPercentage(product.price, product.sale_price);
  const imageUrl = resolveImageUrl(product.featured_image, "/images/aurixc/hero-main.jpg");

  return (
    <div className="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden light-card-shadow light-card-hover flex flex-col">
      <Link href={`/shop/${product.slug}`} className="relative aspect-square bg-slate-50/80 overflow-hidden block">
        <img
          src={imageUrl}
          alt={product.name}
          className="w-full h-full object-contain p-2 sm:p-3 transition-transform duration-500 group-hover:scale-105"
          loading="lazy"
        />

        {/* Top-left badges */}
        <div className="absolute top-2 left-2 sm:top-3 sm:left-3 flex flex-col gap-1 sm:gap-1.5">
          {discountPct > 0 && (
            <span className="px-1.5 sm:px-2 py-0.5 rounded-md sm:rounded-lg bg-rose-600 text-white text-[9px] sm:text-[10px] font-bold">
              -{discountPct}%
            </span>
          )}
          {product.is_new_arrival === 1 && (
            <span className="px-1.5 sm:px-2 py-0.5 rounded-md sm:rounded-lg bg-[#F1C207] text-slate-950 text-[9px] sm:text-[10px] font-black uppercase">
              NEW
            </span>
          )}
        </div>

        {/* Top-right stock badge */}
        <div className="absolute top-2 right-2 sm:top-3 sm:right-3">
          {product.stock > 0 ? (
            <span className="inline-flex items-center gap-1 px-1.5 sm:px-2 py-0.5 rounded-full bg-white/95 border border-emerald-200 text-emerald-700 text-[9px] sm:text-[10px] font-bold">
              <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse" />
              <span className="hidden xs:inline sm:inline">In Stock</span>
            </span>
          ) : (
            <span className="px-1.5 sm:px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[9px] sm:text-[10px] font-bold">
              Sold Out
            </span>
          )}
        </div>

        {/* Desktop hover overlay */}
        <div className="hidden sm:flex absolute inset-x-3 bottom-3 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200">
          <span className="w-full py-2 rounded-xl bg-slate-950/90 text-white text-xs font-bold text-center backdrop-blur-xs">
            View Details
          </span>
        </div>
      </Link>

      <div className="p-2.5 sm:p-4 flex-1 flex flex-col justify-between gap-2 sm:gap-3">
        <div>
          <div className="flex items-center justify-between gap-1.5 sm:gap-2 text-[10px] sm:text-[11px] text-slate-400 mb-1">
            <span className="font-semibold uppercase tracking-wider truncate">
              {product.category_name || "Curated"}
            </span>
            {product.stock > 0 && product.stock <= 5 && (
              <span className="text-amber-600 font-bold shrink-0 hidden sm:inline">Only {product.stock} left</span>
            )}
          </div>
          <Link
            href={`/shop/${product.slug}`}
            className="font-heading font-bold text-xs sm:text-sm text-slate-900 group-hover:text-slate-950 line-clamp-2 leading-snug"
          >
            {product.name}
          </Link>
        </div>

        <div className="flex items-end justify-between gap-1.5 sm:gap-2 pt-2 border-t border-slate-100">
          <div className="min-w-0">
            <p className="font-heading font-black text-sm sm:text-base text-slate-950 truncate">
              {formatPrice(effectivePrice)}
            </p>
            {discountPct > 0 && (
              <p className="text-[10px] sm:text-xs text-slate-400 line-through truncate">{formatPrice(product.price)}</p>
            )}
          </div>
          <Link
            href={`/shop/${product.slug}`}
            className="w-7 h-7 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-slate-100 text-slate-700 hover:bg-[#F1C207] hover:text-slate-950 inline-flex items-center justify-center transition-colors shrink-0"
            aria-label={`View ${product.name}`}
          >
            <ArrowRight className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
          </Link>
        </div>
      </div>
    </div>
  );
}

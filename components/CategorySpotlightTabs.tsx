"use client";

import Link from "next/link";
import { useState } from "react";
import { ArrowRight } from "lucide-react";
import type { Category, Product } from "@/lib/types";
import { ProductCard } from "./ProductCard";

export function CategorySpotlightTabs({
  categories,
  spotlights,
}: {
  categories: Category[];
  spotlights: Record<string, Product[]>;
}) {
  const [activeSlug, setActiveSlug] = useState(categories[0]?.slug || "");
  if (categories.length === 0) return null;

  const activeCategory = categories.find((c) => c.slug === activeSlug) || categories[0];
  const products = spotlights[activeCategory.slug] || [];

  return (
    <section className="space-y-6">
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <p className="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104]">
            Department Spotlight
          </p>
          <h2 className="font-heading font-black text-2xl sm:text-3xl text-slate-950 tracking-tight mt-1">
            Curated Across Four Worlds
          </h2>
        </div>

        <div className="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 sm:flex-wrap no-scrollbar">
          {categories.map((cat) => (
            <button
              key={cat.id}
              type="button"
              onClick={() => setActiveSlug(cat.slug)}
              className={`px-3.5 sm:px-4 py-2 rounded-full text-xs font-bold transition-colors shrink-0 ${
                cat.slug === activeCategory.slug
                  ? "bg-slate-950 text-white"
                  : "bg-white border border-slate-200 text-slate-700 hover:border-slate-400"
              }`}
            >
              {cat.name}
            </button>
          ))}
        </div>
      </div>

      <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
        {products.map((product) => (
          <ProductCard key={product.id} product={product} />
        ))}
      </div>

      <div className="text-center pt-2">
        <Link
          href={`/shop?category=${activeCategory.slug}`}
          className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-xs font-bold hover:border-slate-950 transition-colors"
        >
          View All {activeCategory.name} <ArrowRight className="w-3.5 h-3.5" />
        </Link>
      </div>
    </section>
  );
}

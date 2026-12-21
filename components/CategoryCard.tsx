import Link from "next/link";
import { ArrowRight } from "lucide-react";
import type { Category } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";

export function CategoryCard({ category }: { category: Category }) {
  const imageUrl = resolveImageUrl(category.image, "/images/aurixc/hero-main.jpg");
  const count = category.total_count ?? category.products_count ?? 0;

  return (
    <Link
      href={`/shop?category=${category.slug}`}
      className="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-slate-900 block light-card-shadow light-card-hover"
    >
      <img
        src={imageUrl}
        alt={category.name}
        className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
        loading="lazy"
      />
      <div className="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent" />

      <div className="absolute top-3.5 left-3.5">
        <span className="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-xs text-slate-950 text-[10px] font-bold">
          {count} {count === 1 ? "Item" : "Items"}
        </span>
      </div>

      <div className="absolute inset-x-4 bottom-4 text-white space-y-1.5">
        <h3 className="font-heading font-black text-xl tracking-tight">{category.name}</h3>
        {category.description && (
          <p className="text-xs text-slate-200/90 line-clamp-2 leading-relaxed">
            {category.description}
          </p>
        )}
        <span className="inline-flex items-center gap-1.5 text-xs font-bold text-[#F1C207] pt-1 group-hover:gap-2.5 transition-all">
          Explore {category.name} <ArrowRight className="w-3.5 h-3.5" />
        </span>
      </div>
    </Link>
  );
}

import Link from "next/link";
import { ArrowRight, Sparkles, ShieldCheck, Truck, CreditCard, Award } from "lucide-react";
import { getActiveCategoriesTree, getDB, mapProductRow } from "@/lib/db";
import type { Banner, Lookbook, Product } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";
import { CategoryCard } from "@/components/CategoryCard";
import { CategorySpotlightTabs } from "@/components/CategorySpotlightTabs";
import { HeroCarousel } from "@/components/HeroCarousel";
import { ProductCard } from "@/components/ProductCard";

export const dynamic = "force-dynamic";

export default async function HomePage() {
  const db = getDB();
  const [bannersRes, categories, featuredRes, newArrivalsRes, lookbooksRes] = await Promise.all([
    db.prepare("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC").all<Banner>(),
    getActiveCategoriesTree(),
    db
      .prepare(
        `SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.is_active = 1 AND p.is_featured = 1
         ORDER BY p.created_at DESC, p.id DESC
         LIMIT 8`
      )
      .all<Record<string, unknown>>(),
    db
      .prepare(
        `SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.is_active = 1 AND p.is_new_arrival = 1
         ORDER BY p.created_at DESC, p.id DESC
         LIMIT 8`
      )
      .all<Record<string, unknown>>(),
    db
      .prepare("SELECT * FROM lookbooks WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT 2")
      .all<Lookbook>(),
  ]);

  const featuredCategories = categories.filter((c) => c.is_featured === 1).slice(0, 4);
  const featuredProducts = featuredRes.results.map(mapProductRow);
  const newArrivals = newArrivalsRes.results.map(mapProductRow);

  const spotlights: Record<string, Product[]> = {};
  for (const parent of featuredCategories) {
    const ids = [parent.id, ...(parent.children?.map((c) => c.id) || [])];
    const placeholders = ids.map(() => "?").join(",");
    const res = await db
      .prepare(
        `SELECT p.*, c.name AS category_name, c.slug AS category_slug
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.is_active = 1 AND p.category_id IN (${placeholders})
         ORDER BY p.created_at DESC, p.id DESC
         LIMIT 4`
      )
      .bind(...ids)
      .all<Record<string, unknown>>();
    spotlights[parent.slug] = res.results.map(mapProductRow);
  }

  const editorial = lookbooksRes.results[0];

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8 space-y-10 sm:space-y-14 lg:space-y-16">
      {/* Hero Carousel */}
      <HeroCarousel banners={bannersRes.results} />

      {/* Trust Pillars */}
      <section className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        {[
          { icon: Truck, title: "Express Nationwide Shipping", desc: "Fast tracked delivery across all 64 districts" },
          { icon: ShieldCheck, title: "Verified Authenticity", desc: "Every item inspected before dispatch" },
          { icon: CreditCard, title: "Cash on Delivery", desc: "Pay conveniently at your doorstep nationwide" },
          { icon: Award, title: "7-Day Hassle-Free Return", desc: "Easy exchanges and transparent support" },
        ].map((pillar) => (
          <div
            key={pillar.title}
            className="bg-stone-50 border border-slate-200/80 rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row items-start gap-2.5 sm:gap-3.5"
          >
            <div className="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center shrink-0">
              <pillar.icon className="w-4 h-4 sm:w-5 sm:h-5" />
            </div>
            <div>
              <h3 className="font-heading font-bold text-xs sm:text-sm text-slate-950 leading-snug">{pillar.title}</h3>
              <p className="text-[11px] sm:text-xs text-slate-500 mt-0.5 leading-relaxed">{pillar.desc}</p>
            </div>
          </div>
        ))}
      </section>

      {/* Shop by Category */}
      <section className="space-y-5 sm:space-y-6">
        <div className="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p className="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104]">
              Four Curated Pillars
            </p>
            <h2 className="font-heading font-black text-xl sm:text-3xl text-slate-950 tracking-tight mt-1">
              Shop by Department
            </h2>
          </div>
          <Link
            href="/shop"
            className="text-xs font-bold text-slate-900 hover:text-[#b89104] inline-flex items-center gap-1 shrink-0"
          >
            Browse Full Catalog <ArrowRight className="w-3.5 h-3.5" />
          </Link>
        </div>

        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
          {featuredCategories.map((cat) => (
            <CategoryCard key={cat.id} category={cat} />
          ))}
        </div>
      </section>

      {/* Interactive Category Spotlight Tabs */}
      <CategorySpotlightTabs categories={featuredCategories} spotlights={spotlights} />

      {/* Featured Products */}
      <section className="space-y-5 sm:space-y-6">
        <div className="text-center max-w-xl mx-auto">
          <p className="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104]">
            Editor&apos;s Picks
          </p>
          <h2 className="font-heading font-black text-xl sm:text-3xl text-slate-950 tracking-tight mt-1">
            Featured Products
          </h2>
          <div className="w-8 h-0.5 bg-[#F1C207] mx-auto mt-3" />
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
          {featuredProducts.map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      </section>

      {/* Editorial Lookbook Feature */}
      {editorial && (
        <section className="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 overflow-hidden light-card-shadow grid grid-cols-1 lg:grid-cols-5">
          <div className="lg:col-span-2 aspect-[4/3] lg:aspect-auto bg-slate-900">
            <img
              src={resolveImageUrl(editorial.image_path)}
              alt={editorial.title}
              className="w-full h-full object-cover"
            />
          </div>
          <div className="lg:col-span-3 p-5 sm:p-10 lg:p-12 flex flex-col justify-center space-y-3 sm:space-y-4">
            <span className="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104]">
              <Sparkles className="w-3.5 h-3.5" /> {editorial.season || "Editorial"}
            </span>
            <h2 className="font-heading font-black text-xl sm:text-3xl text-slate-950 tracking-tight">
              {editorial.title}
            </h2>
            <p className="text-xs sm:text-base text-slate-600 leading-relaxed">
              {editorial.excerpt}
            </p>
            <div className="pt-2 flex flex-wrap gap-3">
              <Link
                href={`/lookbooks/${editorial.slug}`}
                className="inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-slate-950 text-white font-bold text-xs hover:bg-slate-800 transition-colors"
              >
                Read Editorial <ArrowRight className="w-4 h-4 text-[#F1C207]" />
              </Link>
              <Link
                href="/lookbooks"
                className="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition-colors"
              >
                All Lookbooks
              </Link>
            </div>
          </div>
        </section>
      )}

      {/* New Season Arrivals */}
      <section className="space-y-5 sm:space-y-6">
        <div className="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p className="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104]">
              Just Landed
            </p>
            <h2 className="font-heading font-black text-xl sm:text-3xl text-slate-950 tracking-tight mt-1">
              New Season Arrivals
            </h2>
          </div>
          <Link
            href="/shop?sort=newest"
            className="text-xs font-bold text-slate-900 hover:text-[#b89104] inline-flex items-center gap-1 shrink-0"
          >
            Shop All New <ArrowRight className="w-3.5 h-3.5" />
          </Link>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
          {newArrivals.map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      </section>

      {/* Welcome Coupon Banner */}
      <section className="bg-slate-950 text-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 lg:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5 sm:gap-6">
        <div className="space-y-2 max-w-xl">
          <span className="inline-block px-3 py-1 rounded-full bg-[#F1C207]/15 text-[#F1C207] text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.2em]">
            Exclusive Member Voucher
          </span>
          <h2 className="font-heading font-black text-xl sm:text-3xl tracking-tight">
            Enjoy 10% Off Your First Curated Order
          </h2>
          <p className="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Apply voucher code <span className="font-mono font-bold text-[#F1C207]">AURIXC10</span> at
            checkout on orders over ৳1,000, or use{" "}
            <span className="font-mono font-bold text-[#F1C207]">WELCOME500</span> for ৳500 off orders over ৳3,500.
          </p>
        </div>
        <Link
          href="/shop"
          className="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 sm:py-3.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204] transition-colors shrink-0"
        >
          Start Shopping <ArrowRight className="w-4 h-4" />
        </Link>
      </section>
    </div>
  );
}

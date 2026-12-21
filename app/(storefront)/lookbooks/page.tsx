import Link from "next/link";
import { ArrowRight } from "lucide-react";
import { getDB } from "@/lib/db";
import type { Lookbook } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function LookbooksPage() {
  const db = getDB();
  const { results: lookbooks } = await db
    .prepare("SELECT * FROM lookbooks WHERE is_published = 1 ORDER BY sort_order ASC, id DESC")
    .all<Lookbook>();

  return (
    <div>
      <PageHeader
        tag="EDITORIAL LOOKBOOKS"
        title="Seasonal Stories & Style Guides"
        subtitle="Explore how our fashion, electronics, crockeries, and cosmetics pieces come together for modern living."
      />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-2 gap-8">
        {lookbooks.map((lb) => (
          <Link
            key={lb.id}
            href={`/lookbooks/${lb.slug}`}
            className="group bg-white rounded-3xl border border-slate-200 overflow-hidden light-card-shadow light-card-hover flex flex-col"
          >
            <div className="aspect-[16/10] bg-slate-900 overflow-hidden">
              <img
                src={resolveImageUrl(lb.image_path)}
                alt={lb.title}
                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
              />
            </div>
            <div className="p-6 space-y-2.5 flex-1 flex flex-col justify-between">
              <div className="space-y-2">
                {lb.season && (
                  <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-[#b89104]">
                    {lb.season}
                  </span>
                )}
                <h2 className="font-heading font-black text-xl text-slate-950">{lb.title}</h2>
                {lb.excerpt && <p className="text-xs text-slate-600 leading-relaxed">{lb.excerpt}</p>}
              </div>
              <span className="inline-flex items-center gap-1.5 text-xs font-bold text-slate-950 group-hover:text-[#b89104] pt-2">
                Read Editorial <ArrowRight className="w-3.5 h-3.5" />
              </span>
            </div>
          </Link>
        ))}
      </div>
    </div>
  );
}

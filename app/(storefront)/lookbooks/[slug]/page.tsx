import Link from "next/link";
import { notFound } from "next/navigation";
import { ArrowRight } from "lucide-react";
import { getDB } from "@/lib/db";
import type { Lookbook } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function LookbookDetailPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const db = getDB();
  const lb = await db
    .prepare("SELECT * FROM lookbooks WHERE slug = ? AND is_published = 1")
    .bind(slug)
    .first<Lookbook>();

  if (!lb) notFound();

  return (
    <div>
      <PageHeader tag={lb.season || "EDITORIAL"} title={lb.title} subtitle={lb.excerpt || undefined} />
      <article className="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-8">
        <div className="aspect-[16/9] rounded-3xl overflow-hidden bg-slate-900 light-card-shadow">
          <img
            src={resolveImageUrl(lb.image_path)}
            alt={lb.title}
            className="w-full h-full object-cover"
          />
        </div>

        <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 space-y-4 light-card-shadow">
          <p className="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">
            {lb.content || lb.excerpt}
          </p>
        </div>

        <div className="flex flex-wrap items-center justify-center gap-3">
          <Link
            href="/shop"
            className="px-6 py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204] inline-flex items-center gap-2"
          >
            Shop the Collection <ArrowRight className="w-4 h-4" />
          </Link>
          <Link
            href="/lookbooks"
            className="px-6 py-3 rounded-xl border border-slate-300 bg-white text-slate-800 font-bold text-xs hover:bg-slate-50"
          >
            All Lookbooks
          </Link>
        </div>
      </article>
    </div>
  );
}

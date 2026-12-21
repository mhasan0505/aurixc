import Link from "next/link";
import { notFound } from "next/navigation";
import { Star } from "lucide-react";
import { getDB, getProductWithRelations, mapProductRow } from "@/lib/db";
import { ProductCard } from "@/components/ProductCard";
import { ProductDetailClient } from "@/components/ProductDetailClient";

export const dynamic = "force-dynamic";

export default async function ProductShowPage({
  params,
}: {
  params: Promise<{ slug: string }>;
}) {
  const { slug } = await params;
  const product = await getProductWithRelations(slug);
  if (!product) notFound();

  const db = getDB();
  const { results: relatedRows } = await db
    .prepare(
      `SELECT p.*, c.name AS category_name, c.slug AS category_slug
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
       WHERE p.is_active = 1 AND p.category_id = ? AND p.id != ?
       ORDER BY p.created_at DESC
       LIMIT 4`
    )
    .bind(product.category_id, product.id)
    .all<Record<string, unknown>>();
  const related = relatedRows.map(mapProductRow);

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-10 sm:space-y-14">
      {/* Breadcrumb */}
      <nav className="text-xs text-slate-500 flex items-center gap-2 flex-wrap">
        <Link href="/" className="hover:text-slate-950">Home</Link>
        <span>/</span>
        <Link href="/shop" className="hover:text-slate-950">Shop</Link>
        {product.category_slug && (
          <>
            <span>/</span>
            <Link href={`/shop?category=${product.category_slug}`} className="hover:text-slate-950">
              {product.category_name}
            </Link>
          </>
        )}
        <span>/</span>
        <span className="text-slate-900 font-semibold">{product.name}</span>
      </nav>

      <ProductDetailClient product={product} />

      {/* Verified Reviews */}
      {product.reviews && product.reviews.length > 0 && (
        <section className="space-y-5 pt-8 border-t border-slate-200">
          <h2 className="font-heading font-black text-2xl text-slate-950">Verified Reviews</h2>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
            {product.reviews.map((rev) => (
              <div key={rev.id} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5 light-card-shadow">
                <div className="flex items-center justify-between">
                  <p className="font-heading font-bold text-sm text-slate-950">{rev.reviewer_name}</p>
                  <div className="flex items-center gap-0.5 text-[#F1C207]">
                    {Array.from({ length: rev.rating }).map((_, i) => (
                      <Star key={i} className="w-3.5 h-3.5 fill-current" />
                    ))}
                  </div>
                </div>
                {rev.comment && <p className="text-xs text-slate-600 leading-relaxed">{rev.comment}</p>}
              </div>
            ))}
          </div>
        </section>
      )}

      {/* Related Products */}
      {related.length > 0 && (
        <section className="space-y-5 pt-8 border-t border-slate-200">
          <h2 className="font-heading font-black text-xl sm:text-2xl text-slate-950">You May Also Like</h2>
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
            {related.map((p) => (
              <ProductCard key={p.id} product={p} />
            ))}
          </div>
        </section>
      )}
    </div>
  );
}

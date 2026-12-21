import Link from "next/link";
import { notFound } from "next/navigation";
import { getDB, mapProductRow } from "@/lib/db";
import type { Category, ProductImage } from "@/lib/types";
import { ProductForm } from "@/components/admin/ProductForm";

export const dynamic = "force-dynamic";

export default async function EditProductPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const { id } = await params;
  const db = getDB();
  const [row, categoriesRes, imagesRes] = await Promise.all([
    db.prepare("SELECT * FROM products WHERE id = ?").bind(Number(id)).first<Record<string, unknown>>(),
    db.prepare("SELECT * FROM categories ORDER BY parent_id ASC, sort_order ASC").all<Category>(),
    db.prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC").bind(Number(id)).all<ProductImage>(),
  ]);

  if (!row) notFound();
  const product = mapProductRow(row);
  product.images = imagesRes.results;

  return (
    <div className="space-y-5">
      <div>
        <Link href="/admin/products" className="text-xs font-bold text-slate-500 hover:text-slate-950">
          ← Back to Products
        </Link>
        <h2 className="font-heading font-black text-2xl text-slate-950 mt-1">Edit: {product.name}</h2>
      </div>
      <ProductForm categories={categoriesRes.results} product={product} />
    </div>
  );
}

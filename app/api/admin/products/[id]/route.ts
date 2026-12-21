import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function PUT(
  req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const productId = Number(id);
  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const name = String(body.name || "").trim();
  const categoryId = Number(body.category_id);
  const price = Number(body.price);

  if (!name || !categoryId || Number.isNaN(price) || price < 0) {
    return NextResponse.json({ error: "Name, category, and valid price are required." }, { status: 422 });
  }

  const salePrice = body.sale_price !== "" && body.sale_price !== null && body.sale_price !== undefined
    ? Number(body.sale_price)
    : null;
  if (salePrice !== null && salePrice >= price) {
    return NextResponse.json({ error: "Sale price must be less than regular price." }, { status: 422 });
  }

  const sizes = String(body.sizes || "Standard")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);
  const colors = String(body.colors || "Default")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);

  const db = getDB();
  try {
    await db
      .prepare(
        `UPDATE products SET
          category_id = ?, name = ?, sku = COALESCE(NULLIF(?, ''), sku),
          short_description = ?, description = ?, gender = ?, material = ?,
          price = ?, sale_price = ?, stock = ?, sizes = ?, colors = ?,
          featured_image = COALESCE(NULLIF(?, ''), featured_image),
          is_featured = ?, is_new_arrival = ?, is_bestseller = ?, is_active = ?,
          updated_at = datetime('now')
         WHERE id = ?`
      )
      .bind(
        categoryId,
        name,
        String(body.sku || "").trim(),
        String(body.short_description || "").trim() || null,
        String(body.description || "").trim() || null,
        String(body.gender || "unisex"),
        String(body.material || "").trim() || null,
        price,
        salePrice,
        Math.max(0, Number(body.stock ?? 0)),
        JSON.stringify(sizes.length ? sizes : ["Standard"]),
        JSON.stringify(colors.length ? colors : ["Default"]),
        String(body.featured_image || "").trim(),
        body.is_featured ? 1 : 0,
        body.is_new_arrival ? 1 : 0,
        body.is_bestseller ? 1 : 0,
        body.is_active ? 1 : 0,
        productId
      )
      .run();

    if (typeof body.gallery_urls === "string") {
      const galleryLines = body.gallery_urls
        .split("\n")
        .map((s) => s.trim())
        .filter(Boolean);
      await db.prepare("DELETE FROM product_images WHERE product_id = ?").bind(productId).run();
      if (galleryLines.length > 0) {
        await db.batch(
          galleryLines.map((url, idx) =>
            db
              .prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)")
              .bind(productId, url, idx === 0 ? 1 : 0, idx)
          )
        );
      }
    }

    return NextResponse.json({ message: "Product updated." });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to update product" },
      { status: 400 }
    );
  }
}

export async function DELETE(
  _req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const db = getDB();
  await db.prepare("DELETE FROM products WHERE id = ?").bind(Number(id)).run();
  return NextResponse.json({ message: "Product deleted." });
}

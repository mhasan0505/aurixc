import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";
import { slugify } from "@/lib/utils";

export async function PUT(
  req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const name = String(body.name || "").trim();
  if (!name) return NextResponse.json({ error: "Name is required." }, { status: 422 });

  const slug = String(body.slug || "").trim() || slugify(name);
  const parentId = body.parent_id ? Number(body.parent_id) : null;

  const db = getDB();
  try {
    await db
      .prepare(
        `UPDATE categories SET
          name = ?, slug = ?, description = ?,
          image = COALESCE(NULLIF(?, ''), image),
          parent_id = ?, sort_order = ?, is_featured = ?, is_active = ?,
          updated_at = datetime('now')
         WHERE id = ?`
      )
      .bind(
        name,
        slug,
        String(body.description || "").trim() || null,
        String(body.image || "").trim(),
        parentId,
        Number(body.sort_order ?? 0),
        body.is_featured ? 1 : 0,
        body.is_active ? 1 : 0,
        Number(id)
      )
      .run();
    return NextResponse.json({ message: "Category updated." });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to update category" },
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
  await db.prepare("DELETE FROM categories WHERE id = ?").bind(Number(id)).run();
  return NextResponse.json({ message: "Category deleted." });
}

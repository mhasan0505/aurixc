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
  const title = String(body.title || "").trim();
  const imagePath = String(body.image_path || "").trim();
  if (!title || !imagePath) {
    return NextResponse.json({ error: "Title and cover image are required." }, { status: 422 });
  }

  const slug = String(body.slug || "").trim() || slugify(title);
  const db = getDB();
  try {
    await db
      .prepare(
        `UPDATE lookbooks SET
          title = ?, slug = ?, season = ?, excerpt = ?, content = ?,
          image_path = ?, sort_order = ?, is_published = ?, updated_at = datetime('now')
         WHERE id = ?`
      )
      .bind(
        title,
        slug,
        String(body.season || "").trim() || null,
        String(body.excerpt || "").trim() || null,
        String(body.content || "").trim() || null,
        imagePath,
        Number(body.sort_order ?? 0),
        body.is_published ? 1 : 0,
        Number(id)
      )
      .run();
    return NextResponse.json({ message: "Lookbook updated." });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to update lookbook" },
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
  await db.prepare("DELETE FROM lookbooks WHERE id = ?").bind(Number(id)).run();
  return NextResponse.json({ message: "Lookbook deleted." });
}

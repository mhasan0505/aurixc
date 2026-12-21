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
  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const title = String(body.title || "").trim();
  const imagePath = String(body.image_path || "").trim();
  if (!title || !imagePath) {
    return NextResponse.json({ error: "Title and image path are required." }, { status: 422 });
  }

  const db = getDB();
  await db
    .prepare(
      `UPDATE banners SET
        title = ?, subtitle = ?, tag = ?, button_text = ?, button_url = ?,
        image_path = ?, sort_order = ?, is_active = ?, updated_at = datetime('now')
       WHERE id = ?`
    )
    .bind(
      title,
      String(body.subtitle || "").trim() || null,
      String(body.tag || "").trim() || null,
      String(body.button_text || "").trim() || "Explore Collection",
      String(body.button_url || "").trim() || "/shop",
      imagePath,
      Number(body.sort_order ?? 0),
      body.is_active ? 1 : 0,
      Number(id)
    )
    .run();

  return NextResponse.json({ message: "Banner updated." });
}

export async function DELETE(
  _req: NextRequest,
  context: { params: Promise<{ id: string }> }
): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const { id } = await context.params;
  const db = getDB();
  await db.prepare("DELETE FROM banners WHERE id = ?").bind(Number(id)).run();
  return NextResponse.json({ message: "Banner deleted." });
}

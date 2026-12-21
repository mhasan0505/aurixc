import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";
import { slugify } from "@/lib/utils";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const title = String(body.title || "").trim();
  const imagePath = String(body.image_path || "").trim();
  if (!title || !imagePath) {
    return NextResponse.json({ error: "Title and cover image are required." }, { status: 422 });
  }

  const slug = String(body.slug || "").trim() || slugify(title);
  const db = getDB();
  try {
    const res = await db
      .prepare(
        `INSERT INTO lookbooks (title, slug, season, excerpt, content, image_path, sort_order, is_published)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)`
      )
      .bind(
        title,
        slug,
        String(body.season || "").trim() || null,
        String(body.excerpt || "").trim() || null,
        String(body.content || "").trim() || null,
        imagePath,
        Number(body.sort_order ?? 0),
        body.is_published === false ? 0 : 1
      )
      .run();
    return NextResponse.json({ id: Number(res.meta.last_row_id), message: "Lookbook created." }, { status: 201 });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to create lookbook" },
      { status: 400 }
    );
  }
}

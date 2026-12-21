import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const title = String(body.title || "").trim();
  const imagePath = String(body.image_path || "").trim();
  if (!title || !imagePath) {
    return NextResponse.json({ error: "Title and image path are required." }, { status: 422 });
  }

  const db = getDB();
  const res = await db
    .prepare(
      `INSERT INTO banners (title, subtitle, tag, button_text, button_url, image_path, sort_order, is_active)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)`
    )
    .bind(
      title,
      String(body.subtitle || "").trim() || null,
      String(body.tag || "").trim() || null,
      String(body.button_text || "").trim() || "Explore Collection",
      String(body.button_url || "").trim() || "/shop",
      imagePath,
      Number(body.sort_order ?? 0),
      body.is_active === false ? 0 : 1
    )
    .run();

  return NextResponse.json({ id: Number(res.meta.last_row_id), message: "Banner created." }, { status: 201 });
}

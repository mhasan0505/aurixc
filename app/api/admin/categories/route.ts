import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { getDB } from "@/lib/db";
import { slugify } from "@/lib/utils";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  const name = String(body.name || "").trim();
  if (!name) return NextResponse.json({ error: "Name is required." }, { status: 422 });

  const slug = String(body.slug || "").trim() || slugify(name);
  const parentId = body.parent_id ? Number(body.parent_id) : null;

  const db = getDB();
  try {
    const res = await db
      .prepare(
        `INSERT INTO categories (name, slug, description, image, parent_id, sort_order, is_featured, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)`
      )
      .bind(
        name,
        slug,
        String(body.description || "").trim() || null,
        String(body.image || "").trim() || null,
        parentId,
        Number(body.sort_order ?? 0),
        body.is_featured ? 1 : 0,
        body.is_active === false ? 0 : 1
      )
      .run();
    return NextResponse.json({ id: Number(res.meta.last_row_id), message: "Category created." }, { status: 201 });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Failed to create category" },
      { status: 400 }
    );
  }
}

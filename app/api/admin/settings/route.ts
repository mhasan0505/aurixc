import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { setSetting } from "@/lib/db";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, unknown>;
  for (const [key, val] of Object.entries(body)) {
    if (!key) continue;
    const group = key.startsWith("shurjopay") ? "shurjopay" : "general";
    await setSetting(key, String(val ?? ""), group);
  }

  return NextResponse.json({ message: "Settings saved successfully." });
}

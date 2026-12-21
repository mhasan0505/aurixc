import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { setSetting } from "@/lib/db";
import { authenticateShurjopay } from "@/lib/shurjopay";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const body = (await req.json().catch(() => ({}))) as Record<string, string | undefined>;
  if (body.shurjopay_username && body.shurjopay_password) {
    await setSetting("shurjopay_username", body.shurjopay_username, "shurjopay");
    await setSetting("shurjopay_password", body.shurjopay_password, "shurjopay");
    await setSetting("shurjopay_environment", body.shurjopay_environment || "sandbox", "shurjopay");
    if (body.shurjopay_server_url) {
      await setSetting("shurjopay_server_url", body.shurjopay_server_url, "shurjopay");
    }
    if (body.shurjopay_prefix) {
      await setSetting("shurjopay_prefix", body.shurjopay_prefix, "shurjopay");
    }
  }

  const result = await authenticateShurjopay();
  return NextResponse.json(result, { status: result.success ? 200 : 400 });
}

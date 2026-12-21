import { NextRequest, NextResponse } from "next/server";
import { requireAdmin } from "@/lib/auth";
import { uploadImageToR2 } from "@/lib/r2";

export async function POST(req: NextRequest): Promise<Response> {
  const admin = await requireAdmin();
  if (!admin) return NextResponse.json({ error: "Unauthorized" }, { status: 401 });

  const formData = await req.formData().catch(() => null);
  const file = formData?.get("file");
  const folder = formData?.get("folder")?.toString() || "products";

  if (!(file instanceof File) || file.size === 0) {
    return NextResponse.json({ error: "Please select an image file." }, { status: 400 });
  }

  try {
    const url = await uploadImageToR2(file, folder);
    return NextResponse.json({ url });
  } catch (error) {
    return NextResponse.json(
      { error: error instanceof Error ? error.message : "Upload failed" },
      { status: 400 }
    );
  }
}

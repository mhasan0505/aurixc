import { NextRequest, NextResponse } from "next/server";
import { getBucket } from "@/lib/db";

export async function GET(
  _req: NextRequest,
  context: { params: Promise<{ key: string[] }> }
): Promise<Response> {
  const { key } = await context.params;
  const objectKey = key.map((s) => decodeURIComponent(s)).join("/");
  const bucket = getBucket();
  const obj = await bucket.get(objectKey);

  if (!obj) {
    return NextResponse.json({ error: "Not found" }, { status: 404 });
  }

  const headers = new Headers();
  obj.writeHttpMetadata(headers);
  headers.set("etag", obj.httpEtag);
  if (!headers.has("cache-control")) {
    headers.set("cache-control", "public, max-age=31536000, immutable");
  }

  return new Response(obj.body, { headers });
}

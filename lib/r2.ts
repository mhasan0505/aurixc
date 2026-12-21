import { getBucket } from "./db";
import { slugify } from "./utils";

const EXT_TO_MIME: Record<string, string> = {
  jpg: "image/jpeg",
  jpeg: "image/jpeg",
  png: "image/png",
  webp: "image/webp",
  gif: "image/gif",
  avif: "image/avif",
};

const ALLOWED_TYPES = new Set(Object.values(EXT_TO_MIME));
const MAX_SIZE_BYTES = 10 * 1024 * 1024; // 10MB

export async function uploadImageToR2(file: File, folder = "products"): Promise<string> {
  const ext = file.name.split(".").pop()?.toLowerCase().replace(/[^a-z0-9]/g, "") || "jpg";
  let contentType = file.type === "image/jpg" ? "image/jpeg" : file.type;
  if (!contentType && EXT_TO_MIME[ext]) {
    contentType = EXT_TO_MIME[ext];
  }

  if (!ALLOWED_TYPES.has(contentType)) {
    throw new Error("Unsupported image format. Please upload JPG, PNG, WebP, GIF, or AVIF.");
  }
  if (file.size > MAX_SIZE_BYTES) {
    throw new Error("Image file is too large (max 10 MB).");
  }

  const base = slugify(file.name.replace(/\.[^.]+$/, "")) || "upload";
  const key = `${folder}/${base}-${Date.now()}-${Math.random().toString(36).slice(2, 6)}.${ext}`;

  const bucket = getBucket();
  await bucket.put(key, await file.arrayBuffer(), {
    httpMetadata: {
      contentType,
      cacheControl: "public, max-age=31536000, immutable",
    },
  });

  return `/api/media/${key}`;
}

import { getBucket } from "./db";
import { slugify } from "./utils";

const ALLOWED_TYPES = new Set([
  "image/jpeg",
  "image/png",
  "image/webp",
  "image/gif",
  "image/avif",
]);

const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5MB

export async function uploadImageToR2(file: File, folder = "products"): Promise<string> {
  if (!ALLOWED_TYPES.has(file.type)) {
    throw new Error("Unsupported image format. Please upload JPG, PNG, WebP, GIF, or AVIF.");
  }
  if (file.size > MAX_SIZE_BYTES) {
    throw new Error("Image file is too large (max 5 MB).");
  }

  const ext = file.name.split(".").pop()?.toLowerCase().replace(/[^a-z0-9]/g, "") || "jpg";
  const base = slugify(file.name.replace(/\.[^.]+$/, "")) || "upload";
  const key = `${folder}/${base}-${Date.now()}.${ext}`;

  const bucket = getBucket();
  await bucket.put(key, await file.arrayBuffer(), {
    httpMetadata: {
      contentType: file.type,
      cacheControl: "public, max-age=31536000, immutable",
    },
  });

  return `/api/media/${key}`;
}

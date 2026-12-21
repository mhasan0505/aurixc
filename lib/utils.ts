export function formatPrice(amount: number, symbol = "৳"): string {
  return `${symbol}${Math.round(amount).toLocaleString("en-US")}`;
}

export function getEffectivePrice(price: number, salePrice: number | null): number {
  if (salePrice !== null && salePrice > 0 && salePrice < price) {
    return salePrice;
  }
  return price;
}

export function getDiscountPercentage(price: number, salePrice: number | null): number {
  if (salePrice !== null && salePrice > 0 && salePrice < price && price > 0) {
    return Math.round(((price - salePrice) / price) * 100);
  }
  return 0;
}

export function resolveImageUrl(path: string | null | undefined, fallback = "/images/aurixc/hero-main.jpg"): string {
  if (!path || !path.trim()) return fallback;
  const trimmed = path.trim();
  if (trimmed.startsWith("http://") || trimmed.startsWith("https://") || trimmed.startsWith("/")) {
    return trimmed;
  }
  if (trimmed.startsWith("r2:")) {
    return `/api/media/${encodeURIComponent(trimmed.slice(3))}`;
  }
  return `/${trimmed.split("/").map((seg) => encodeURIComponent(seg)).join("/")}`;
}

export function slugify(text: string): string {
  return text
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
}

export function randomCode(length = 5): string {
  const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
  const bytes = new Uint8Array(length);
  crypto.getRandomValues(bytes);
  return Array.from(bytes, (b) => chars[b % chars.length]).join("");
}

export function generateOrderNumber(): string {
  const now = new Date();
  const ymd = `${now.getFullYear()}${String(now.getMonth() + 1).padStart(2, "0")}${String(now.getDate()).padStart(2, "0")}`;
  return `ZTS-${ymd}-${randomCode(5)}`;
}

export function parseJsonArray(raw: string | null | undefined, fallback: string[] = []): string[] {
  if (!raw) return fallback;
  try {
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed.map(String) : fallback;
  } catch {
    return fallback;
  }
}

export function formatDate(iso: string | null | undefined): string {
  if (!iso) return "—";
  const d = new Date(iso.includes("T") ? iso : `${iso}Z`);
  if (Number.isNaN(d.getTime())) return iso;
  return d.toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

export const PAYMENT_LOGOS = [
  { name: "bKash", src: "/payment_logo/bkash.png" },
  { name: "Nagad", src: "/payment_logo/nagad.png" },
  { name: "Rocket", src: "/payment_logo/rocket.png" },
  { name: "Upay", src: "/payment_logo/upay.png" },
  { name: "CellFin", src: "/payment_logo/CellFin.png" },
  { name: "Tap", src: "/payment_logo/Tap.png" },
  { name: "Pathao Pay", src: "/payment_logo/Pathao_Pay.png" },
  { name: "Pocket", src: "/payment_logo/Pocket.png" },
  { name: "Visa", src: "/payment_logo/visa.png" },
  { name: "Mastercard", src: "/payment_logo/mastercard.png" },
  { name: "Amex", src: "/payment_logo/amex.png" },
  { name: "Nexus Pay", src: "/payment_logo/nexus_pay.png" },
  { name: "UnionPay", src: "/payment_logo/Union_Pay.png" },
  { name: "OK Wallet", src: "/payment_logo/Ok_Wallet.png" },
  { name: "Islamic Wallet", src: "/payment_logo/Islamic_Wallet.png" },
  { name: "MCash", src: "/payment_logo/M_Cash.png" },
  { name: "Meghna", src: "/payment_logo/Meghna.png" },
];

export const FEATURED_PAYMENT_LOGOS = PAYMENT_LOGOS.filter((l) =>
  ["bKash", "Nagad", "Visa", "Mastercard", "Amex"].includes(l.name)
);

import { env } from "cloudflare:workers";
import type { Category, Product, ProductImage, Review, StoreSettings } from "./types";
import { parseJsonArray } from "./utils";

export function getDB(): D1Database {
  return env.DB;
}

export function getBucket(): R2Bucket {
  return env.BUCKET;
}

export const DEFAULT_SETTINGS: StoreSettings = {
  store_name: "Aurixc",
  store_tagline: "Modern Fashion, Electronics, Crockeries & Cosmetics",
  store_email: "support@aurixc.com",
  store_phone: "+880 1700-000000",
  store_address: "House 24, Road 11, Banani, Dhaka 1213, Bangladesh",
  trade_license_no: "TRAD/DNCC/048291/2026",
  managing_director_name: "Aurixc Commerce Ltd.",
  delivery_time_inside_dhaka: "1 to 2 days",
  delivery_time_outside_dhaka: "2 to 4 days",
  refund_timeline: "7 days hassle-free return & exchange",
  currency_symbol: "৳",
  currency_code: "BDT",
  shipping_cost_standard: "60",
  shipping_cost_outside: "120",
  free_shipping_threshold: "3000",
  shurjopay_environment: "sandbox",
  shurjopay_server_url: "https://sandbox.shurjopayment.com/api",
  shurjopay_username: "sp_sandbox",
  shurjopay_password: "pyyk97hu&6u6",
  shurjopay_prefix: "AUX",
  shurjopay_store_id: "1",
};

export async function getSettings(): Promise<StoreSettings> {
  const db = getDB();
  try {
    const { results } = await db.prepare("SELECT key, value FROM settings").all<{ key: string; value: string | null }>();
    const merged: StoreSettings = { ...DEFAULT_SETTINGS };
    for (const row of results) {
      if (row.value !== null) {
        merged[row.key] = row.value;
      }
    }
    return merged;
  } catch {
    return { ...DEFAULT_SETTINGS };
  }
}

export async function getSetting(key: string, fallback = ""): Promise<string> {
  const db = getDB();
  try {
    const row = await db.prepare("SELECT value FROM settings WHERE key = ?").bind(key).first<{ value: string | null }>();
    if (row && row.value !== null && row.value !== "") return row.value;
  } catch {
    // fallback
  }
  return DEFAULT_SETTINGS[key] ?? fallback;
}

export async function setSetting(key: string, value: string, groupName = "general"): Promise<void> {
  const db = getDB();
  await db
    .prepare(
      `INSERT INTO settings (key, value, group_name, updated_at)
       VALUES (?, ?, ?, datetime('now'))
       ON CONFLICT(key) DO UPDATE SET value = excluded.value, group_name = excluded.group_name, updated_at = datetime('now')`
    )
    .bind(key, value, groupName)
    .run();
}

export function mapProductRow(row: Record<string, unknown>): Product {
  return {
    id: Number(row.id),
    category_id: row.category_id !== null && row.category_id !== undefined ? Number(row.category_id) : null,
    name: String(row.name ?? ""),
    slug: String(row.slug ?? ""),
    sku: String(row.sku ?? ""),
    short_description: (row.short_description as string | null) ?? null,
    description: (row.description as string | null) ?? null,
    gender: (row.gender as "men" | "women" | "unisex") ?? "unisex",
    material: (row.material as string | null) ?? null,
    care_instructions: (row.care_instructions as string | null) ?? null,
    price: Number(row.price ?? 0),
    sale_price: row.sale_price !== null && row.sale_price !== undefined ? Number(row.sale_price) : null,
    cost_price: row.cost_price !== null && row.cost_price !== undefined ? Number(row.cost_price) : null,
    stock: Number(row.stock ?? 0),
    sizes: parseJsonArray(row.sizes as string | null, ["Standard"]),
    colors: parseJsonArray(row.colors as string | null, ["Default"]),
    featured_image: (row.featured_image as string | null) ?? null,
    is_featured: Number(row.is_featured ?? 0),
    is_trending: Number(row.is_trending ?? 0),
    is_new_arrival: Number(row.is_new_arrival ?? 0),
    is_bestseller: Number(row.is_bestseller ?? 0),
    is_active: Number(row.is_active ?? 1),
    created_at: String(row.created_at ?? ""),
    updated_at: String(row.updated_at ?? ""),
    category_name: (row.category_name as string | null) ?? null,
    category_slug: (row.category_slug as string | null) ?? null,
    parent_category_name: (row.parent_category_name as string | null) ?? null,
    parent_category_slug: (row.parent_category_slug as string | null) ?? null,
  };
}

export async function getActiveCategoriesTree(): Promise<Category[]> {
  const db = getDB();
  const { results } = await db
    .prepare(
      `SELECT c.*,
              (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS products_count
       FROM categories c
       WHERE c.is_active = 1
       ORDER BY c.sort_order ASC, c.id ASC`
    )
    .all<Category>();

  const parents: Category[] = [];
  const childrenMap = new Map<number, Category[]>();

  for (const cat of results) {
    if (cat.parent_id === null) {
      parents.push({ ...cat, children: [] });
    } else {
      const list = childrenMap.get(cat.parent_id) ?? [];
      list.push(cat);
      childrenMap.set(cat.parent_id, list);
    }
  }

  for (const parent of parents) {
    const kids = childrenMap.get(parent.id) ?? [];
    parent.children = kids;
    parent.total_count =
      Number(parent.products_count ?? 0) +
      kids.reduce((sum, k) => sum + Number(k.products_count ?? 0), 0);
  }

  return parents;
}

export async function getProductWithRelations(slug: string): Promise<Product | null> {
  const db = getDB();
  const row = await db
    .prepare(
      `SELECT p.*,
              c.name AS category_name,
              c.slug AS category_slug,
              pc.name AS parent_category_name,
              pc.slug AS parent_category_slug
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
       LEFT JOIN categories pc ON pc.id = c.parent_id
       WHERE p.slug = ? AND p.is_active = 1`
    )
    .bind(slug)
    .first<Record<string, unknown>>();

  if (!row) return null;
  const product = mapProductRow(row);

  const [{ results: images }, { results: reviews }] = await Promise.all([
    db
      .prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC")
      .bind(product.id)
      .all<ProductImage>(),
    db
      .prepare("SELECT * FROM reviews WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC")
      .bind(product.id)
      .all<Review>(),
  ]);

  product.images = images;
  product.reviews = reviews;
  return product;
}

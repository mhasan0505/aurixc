import Link from "next/link";
import { ShieldCheck, Search, RotateCcw } from "lucide-react";
import { getActiveCategoriesTree, getDB, mapProductRow } from "@/lib/db";
import { PageHeader } from "@/components/PageHeader";
import { ProductCard } from "@/components/ProductCard";

export const dynamic = "force-dynamic";

export default async function ShopPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const categorySlug = typeof params.category === "string" ? params.category : "";
  const search = typeof params.search === "string" ? params.search.trim() : "";
  const sort = typeof params.sort === "string" ? params.sort : "newest";
  const page = Math.max(1, Number(typeof params.page === "string" ? params.page : 1) || 1);
  const perPage = 12;

  const db = getDB();
  const parentCategories = await getActiveCategoriesTree();

  const whereClauses: string[] = ["p.is_active = 1"];
  const bindings: unknown[] = [];

  let selectedCategoryName = "All Collections";
  if (categorySlug) {
    const targetCat = await db
      .prepare("SELECT id, name FROM categories WHERE slug = ?")
      .bind(categorySlug)
      .first<{ id: number; name: string }>();
    if (targetCat) {
      selectedCategoryName = targetCat.name;
      const { results: childCats } = await db
        .prepare("SELECT id FROM categories WHERE parent_id = ?")
        .bind(targetCat.id)
        .all<{ id: number }>();
      const ids = [targetCat.id, ...childCats.map((c) => c.id)];
      whereClauses.push(`p.category_id IN (${ids.map(() => "?").join(",")})`);
      bindings.push(...ids);
    }
  }

  if (search) {
    whereClauses.push("(p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ? OR p.material LIKE ?)");
    const like = `%${search}%`;
    bindings.push(like, like, like, like);
  }

  const orderBy =
    sort === "price_asc"
      ? "COALESCE(p.sale_price, p.price) ASC"
      : sort === "price_desc"
        ? "COALESCE(p.sale_price, p.price) DESC"
        : sort === "popular"
          ? "p.is_bestseller DESC, p.created_at DESC"
          : "p.created_at DESC, p.id DESC";

  const whereSql = whereClauses.join(" AND ");

  const countRow = await db
    .prepare(`SELECT COUNT(*) AS cnt FROM products p WHERE ${whereSql}`)
    .bind(...bindings)
    .first<{ cnt: number }>();
  const totalCount = Number(countRow?.cnt ?? 0);
  const totalPages = Math.max(1, Math.ceil(totalCount / perPage));
  const offset = (page - 1) * perPage;

  const { results: rows } = await db
    .prepare(
      `SELECT p.*, c.name AS category_name, c.slug AS category_slug
       FROM products p
       LEFT JOIN categories c ON c.id = p.category_id
       WHERE ${whereSql}
       ORDER BY ${orderBy}
       LIMIT ? OFFSET ?`
    )
    .bind(...bindings, perPage, offset)
    .all<Record<string, unknown>>();

  const products = rows.map(mapProductRow);

  const buildUrl = (overrides: Record<string, string | number | null>) => {
    const q = new URLSearchParams();
    const merged: Record<string, string | number | null> = {
      category: categorySlug || null,
      search: search || null,
      sort: sort !== "newest" ? sort : null,
      page: page > 1 ? page : null,
      ...overrides,
    };
    for (const [k, v] of Object.entries(merged)) {
      if (v !== null && v !== "") q.set(k, String(v));
    }
    const qs = q.toString();
    return qs ? `/shop?${qs}` : "/shop";
  };

  return (
    <div>
      <PageHeader
        tag="AURIXC CATALOG"
        title={selectedCategoryName}
        subtitle="Explore our curated selection of modern fashion, precision electronics, artisanal crockeries, and botanical cosmetics."
      />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 flex flex-col lg:flex-row gap-6 lg:gap-8">
        {/* Sidebar */}
        <aside className="lg:w-1/4 space-y-4 sm:space-y-6 shrink-0">
          {/* Search */}
          <form action="/shop" method="GET" className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 light-card-shadow">
            <label className="text-xs font-bold uppercase tracking-wider text-slate-900 block">
              Search Catalog
            </label>
            {categorySlug && <input type="hidden" name="category" value={categorySlug} />}
            <div className="flex sm:flex-col gap-2">
              <div className="relative flex-1">
                <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input
                  type="text"
                  name="search"
                  defaultValue={search}
                  placeholder="Product, SKU, material..."
                  className="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:bg-white focus:border-[#F1C207]"
                />
              </div>
              <button
                type="submit"
                className="px-4 sm:w-full py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors shrink-0"
              >
                Search
              </button>
            </div>
          </form>

          {/* Mobile Collapsible Categories */}
          <details className="lg:hidden bg-white rounded-2xl border border-slate-200 p-4 light-card-shadow">
            <summary className="flex items-center justify-between cursor-pointer list-none text-xs font-bold uppercase tracking-wider text-slate-900">
              <span>Filter by Department ({selectedCategoryName})</span>
              <span className="text-[11px] font-semibold text-[#b89104]">Toggle</span>
            </summary>
            <div className="mt-3 pt-3 border-t border-slate-100 space-y-1">
              {(categorySlug || search) && (
                <Link
                  href="/shop"
                  className="mb-2 inline-flex items-center gap-1 text-[11px] font-semibold text-rose-600 hover:underline"
                >
                  <RotateCcw className="w-3 h-3" /> Reset Filters
                </Link>
              )}
              <Link
                href="/shop"
                className={`flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-colors ${
                  !categorySlug ? "bg-slate-950 text-white" : "text-slate-700 hover:bg-slate-100"
                }`}
              >
                <span>All Collections</span>
              </Link>
              {parentCategories.map((parent) => (
                <div key={parent.id} className="pt-1">
                  <Link
                    href={buildUrl({ category: parent.slug, page: null })}
                    className={`flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-colors ${
                      categorySlug === parent.slug
                        ? "bg-slate-950 text-white"
                        : "text-slate-800 hover:bg-slate-100"
                    }`}
                  >
                    <span>{parent.name}</span>
                    <span className="text-[10px] opacity-70">{parent.total_count ?? 0}</span>
                  </Link>
                  {parent.children && parent.children.length > 0 && (
                    <div className="pl-3 mt-1 space-y-0.5 border-l border-slate-200 ml-3">
                      {parent.children.map((child) => (
                        <Link
                          key={child.id}
                          href={buildUrl({ category: child.slug, page: null })}
                          className={`flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs transition-colors ${
                            categorySlug === child.slug
                              ? "bg-[#F1C207] text-slate-950 font-bold"
                              : "text-slate-600 hover:text-slate-950 hover:bg-slate-50"
                          }`}
                        >
                          <span>{child.name}</span>
                          <span className="text-[10px] opacity-70">{child.products_count ?? 0}</span>
                        </Link>
                      ))}
                    </div>
                  )}
                </div>
              ))}
            </div>
          </details>

          {/* Desktop Categories Tree */}
          <div className="hidden lg:block bg-white rounded-2xl border border-slate-200 p-4 space-y-3 light-card-shadow">
            <div className="flex items-center justify-between">
              <h3 className="text-xs font-bold uppercase tracking-wider text-slate-900">
                Departments
              </h3>
              {(categorySlug || search) && (
                <Link
                  href="/shop"
                  className="text-[11px] font-semibold text-rose-600 hover:underline inline-flex items-center gap-1"
                >
                  <RotateCcw className="w-3 h-3" /> Reset
                </Link>
              )}
            </div>

            <div className="space-y-1">
              <Link
                href="/shop"
                className={`flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-colors ${
                  !categorySlug ? "bg-slate-950 text-white" : "text-slate-700 hover:bg-slate-100"
                }`}
              >
                <span>All Collections</span>
              </Link>

              {parentCategories.map((parent) => (
                <div key={parent.id} className="pt-1">
                  <Link
                    href={buildUrl({ category: parent.slug, page: null })}
                    className={`flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-colors ${
                      categorySlug === parent.slug
                        ? "bg-slate-950 text-white"
                        : "text-slate-800 hover:bg-slate-100"
                    }`}
                  >
                    <span>{parent.name}</span>
                    <span className="text-[10px] opacity-70">{parent.total_count ?? 0}</span>
                  </Link>

                  {parent.children && parent.children.length > 0 && (
                    <div className="pl-3 mt-1 space-y-0.5 border-l border-slate-200 ml-3">
                      {parent.children.map((child) => (
                        <Link
                          key={child.id}
                          href={buildUrl({ category: child.slug, page: null })}
                          className={`flex items-center justify-between px-2.5 py-1.5 rounded-lg text-xs transition-colors ${
                            categorySlug === child.slug
                              ? "bg-[#F1C207] text-slate-950 font-bold"
                              : "text-slate-600 hover:text-slate-950 hover:bg-slate-50"
                          }`}
                        >
                          <span>{child.name}</span>
                          <span className="text-[10px] opacity-70">{child.products_count ?? 0}</span>
                        </Link>
                      ))}
                    </div>
                  )}
                </div>
              ))}
            </div>
          </div>

          {/* Official Guarantee */}
          <div className="hidden lg:block bg-slate-950 text-white rounded-2xl p-5 space-y-2">
            <ShieldCheck className="w-6 h-6 text-[#F1C207]" />
            <h4 className="font-heading font-bold text-sm">Aurixc Quality Guarantee</h4>
            <p className="text-xs text-slate-300 leading-relaxed">
              Every item is verified for authenticity and backed by our 7-day easy return promise.
            </p>
          </div>
        </aside>

        {/* Main Grid */}
        <div className="lg:w-3/4 space-y-6">
          <div className="bg-white rounded-2xl border border-slate-200 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <p className="text-xs text-slate-600">
              Showing <strong className="text-slate-950">{products.length}</strong> of{" "}
              <strong className="text-slate-950">{totalCount}</strong> products
            </p>
            <div className="flex flex-wrap items-center gap-1.5 sm:gap-2 text-xs">
              <span className="text-slate-500 font-medium">Sort:</span>
              {[
                { key: "newest", label: "Newest" },
                { key: "popular", label: "Popular" },
                { key: "price_asc", label: "Price: Low" },
                { key: "price_desc", label: "Price: High" },
              ].map((opt) => (
                <Link
                  key={opt.key}
                  href={buildUrl({ sort: opt.key, page: null })}
                  className={`px-2.5 py-1 rounded-lg font-semibold transition-colors whitespace-nowrap ${
                    sort === opt.key
                      ? "bg-slate-950 text-white"
                      : "bg-slate-100 text-slate-600 hover:bg-slate-200"
                  }`}
                >
                  {opt.label}
                </Link>
              ))}
            </div>
          </div>

          {products.length === 0 ? (
            <div className="bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center space-y-3">
              <p className="font-heading font-bold text-lg text-slate-900">No products found</p>
              <p className="text-xs text-slate-500">
                Try adjusting your search or clearing the active department filter.
              </p>
              <Link
                href="/shop"
                className="inline-block px-5 py-2.5 rounded-xl bg-[#F1C207] text-slate-950 text-xs font-bold"
              >
                View All Products
              </Link>
            </div>
          ) : (
            <div className="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
              {products.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          )}

          {/* Pagination */}
          {totalPages > 1 && (
            <div className="flex flex-wrap items-center justify-center gap-2 pt-4">
              {Array.from({ length: totalPages }, (_, i) => i + 1).map((p) => (
                <Link
                  key={p}
                  href={buildUrl({ page: p })}
                  className={`w-9 h-9 rounded-xl text-xs font-bold inline-flex items-center justify-center transition-colors ${
                    p === page
                      ? "bg-slate-950 text-[#F1C207]"
                      : "bg-white border border-slate-200 text-slate-700 hover:bg-slate-50"
                  }`}
                >
                  {p}
                </Link>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}

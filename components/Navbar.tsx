"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import { createPortal } from "react-dom";
import {
  ChevronDown,
  Menu,
  Search,
  ShoppingBag,
  User as UserIcon,
  X,
  Shield,
} from "lucide-react";
import type { Category, User } from "@/lib/types";
import { BrandLogo } from "./BrandLogo";

export function Navbar({
  categories,
  cartCount,
  user,
}: {
  categories: Category[];
  cartCount: number;
  user: User | null;
}) {
  const router = useRouter();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [openAccordion, setOpenAccordion] = useState<number | null>(null);
  const [searchQuery, setSearchQuery] = useState("");

  useEffect(() => {
    if (!mobileOpen) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") setMobileOpen(false);
    };
    window.addEventListener("keydown", onKeyDown);
    return () => {
      document.body.style.overflow = prevOverflow;
      window.removeEventListener("keydown", onKeyDown);
    };
  }, [mobileOpen]);

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const q = searchQuery.trim();
    setSearchOpen(false);
    setMobileOpen(false);
    router.push(q ? `/shop?search=${encodeURIComponent(q)}` : "/shop");
  };

  return (
    <>
      <header className="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
      <div className="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-2 sm:gap-4 lg:gap-6">
        {/* Left: Hamburger + Brand */}
        <div className="flex items-center gap-2 sm:gap-3 shrink-0">
          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            className="lg:hidden p-2 -ml-1 sm:-ml-2 rounded-xl text-slate-700 hover:bg-slate-100"
            aria-label="Open menu"
          >
            <Menu className="w-5 h-5" />
          </button>
          <BrandLogo />
        </div>

        {/* Center: Clean Minimal Navigation */}
        <nav className="hidden lg:flex items-center gap-1 min-w-0">
          <Link
            href="/shop"
            className="px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:text-slate-950 hover:bg-slate-100/70 whitespace-nowrap transition-colors"
          >
            Shop
          </Link>

          {categories.slice(0, 4).map((cat) => (
            <div key={cat.id} className="relative group">
              <Link
                href={`/shop?category=${cat.slug}`}
                className="px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:text-slate-950 hover:bg-slate-100/70 inline-flex items-center gap-1 whitespace-nowrap transition-colors"
              >
                {cat.name}
                {cat.children && cat.children.length > 0 && (
                  <ChevronDown className="w-3 h-3 opacity-45" />
                )}
              </Link>
              {cat.children && cat.children.length > 0 && (
                <div className="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-52 z-40">
                  <div className="bg-white rounded-2xl border border-slate-200 shadow-xl p-1.5">
                    <Link
                      href={`/shop?category=${cat.slug}`}
                      className="block px-3 py-2 rounded-xl text-xs font-semibold text-slate-950 hover:bg-amber-50"
                    >
                      All {cat.name}
                    </Link>
                    {cat.children.map((child) => (
                      <Link
                        key={child.id}
                        href={`/shop?category=${child.slug}`}
                        className="block px-3 py-2 rounded-xl text-xs text-slate-600 hover:text-slate-950 hover:bg-slate-50"
                      >
                        {child.name}
                      </Link>
                    ))}
                  </div>
                </div>
              )}
            </div>
          ))}

          <Link
            href="/lookbooks"
            className="px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:text-slate-950 hover:bg-slate-100/70 whitespace-nowrap transition-colors"
          >
            Lookbooks
          </Link>
        </nav>

        {/* Right: Minimal Utility Actions */}
        <div className="flex items-center gap-1 sm:gap-2 shrink-0">
          <button
            type="button"
            onClick={() => setSearchOpen((v) => !v)}
            className="p-2 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-colors"
            aria-label="Search products"
          >
            {searchOpen ? <X className="w-4 h-4" /> : <Search className="w-4 h-4" />}
          </button>

          {user?.role === "admin" && (
            <Link
              href="/admin"
              className="hidden sm:inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold hover:bg-[#F1C207] transition-colors whitespace-nowrap"
            >
              <Shield className="w-3.5 h-3.5" /> CMS
            </Link>
          )}

          <Link
            href={user ? "/account" : "/login"}
            className="inline-flex items-center gap-1.5 px-2 sm:px-3 py-2 rounded-xl text-slate-600 hover:text-slate-950 hover:bg-slate-100 text-xs font-medium whitespace-nowrap transition-colors"
            aria-label={user ? "My account" : "Sign in"}
          >
            <UserIcon className="w-4 h-4" />
            <span className="hidden sm:inline">{user ? user.name.split(" ")[0] : "Sign In"}</span>
          </Link>

          <Link
            href="/cart"
            className="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors whitespace-nowrap"
            aria-label="Shopping bag"
          >
            <ShoppingBag className="w-4 h-4 text-[#F1C207]" />
            <span className="hidden sm:inline">Bag</span>
            <span className="min-w-5 h-5 px-1.5 rounded-full bg-[#F1C207] text-slate-950 text-[11px] font-black inline-flex items-center justify-center">
              {cartCount}
            </span>
          </Link>
        </div>
      </div>

      {/* Expandable Search Bar (all viewports) */}
      {searchOpen && (
        <div className="border-t border-slate-100 bg-white">
          <div className="max-w-3xl mx-auto px-4 sm:px-6 py-3">
            <form onSubmit={handleSearch} className="relative flex items-center gap-2">
              <Search className="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search fashion, electronics, crockeries, cosmetics..."
                className="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-[#F1C207]"
                autoFocus
              />
              <button
                type="submit"
                className="px-4 py-2.5 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 shrink-0"
              >
                Search
              </button>
            </form>
          </div>
        </div>
      )}
      </header>

      {/* Mobile Off-Canvas Drawer */}
      {mobileOpen &&
        typeof document !== "undefined" &&
        createPortal(
          <div className="fixed inset-0 z-[100] lg:hidden">
            <div
              className="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"
              onClick={() => setMobileOpen(false)}
            />
            <div className="fixed inset-y-0 left-0 h-[100dvh] w-80 max-w-[85vw] bg-white shadow-2xl flex flex-col z-10">
            <div className="p-4 border-b border-slate-200 flex items-center justify-between">
              <BrandLogo />
              <button
                type="button"
                onClick={() => setMobileOpen(false)}
                className="p-2 rounded-xl text-slate-500 hover:bg-slate-100"
                aria-label="Close menu"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="flex-1 overflow-y-auto p-4 space-y-2">
              <Link
                href="/shop"
                onClick={() => setMobileOpen(false)}
                className="block px-3.5 py-2.5 rounded-xl bg-slate-950 text-white text-sm font-bold"
              >
                Shop All Collections
              </Link>

              {categories.map((cat) => (
                <div key={cat.id} className="border border-slate-200/80 rounded-xl overflow-hidden">
                  <div className="flex items-center justify-between px-3.5 py-2.5">
                    <Link
                      href={`/shop?category=${cat.slug}`}
                      onClick={() => setMobileOpen(false)}
                      className="text-sm font-bold text-slate-900"
                    >
                      {cat.name}
                    </Link>
                    {cat.children && cat.children.length > 0 && (
                      <button
                        type="button"
                        onClick={() => setOpenAccordion(openAccordion === cat.id ? null : cat.id)}
                        className="p-1 text-slate-500"
                      >
                        <ChevronDown
                          className={`w-4 h-4 transition-transform ${
                            openAccordion === cat.id ? "rotate-180" : ""
                          }`}
                        />
                      </button>
                    )}
                  </div>
                  {openAccordion === cat.id && cat.children && (
                    <div className="bg-slate-50 px-3.5 py-2 space-y-1.5 border-t border-slate-100">
                      {cat.children.map((child) => (
                        <Link
                          key={child.id}
                          href={`/shop?category=${child.slug}`}
                          onClick={() => setMobileOpen(false)}
                          className="block text-xs font-medium text-slate-600 hover:text-slate-950 py-1"
                        >
                          {child.name}
                        </Link>
                      ))}
                    </div>
                  )}
                </div>
              ))}

              <div className="pt-3 border-t border-slate-200 space-y-1">
                {user?.role === "admin" && (
                  <Link
                    href="/admin"
                    onClick={() => setMobileOpen(false)}
                    className="flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-bold bg-amber-100 text-amber-900 hover:bg-[#F1C207]"
                  >
                    <Shield className="w-4 h-4" /> Admin CMS
                  </Link>
                )}
                <Link
                  href={user ? "/account" : "/login"}
                  onClick={() => setMobileOpen(false)}
                  className="flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100"
                >
                  <UserIcon className="w-4 h-4" />
                  {user ? `My Account (${user.name.split(" ")[0]})` : "Sign In / Register"}
                </Link>
                {[
                  { label: "Lookbooks", href: "/lookbooks" },
                  { label: "Track Order", href: "/order/track" },
                  { label: "About Us", href: "/about" },
                  { label: "Contact", href: "/contact" },
                ].map((item) => (
                  <Link
                    key={item.href}
                    href={item.href}
                    onClick={() => setMobileOpen(false)}
                    className="block px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100"
                  >
                    {item.label}
                  </Link>
                ))}
              </div>
            </div>
          </div>
        </div>,
          document.body
        )}
    </>
  );
}

"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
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
  const [mobileSearchOpen, setMobileSearchOpen] = useState(false);
  const [openAccordion, setOpenAccordion] = useState<number | null>(null);
  const [searchQuery, setSearchQuery] = useState("");

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const q = searchQuery.trim();
    setMobileSearchOpen(false);
    setMobileOpen(false);
    router.push(q ? `/shop?search=${encodeURIComponent(q)}` : "/shop");
  };

  return (
    <header className="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
        {/* Left: Hamburger + Brand */}
        <div className="flex items-center gap-3">
          <button
            type="button"
            onClick={() => setMobileOpen(true)}
            className="xl:hidden p-2 -ml-2 rounded-xl text-slate-700 hover:bg-slate-100"
            aria-label="Open menu"
          >
            <Menu className="w-5 h-5" />
          </button>
          <BrandLogo />
        </div>

        {/* Center: Desktop Navigation */}
        <nav className="hidden xl:flex items-center gap-1">
          {/* Categories Mega Menu */}
          <div className="relative group">
            <Link
              href="/shop"
              className="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-slate-950 hover:bg-slate-100/80 inline-flex items-center gap-1 transition-colors"
            >
              Categories <ChevronDown className="w-3.5 h-3.5 opacity-60" />
            </Link>
            <div className="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-[520px] z-40">
              <div className="bg-white rounded-2xl border border-slate-200 shadow-xl p-5 grid grid-cols-2 gap-4">
                {categories.map((cat) => (
                  <div key={cat.id} className="space-y-1.5">
                    <Link
                      href={`/shop?category=${cat.slug}`}
                      className="font-heading font-bold text-slate-950 hover:text-[#b89104] text-sm block"
                    >
                      {cat.name}
                    </Link>
                    <div className="space-y-1">
                      {cat.children?.map((child) => (
                        <Link
                          key={child.id}
                          href={`/shop?category=${child.slug}`}
                          className="block text-xs text-slate-500 hover:text-slate-950 py-0.5"
                        >
                          {child.name}
                        </Link>
                      ))}
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>

          {categories.slice(0, 4).map((cat) => (
            <div key={cat.id} className="relative group">
              <Link
                href={`/shop?category=${cat.slug}`}
                className="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-slate-950 hover:bg-slate-100/80 inline-flex items-center gap-1 transition-colors"
              >
                {cat.name}
                {cat.children && cat.children.length > 0 && (
                  <ChevronDown className="w-3.5 h-3.5 opacity-50" />
                )}
              </Link>
              {cat.children && cat.children.length > 0 && (
                <div className="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full pt-2 w-56 z-40">
                  <div className="bg-white rounded-2xl border border-slate-200 shadow-xl p-2">
                    <Link
                      href={`/shop?category=${cat.slug}`}
                      className="block px-3 py-2 rounded-xl text-xs font-bold text-slate-950 hover:bg-amber-50"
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
            className="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-slate-950 hover:bg-slate-100/80 transition-colors"
          >
            Lookbooks
          </Link>
        </nav>

        {/* Right: Search, Account, Bag */}
        <div className="flex items-center gap-2 sm:gap-3">
          <form onSubmit={handleSearch} className="hidden md:flex items-center relative">
            <Search className="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search products..."
              className="w-48 lg:w-56 pl-9 pr-4 py-2 rounded-full bg-slate-100/90 border border-slate-200/80 text-xs focus:outline-none focus:bg-white focus:border-[#F1C207] transition-all"
            />
          </form>

          <button
            type="button"
            onClick={() => setMobileSearchOpen((v) => !v)}
            className="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100"
            aria-label="Search"
          >
            <Search className="w-5 h-5" />
          </button>

          {user?.role === "admin" && (
            <Link
              href="/admin"
              className="hidden sm:inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold hover:bg-[#F1C207] transition-colors"
            >
              <Shield className="w-3.5 h-3.5" /> CMS
            </Link>
          )}

          <Link
            href={user ? "/account" : "/login"}
            className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors"
          >
            <UserIcon className="w-4 h-4" />
            <span className="hidden sm:inline">{user ? user.name.split(" ")[0] : "Sign In"}</span>
          </Link>

          <Link
            href="/cart"
            className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800 transition-colors"
          >
            <ShoppingBag className="w-4 h-4 text-[#F1C207]" />
            <span className="hidden sm:inline">Bag</span>
            <span className="min-w-5 h-5 px-1.5 rounded-full bg-[#F1C207] text-slate-950 text-[11px] font-black inline-flex items-center justify-center">
              {cartCount}
            </span>
          </Link>
        </div>
      </div>

      {/* Mobile Search Bar */}
      {mobileSearchOpen && (
        <div className="md:hidden px-4 pb-3 border-t border-slate-100 bg-white">
          <form onSubmit={handleSearch} className="relative mt-2.5">
            <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search fashion, electronics, crockeries, cosmetics..."
              className="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm focus:outline-none focus:bg-white focus:border-[#F1C207]"
              autoFocus
            />
          </form>
        </div>
      )}

      {/* Mobile Off-Canvas Drawer */}
      {mobileOpen && (
        <div className="fixed inset-0 z-50 xl:hidden">
          <div
            className="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"
            onClick={() => setMobileOpen(false)}
          />
          <div className="fixed inset-y-0 left-0 w-80 max-w-[85vw] bg-white shadow-2xl flex flex-col z-10">
            <div className="p-4 border-b border-slate-200 flex items-center justify-between">
              <BrandLogo />
              <button
                type="button"
                onClick={() => setMobileOpen(false)}
                className="p-2 rounded-xl text-slate-500 hover:bg-slate-100"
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
        </div>
      )}
    </header>
  );
}

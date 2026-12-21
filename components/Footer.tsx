import Link from "next/link";
import { ShieldCheck, Truck, RefreshCw, Lock } from "lucide-react";
import type { Category, StoreSettings } from "@/lib/types";
import { FEATURED_PAYMENT_LOGOS } from "@/lib/utils";
import { BrandLogo } from "./BrandLogo";

export function Footer({
  settings,
  categories,
}: {
  settings: StoreSettings;
  categories: Category[];
}) {
  return (
    <footer className="bg-white border-t border-slate-200 pt-10 sm:pt-12 pb-8 text-xs text-slate-600 mt-12 sm:mt-16">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">
        {/* Trust Strip */}
        <div className="bg-stone-50 rounded-2xl border border-slate-200/80 p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
          {[
            { icon: Truck, title: "Fast Nationwide Delivery", sub: `${settings.delivery_time_inside_dhaka} inside Dhaka` },
            { icon: RefreshCw, title: "7-Day Easy Returns", sub: settings.refund_timeline },
            { icon: ShieldCheck, title: "100% Curated Authenticity", sub: "Quality checked before dispatch" },
            { icon: Lock, title: "Secure Checkout", sub: "Reliable Cash on Delivery nationwide" },
          ].map((item) => (
            <div key={item.title} className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center shrink-0">
                <item.icon className="w-5 h-5" />
              </div>
              <div>
                <p className="font-heading font-bold text-slate-950 text-xs">{item.title}</p>
                <p className="text-[11px] text-slate-500">{item.sub}</p>
              </div>
            </div>
          ))}
        </div>

        {/* 4-Column Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
          <div className="space-y-3">
            <BrandLogo />
            <p className="text-slate-500 leading-relaxed">{settings.store_tagline}</p>
            <p className="font-mono text-slate-700 font-semibold">{settings.store_phone}</p>
            <p className="text-slate-500">{settings.store_email}</p>
          </div>

          <div className="space-y-2.5">
            <h4 className="font-heading font-bold text-slate-950 uppercase tracking-wider text-[11px]">
              Departments
            </h4>
            <ul className="space-y-2">
              {categories.slice(0, 4).map((cat) => (
                <li key={cat.id}>
                  <Link href={`/shop?category=${cat.slug}`} className="hover:text-slate-950 transition-colors">
                    {cat.name}
                  </Link>
                </li>
              ))}
              <li>
                <Link href="/lookbooks" className="hover:text-slate-950 transition-colors">
                  Editorial Lookbooks
                </Link>
              </li>
            </ul>
          </div>

          <div className="space-y-2.5">
            <h4 className="font-heading font-bold text-slate-950 uppercase tracking-wider text-[11px]">
              Customer Care & Legal
            </h4>
            <ul className="space-y-2">
              <li><Link href="/order/track" className="hover:text-slate-950">Track Your Order</Link></li>
              <li><Link href="/about" className="hover:text-slate-950">About Aurixc</Link></li>
              <li><Link href="/contact" className="hover:text-slate-950">Contact Concierge</Link></li>
              <li><Link href="/return-and-refund-policy" className="hover:text-slate-950">Return & Refund Policy</Link></li>
              <li><Link href="/privacy-policy" className="hover:text-slate-950">Privacy Policy</Link></li>
              <li><Link href="/terms-and-conditions" className="hover:text-slate-950">Terms & Conditions</Link></li>
            </ul>
          </div>

          <div className="space-y-2.5">
            <h4 className="font-heading font-bold text-slate-950 uppercase tracking-wider text-[11px]">
              Business Information
            </h4>
            <p className="font-semibold text-slate-800">{settings.managing_director_name}</p>
            <p className="text-slate-500 leading-relaxed">{settings.store_address}</p>
            <p className="text-[11px] font-mono text-slate-500">
              Trade License: {settings.trade_license_no}
            </p>
          </div>
        </div>

        {/* Payment Methods Bar */}
        <div className="bg-slate-50/80 rounded-2xl border border-slate-200/80 px-4 sm:px-5 py-4 flex flex-col sm:flex-row sm:flex-wrap items-start sm:items-center justify-between gap-3 sm:gap-4">
          <div className="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <span className="px-2.5 py-1 rounded-lg bg-slate-950 text-[#F1C207] font-bold text-[10px] uppercase tracking-wider shrink-0">
              Cash on Delivery
            </span>
            <span className="text-[11px] text-slate-500 font-medium">
              256-bit SSL Encrypted Checkout
            </span>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            {FEATURED_PAYMENT_LOGOS.map((logo) => (
              <img
                key={logo.name}
                src={logo.src}
                alt={logo.name}
                className="h-6 w-auto object-contain bg-white px-2 py-0.5 rounded-md border border-slate-200/80"
              />
            ))}
          </div>
        </div>

        {/* Bottom Line */}
        <div className="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-500 text-center sm:text-left">
          <p>© {new Date().getFullYear()} {settings.store_name}. All rights reserved.</p>
          <div className="flex items-center gap-4">
            <Link href="/privacy-policy" className="hover:text-slate-900">Privacy</Link>
            <Link href="/terms-and-conditions" className="hover:text-slate-900">Terms</Link>
            <Link href="/admin" className="hover:text-slate-900 font-semibold">Admin CMS</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}

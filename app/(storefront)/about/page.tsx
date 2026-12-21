import Link from "next/link";
import { ArrowRight, Building2, FileCheck2, MapPin, Phone } from "lucide-react";
import { getSettings } from "@/lib/db";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function AboutPage() {
  const settings = await getSettings();
  return (
    <div>
      <PageHeader
        tag="ABOUT AURIXC"
        title="Curated Modern Commerce for Everyday Living"
        subtitle={settings.store_tagline}
      />
      <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          {[
            { icon: Building2, label: "Company", value: settings.managing_director_name },
            { icon: FileCheck2, label: "Trade License", value: settings.trade_license_no },
            { icon: Phone, label: "Helpline", value: settings.store_phone },
            { icon: MapPin, label: "Headquarters", value: settings.store_address },
          ].map((item) => (
            <div key={item.label} className="bg-white rounded-2xl border border-slate-200 p-5 space-y-2 light-card-shadow">
              <item.icon className="w-5 h-5 text-[#b89104]" />
              <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{item.label}</p>
              <p className="text-xs font-bold text-slate-900 leading-relaxed">{item.value}</p>
            </div>
          ))}
        </div>

        <div className="bg-white rounded-3xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2 light-card-shadow">
          <img
            src="/images/aurixc/hero-main.jpg"
            alt="Aurixc Studio"
            className="w-full h-full object-cover min-h-64"
          />
          <div className="p-8 space-y-4 flex flex-col justify-center">
            <h2 className="font-heading font-black text-2xl text-slate-950">Our Philosophy</h2>
            <p className="text-sm text-slate-600 leading-relaxed">
              Aurixc brings together four essential lifestyle pillars—Fashion, Electronics, Crockeries,
              and Cosmetics—under one trusted roof. Every product is handpicked for build quality,
              timeless aesthetics, and everyday dependability.
            </p>
            <p className="text-sm text-slate-600 leading-relaxed">
              With nationwide doorstep delivery, transparent shurjoPay SSL payments, and a 7-day
              hassle-free return guarantee, we make online shopping effortless across Bangladesh.
            </p>
            <div>
              <Link
                href="/shop"
                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204]"
              >
                Explore the Catalog <ArrowRight className="w-4 h-4" />
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

import Link from "next/link";
import type { StoreSettings } from "@/lib/types";

export function TopBar({ settings }: { settings: StoreSettings }) {
  const freeThreshold = Number(settings.free_shipping_threshold || 3000).toLocaleString("en-US");
  return (
    <div className="bg-slate-950 text-slate-300 text-[11px] py-2 border-b border-slate-800/80">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <span className="inline-block w-2 h-2 rounded-full bg-[#F1C207] animate-pulse" />
          <span className="font-medium">
            Free nationwide delivery on orders over ৳{freeThreshold} · Use{" "}
            <strong className="text-[#F1C207] font-mono">AURIXC10</strong> for 10% off
          </span>
        </div>
        <div className="flex items-center gap-4">
          <Link href="/order/track" className="hover:text-[#F1C207] transition-colors font-medium">
            Track Order
          </Link>
          <span className="text-slate-700">|</span>
          <a
            href={`tel:${settings.store_phone}`}
            className="font-mono hover:text-[#F1C207] transition-colors"
          >
            {settings.store_phone}
          </a>
        </div>
      </div>
    </div>
  );
}

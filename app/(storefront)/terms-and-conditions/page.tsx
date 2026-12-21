import { getSettings } from "@/lib/db";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function TermsPage() {
  const settings = await getSettings();
  return (
    <div>
      <PageHeader tag="LEGAL" title="Terms & Conditions" subtitle={`Operating terms for ${settings.store_name}.`} />
      <div className="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 space-y-5 text-sm text-slate-600 leading-relaxed light-card-shadow">
          <p>
            By placing an order with {settings.store_name} (Trade License: <span className="font-mono">{settings.trade_license_no}</span>),
            you agree to provide accurate delivery details and comply with our payment and return policies.
          </p>
          <h2 className="font-heading font-bold text-base text-slate-950">Pricing & Delivery</h2>
          <p>
            All prices are listed in Bangladeshi Taka (৳). Standard delivery takes {settings.delivery_time_inside_dhaka} inside
            Dhaka and {settings.delivery_time_outside_dhaka} outside Dhaka.
          </p>
        </div>
      </div>
    </div>
  );
}

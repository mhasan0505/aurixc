import { getSettings } from "@/lib/db";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function RefundPolicyPage() {
  const settings = await getSettings();
  return (
    <div>
      <PageHeader tag="CUSTOMER CARE" title="Return & Refund Policy" subtitle={settings.refund_timeline} />
      <div className="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 space-y-5 text-sm text-slate-600 leading-relaxed light-card-shadow">
          <p>
            We stand behind every item we curate. Unused items in original packaging with tags intact may be
            returned or exchanged within 7 days of delivery.
          </p>
          <h2 className="font-heading font-bold text-base text-slate-950">Refund Processing</h2>
          <p>
            Approved refunds for shurjoPay orders are issued back to the original payment method within 7–10
            working days. Contact <span className="font-semibold text-slate-900">{settings.store_email}</span> with your order number to initiate a return.
          </p>
        </div>
      </div>
    </div>
  );
}

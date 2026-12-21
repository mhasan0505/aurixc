import { getSettings } from "@/lib/db";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function PrivacyPolicyPage() {
  const settings = await getSettings();
  return (
    <div>
      <PageHeader tag="LEGAL" title="Privacy Policy" subtitle={`How ${settings.store_name} protects your personal information.`} />
      <div className="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 space-y-5 text-sm text-slate-600 leading-relaxed light-card-shadow">
          <p>
            {settings.store_name} ({settings.managing_director_name}) respects your privacy and is committed to
            protecting your personal data. We collect only the information required to process orders, arrange
            delivery, and provide customer support.
          </p>
          <h2 className="font-heading font-bold text-base text-slate-950">Order &amp; Data Security</h2>
          <p>
            All checkout and account connections are protected with industry-standard SSL encryption. We never
            sell or share your personal information with third parties.
          </p>
          <h2 className="font-heading font-bold text-base text-slate-950">Contact</h2>
          <p>
            For data inquiries, email <span className="font-semibold text-slate-900">{settings.store_email}</span> or call{" "}
            <span className="font-mono font-semibold text-slate-900">{settings.store_phone}</span>.
          </p>
        </div>
      </div>
    </div>
  );
}

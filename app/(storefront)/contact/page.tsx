import { Mail, MapPin, Phone, Truck } from "lucide-react";
import { getSettings } from "@/lib/db";
import { ContactFormClient } from "@/components/ContactFormClient";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function ContactPage() {
  const settings = await getSettings();
  return (
    <div>
      <PageHeader
        tag="CUSTOMER CONCIERGE"
        title="Contact Us"
        subtitle="Questions about sizing, orders, warranty, or wholesale inquiries? We're here to help."
      />
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-5 gap-8">
        <div className="lg:col-span-2 space-y-4">
          <div className="bg-white rounded-3xl border border-slate-200 p-6 space-y-4 light-card-shadow text-xs">
            <h3 className="font-heading font-bold text-base text-slate-950">Storefront & Helpline</h3>
            <div className="flex items-start gap-3">
              <MapPin className="w-4 h-4 text-[#b89104] shrink-0 mt-0.5" />
              <p className="text-slate-600">{settings.store_address}</p>
            </div>
            <div className="flex items-center gap-3">
              <Phone className="w-4 h-4 text-[#b89104] shrink-0" />
              <p className="font-mono font-bold text-slate-900">{settings.store_phone}</p>
            </div>
            <div className="flex items-center gap-3">
              <Mail className="w-4 h-4 text-[#b89104] shrink-0" />
              <p className="text-slate-700">{settings.store_email}</p>
            </div>
          </div>

          <div className="bg-slate-950 text-white rounded-3xl p-6 space-y-2 text-xs">
            <Truck className="w-5 h-5 text-[#F1C207]" />
            <h4 className="font-heading font-bold text-sm">Delivery Timelines</h4>
            <p className="text-slate-300">Inside Dhaka: {settings.delivery_time_inside_dhaka}</p>
            <p className="text-slate-300">Outside Dhaka: {settings.delivery_time_outside_dhaka}</p>
          </div>
        </div>

        <div className="lg:col-span-3">
          <ContactFormClient />
        </div>
      </div>
    </div>
  );
}

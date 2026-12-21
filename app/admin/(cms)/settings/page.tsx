import { getSettings } from "@/lib/db";
import { SettingsForm } from "@/components/admin/SettingsForm";

export const dynamic = "force-dynamic";

export default async function AdminSettingsPage() {
  const settings = await getSettings();
  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Store &amp; Gateway Settings</h2>
      <SettingsForm initial={settings} />
    </div>
  );
}

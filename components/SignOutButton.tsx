"use client";

import { useRouter } from "next/navigation";
import { LogOut } from "lucide-react";

export function SignOutButton({
  endpoint = "/api/auth/logout",
  className = "inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100",
}: {
  endpoint?: string;
  className?: string;
}) {
  const router = useRouter();
  const handleSignOut = async () => {
    const res = await fetch(endpoint, { method: "POST" });
    const data = (await res.json().catch(() => ({}))) as { redirect_url?: string };
    router.push(data.redirect_url || "/");
    router.refresh();
  };

  return (
    <button type="button" onClick={handleSignOut} className={className}>
      <LogOut className="w-3.5 h-3.5" /> Sign Out
    </button>
  );
}

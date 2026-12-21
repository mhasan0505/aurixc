"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { Shield } from "lucide-react";
import { BrandLogo } from "@/components/BrandLogo";

export default function AdminLoginPage() {
  const router = useRouter();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);
    setBusy(true);
    try {
      const res = await fetch("/api/admin/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      });
      const data = (await res.json()) as { error?: string; redirect_url?: string };
      if (!res.ok) {
        setError(data.error || "Invalid credentials.");
        setBusy(false);
        return;
      }
      router.push(data.redirect_url || "/admin");
      router.refresh();
    } catch {
      setError("Network error.");
      setBusy(false);
    }
  };

  return (
    <div className="min-h-screen bg-slate-950 flex items-center justify-center p-4">
      <div className="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-2xl">
        <div className="flex flex-col items-center text-center space-y-3">
          <BrandLogo href="/" inverted />
          <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F1C207]/15 text-[#F1C207] text-[11px] font-bold uppercase tracking-wider">
            <Shield className="w-3.5 h-3.5" /> Admin CMS Portal
          </div>
        </div>

        {error && (
          <div className="px-4 py-3 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-200 text-xs font-semibold">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-xs font-bold text-slate-300 mb-1.5">Admin Email</label>
            <input
              required
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="admin@aurixc.com"
              className="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:outline-none focus:border-[#F1C207]"
            />
          </div>
          <div>
            <label className="block text-xs font-bold text-slate-300 mb-1.5">Password</label>
            <input
              required
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-sm focus:outline-none focus:border-[#F1C207]"
            />
          </div>
          <button
            type="submit"
            disabled={busy}
            className="w-full py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-sm hover:bg-[#dfb204] disabled:opacity-50"
          >
            {busy ? "Signing in..." : "Sign In to CMS"}
          </button>
        </form>

        <div className="bg-slate-950/80 border border-slate-800 rounded-xl p-3 text-[11px] text-slate-400">
          <p className="font-bold text-slate-300">Seeded Admin:</p>
          <p className="font-mono">admin@aurixc.com / Password123!</p>
        </div>
      </div>
    </div>
  );
}

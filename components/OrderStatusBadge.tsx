export function OrderStatusBadge({
  type,
  value,
}: {
  type: "payment" | "order";
  value: string;
}) {
  const normalized = value.toLowerCase();
  const styles: Record<string, string> =
    type === "payment"
      ? {
          paid: "bg-emerald-100 text-emerald-800 border-emerald-200",
          pending: "bg-amber-100 text-amber-800 border-amber-200",
          failed: "bg-rose-100 text-rose-800 border-rose-200",
          cancelled: "bg-slate-100 text-slate-700 border-slate-200",
          refunded: "bg-indigo-100 text-indigo-800 border-indigo-200",
        }
      : {
          pending: "bg-amber-100 text-amber-800 border-amber-200",
          processing: "bg-blue-100 text-blue-800 border-blue-200",
          shipped: "bg-indigo-100 text-indigo-800 border-indigo-200",
          delivered: "bg-emerald-100 text-emerald-800 border-emerald-200",
          cancelled: "bg-rose-100 text-rose-800 border-rose-200",
        };

  const cls = styles[normalized] || "bg-slate-100 text-slate-700 border-slate-200";
  return (
    <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold capitalize ${cls}`}>
      {normalized}
    </span>
  );
}

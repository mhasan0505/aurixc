import Link from "next/link";

export function BrandLogo({
  href = "/",
  inverted = false,
}: {
  href?: string;
  inverted?: boolean;
}) {
  return (
    <Link href={href} className="inline-flex items-center gap-2.5 group shrink-0">
      <span
        className={`w-9 h-9 rounded-xl flex items-center justify-center font-heading font-black text-lg transition-transform group-hover:scale-105 ${
          inverted
            ? "bg-[#F1C207] text-slate-950"
            : "bg-slate-950 text-[#F1C207]"
        }`}
      >
        A
      </span>
      <span className="flex flex-col leading-none">
        <span
          className={`font-heading font-black text-lg tracking-tight ${
            inverted ? "text-white" : "text-slate-950"
          }`}
        >
          AURIXC
        </span>
        <span
          className={`text-[9px] uppercase tracking-[0.22em] font-semibold mt-0.5 ${
            inverted ? "text-slate-400" : "text-slate-500"
          }`}
        >
          Modern Commerce
        </span>
      </span>
    </Link>
  );
}

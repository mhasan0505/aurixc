export function PageHeader({
  tag,
  title,
  subtitle,
}: {
  tag?: string;
  title: string;
  subtitle?: string;
}) {
  return (
    <section className="bg-slate-50 border-b border-slate-200/80 py-8 sm:py-12 lg:py-14">
      <div className="mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        {tag && (
          <p className="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104] mb-2">
            {tag}
          </p>
        )}
        <h1 className="font-heading font-black text-2xl sm:text-4xl text-slate-950 tracking-tight">
          {title}
        </h1>
        {subtitle && (
          <p className="mt-2.5 sm:mt-3 text-xs sm:text-base text-slate-600 leading-relaxed">{subtitle}</p>
        )}
        <div className="w-10 h-1 bg-[#F1C207] rounded-full mx-auto mt-4 sm:mt-5" />
      </div>
    </section>
  );
}

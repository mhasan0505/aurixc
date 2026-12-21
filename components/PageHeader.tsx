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
    <section className="bg-slate-50 border-b border-slate-200/80 py-10 sm:py-14">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        {tag && (
          <p className="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b89104] mb-2">
            {tag}
          </p>
        )}
        <h1 className="font-heading font-black text-3xl sm:text-4xl text-slate-950 tracking-tight">
          {title}
        </h1>
        {subtitle && (
          <p className="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">{subtitle}</p>
        )}
        <div className="w-10 h-1 bg-[#F1C207] rounded-full mx-auto mt-5" />
      </div>
    </section>
  );
}

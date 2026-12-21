import Link from "next/link";

export function BrandLogo({
  href = "/",
  inverted = false,
}: {
  href?: string;
  inverted?: boolean;
}) {
  return (
    <Link href={href} className="inline-flex items-center shrink-0 group">
      <span
        className={
          inverted
            ? "inline-flex items-center rounded-xl bg-white px-2.5 py-1.5 shadow-xs"
            : "inline-flex items-center"
        }
      >
        <img
          src="/images/aurixc/logo.png"
          alt="Aurixc — Multi-Vendor Marketplace"
          className={
            inverted
              ? "h-6 sm:h-7 w-auto max-w-[120px] sm:max-w-[140px] object-contain transition-transform group-hover:scale-[1.02]"
              : "h-7 sm:h-9 w-auto max-w-[120px] sm:max-w-[150px] object-contain transition-transform group-hover:scale-[1.02]"
          }
        />
      </span>
    </Link>
  );
}

"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import { ArrowRight, ChevronLeft, ChevronRight, Pause, Play } from "lucide-react";
import type { Banner } from "@/lib/types";
import { resolveImageUrl } from "@/lib/utils";

export function HeroCarousel({ banners }: { banners: Banner[] }) {
  const [index, setIndex] = useState(0);
  const [paused, setPaused] = useState(false);

  const count = banners.length;

  useEffect(() => {
    if (paused || count <= 1) return;
    const timer = setInterval(() => {
      setIndex((i) => (i + 1) % count);
    }, 5000);
    return () => clearInterval(timer);
  }, [paused, count]);

  if (count === 0) return null;
  const active = banners[index];

  return (
    <section className="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-slate-950 min-h-[380px] sm:min-h-[480px] lg:min-h-[540px] light-card-shadow">
      {banners.map((banner, idx) => (
        <div
          key={banner.id}
          className={`absolute inset-0 transition-opacity duration-700 ${
            idx === index ? "opacity-100 z-10" : "opacity-0 z-0 pointer-events-none"
          }`}
        >
          <img
            src={resolveImageUrl(banner.image_path)}
            alt={banner.title}
            className="w-full h-full object-cover"
          />
          <div className="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/60 to-slate-950/15" />
        </div>
      ))}

      {/* Content */}
      <div className="relative z-20 h-full min-h-[380px] sm:min-h-[480px] lg:min-h-[540px] flex flex-col justify-between p-5 sm:p-10 lg:p-14">
        <div className="flex flex-wrap items-center justify-between gap-2">
          {active.tag ? (
            <span className="inline-flex items-center gap-2 px-2.5 sm:px-3 py-1 rounded-full bg-[#F1C207]/15 border border-[#F1C207]/40 text-[#F1C207] text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.16em] sm:tracking-[0.18em]">
              <span className="w-1.5 h-1.5 rounded-full bg-[#F1C207] shrink-0" />
              {active.tag}
            </span>
          ) : (
            <span />
          )}

          {count > 1 && (
            <div className="flex items-center gap-2 ml-auto">
              <span className="font-mono text-xs text-white/80 bg-slate-950/60 px-2.5 py-1 rounded-full border border-white/15">
                {String(index + 1).padStart(2, "0")} / {String(count).padStart(2, "0")}
              </span>
              <button
                type="button"
                onClick={() => setPaused((p) => !p)}
                className="w-8 h-8 rounded-full bg-slate-950/60 border border-white/15 text-white hover:bg-[#F1C207] hover:text-slate-950 inline-flex items-center justify-center transition-colors"
                aria-label={paused ? "Play carousel" : "Pause carousel"}
              >
                {paused ? <Play className="w-3.5 h-3.5" /> : <Pause className="w-3.5 h-3.5" />}
              </button>
            </div>
          )}
        </div>

        <div className="max-w-xl space-y-3 sm:space-y-4 my-auto py-6 sm:py-8">
          <h1 className="font-heading font-black text-2xl sm:text-4xl lg:text-5xl text-white leading-[1.1] tracking-tight">
            {active.title}
          </h1>
          {active.subtitle && (
            <p className="text-xs sm:text-base text-slate-200/90 leading-relaxed max-w-lg">
              {active.subtitle}
            </p>
          )}
          <div className="pt-2 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
            <Link
              href={active.button_url || "/shop"}
              className="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs sm:text-sm hover:bg-[#dfb204] transition-colors"
            >
              {active.button_text || "Explore Collection"}
              <ArrowRight className="w-4 h-4" />
            </Link>
            <Link
              href="/lookbooks"
              className="inline-flex items-center justify-center gap-2 px-5 py-2.5 sm:py-3 rounded-xl bg-white/10 border border-white/20 text-white text-xs sm:text-sm font-semibold hover:bg-white/20 backdrop-blur-xs transition-colors"
            >
              Editorial Lookbooks
            </Link>
          </div>
        </div>

        {/* Bottom controls */}
        {count > 1 && (
          <div className="flex items-center justify-between gap-4">
            <div className="flex items-center gap-2">
              {banners.map((b, idx) => (
                <button
                  key={b.id}
                  type="button"
                  onClick={() => setIndex(idx)}
                  aria-label={`Slide ${idx + 1}`}
                  className={`h-2 rounded-full transition-all ${
                    idx === index ? "w-8 bg-[#F1C207]" : "w-2 bg-white/40 hover:bg-white/70"
                  }`}
                />
              ))}
            </div>
            <div className="flex items-center gap-2">
              <button
                type="button"
                onClick={() => setIndex((i) => (i - 1 + count) % count)}
                className="w-9 h-9 rounded-xl bg-white/10 border border-white/15 text-white hover:bg-[#F1C207] hover:text-slate-950 inline-flex items-center justify-center transition-colors"
                aria-label="Previous slide"
              >
                <ChevronLeft className="w-4 h-4" />
              </button>
              <button
                type="button"
                onClick={() => setIndex((i) => (i + 1) % count)}
                className="w-9 h-9 rounded-xl bg-white/10 border border-white/15 text-white hover:bg-[#F1C207] hover:text-slate-950 inline-flex items-center justify-center transition-colors"
                aria-label="Next slide"
              >
                <ChevronRight className="w-4 h-4" />
              </button>
            </div>
          </div>
        )}
      </div>
    </section>
  );
}

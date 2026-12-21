import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "AURIXC — Modern Fashion, Electronics, Crockeries & Cosmetics",
  description:
    "Discover curated modern fashion, precision electronics, artisanal crockeries, and botanical cosmetics delivered nationwide across Bangladesh.",
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en">
      <head>
        <link rel="icon" type="image/png" href="/favicon.png" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet"
        />
      </head>
      <body className="min-h-screen bg-stone-50/70 text-slate-800 antialiased">
        {children}
      </body>
    </html>
  );
}

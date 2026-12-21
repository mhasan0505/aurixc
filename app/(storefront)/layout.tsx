import { getCurrentUser } from "@/lib/auth";
import { getCartTotals } from "@/lib/cart";
import { getActiveCategoriesTree, getSettings } from "@/lib/db";
import { Footer } from "@/components/Footer";
import { Navbar } from "@/components/Navbar";
import { TopBar } from "@/components/TopBar";

export default async function StorefrontLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  const [settings, categories, cart, user] = await Promise.all([
    getSettings(),
    getActiveCategoriesTree(),
    getCartTotals(),
    getCurrentUser(),
  ]);

  return (
    <div className="min-h-screen flex flex-col">
      <TopBar settings={settings} />
      <Navbar categories={categories} cartCount={cart.count} user={user} />
      <main className="flex-1">{children}</main>
      <Footer settings={settings} categories={categories} />
    </div>
  );
}

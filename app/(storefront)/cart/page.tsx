import { getCartTotals } from "@/lib/cart";
import { CartClient } from "@/components/CartClient";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function CartPage() {
  const cart = await getCartTotals();
  return (
    <div>
      <PageHeader
        tag="SHOPPING BAG"
        title="Your Curated Bag"
        subtitle="Review your items, apply a voucher code, and proceed to secure checkout."
      />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <CartClient initialCart={cart} />
      </div>
    </div>
  );
}

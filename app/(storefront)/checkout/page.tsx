import { redirect } from "next/navigation";
import { getCurrentUser } from "@/lib/auth";
import { getCartState, getCartTotals, restoreCartFromOrder } from "@/lib/cart";
import { CheckoutClient } from "@/components/CheckoutClient";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

export default async function CheckoutPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const orderParam = typeof params.order === "string" ? params.order : undefined;
  const flashError = typeof params.error === "string" ? params.error : undefined;
  const flashInfo = typeof params.info === "string" ? params.info : undefined;

  let cart = await getCartTotals();
  if (cart.items.length === 0) {
    const state = await getCartState();
    const restoreRef = orderParam || state.pending_order_number;
    if (restoreRef) {
      await restoreCartFromOrder(restoreRef);
      cart = await getCartTotals();
    }
  }

  if (cart.items.length === 0) {
    redirect("/cart");
  }

  const user = await getCurrentUser();

  return (
    <div>
      <PageHeader
        tag="SECURE CHECKOUT"
        title="Complete Your Order"
        subtitle="Encrypted payments via shurjoPay or convenient Cash on Delivery nationwide."
      />
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <CheckoutClient cart={cart} user={user} flashError={flashError} flashInfo={flashInfo} />
      </div>
    </div>
  );
}

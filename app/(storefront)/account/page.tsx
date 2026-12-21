import Link from "next/link";
import { redirect } from "next/navigation";
import { getCurrentUser } from "@/lib/auth";
import { getDB } from "@/lib/db";
import type { Order } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";
import { SignOutButton } from "@/components/SignOutButton";

export const dynamic = "force-dynamic";

export default async function AccountPage() {
  const user = await getCurrentUser();
  if (!user) redirect("/login");

  const db = getDB();
  const { results: orders } = await db
    .prepare(
      `SELECT * FROM orders
       WHERE user_id = ? OR LOWER(customer_email) = LOWER(?)
       ORDER BY created_at DESC
       LIMIT 20`
    )
    .bind(user.id, user.email)
    .all<Order>();

  return (
    <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
      <div className="bg-white rounded-3xl border border-slate-200 p-6 flex flex-wrap items-center justify-between gap-4 light-card-shadow">
        <div>
          <p className="text-[11px] font-bold uppercase tracking-[0.2em] text-[#b89104]">My Account</p>
          <h1 className="font-heading font-black text-2xl text-slate-950">Welcome, {user.name}</h1>
        </div>
        <SignOutButton />
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
        <div className="bg-white rounded-2xl border border-slate-200 p-5 light-card-shadow">
          <p className="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Email</p>
          <p className="font-semibold text-slate-900 mt-1">{user.email}</p>
        </div>
        <div className="bg-white rounded-2xl border border-slate-200 p-5 light-card-shadow">
          <p className="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Phone</p>
          <p className="font-mono font-semibold text-slate-900 mt-1">{user.phone || "Not set"}</p>
        </div>
        <div className="bg-white rounded-2xl border border-slate-200 p-5 light-card-shadow">
          <p className="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Default Address</p>
          <p className="font-semibold text-slate-900 mt-1">
            {[user.address, user.city].filter(Boolean).join(", ") || "Not set"}
          </p>
        </div>
      </div>

      <div className="bg-white rounded-3xl border border-slate-200 overflow-hidden light-card-shadow">
        <div className="p-6 border-b border-slate-100">
          <h2 className="font-heading font-bold text-lg text-slate-950">Order History</h2>
        </div>
        {orders.length === 0 ? (
          <div className="p-10 text-center text-xs text-slate-500">
            You haven&apos;t placed any orders yet.{" "}
            <Link href="/shop" className="font-bold text-slate-950 underline">
              Explore our catalog
            </Link>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-xs text-left min-w-[600px]">
              <thead className="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider">
                <tr>
                  <th className="px-6 py-3">Order #</th>
                  <th className="px-6 py-3">Date</th>
                  <th className="px-6 py-3">Payment</th>
                  <th className="px-6 py-3">Status</th>
                  <th className="px-6 py-3">Total</th>
                  <th className="px-6 py-3 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {orders.map((order) => (
                  <tr key={order.id}>
                    <td className="px-6 py-4 font-mono font-bold text-slate-950">{order.order_number}</td>
                    <td className="px-6 py-4 text-slate-500">{formatDate(order.created_at)}</td>
                    <td className="px-6 py-4">
                      <OrderStatusBadge type="payment" value={order.payment_status} />
                    </td>
                    <td className="px-6 py-4">
                      <OrderStatusBadge type="order" value={order.status} />
                    </td>
                    <td className="px-6 py-4 font-bold text-slate-950">{formatPrice(order.total_amount)}</td>
                    <td className="px-6 py-4 text-right space-x-3">
                      <Link href={`/order/success/${order.order_number}`} className="font-bold text-slate-900 hover:underline">
                        Receipt
                      </Link>
                      <Link
                        href={`/order/track?order_number=${encodeURIComponent(order.order_number)}`}
                        className="font-bold text-[#b89104] hover:underline"
                      >
                        Track
                      </Link>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}

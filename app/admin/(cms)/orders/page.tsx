import Link from "next/link";
import { getDB } from "@/lib/db";
import type { Order } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";

export const dynamic = "force-dynamic";

export default async function AdminOrdersPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const search = typeof params.search === "string" ? params.search.trim() : "";
  const status = typeof params.status === "string" ? params.status : "";
  const paymentStatus = typeof params.payment_status === "string" ? params.payment_status : "";

  const where: string[] = ["1=1"];
  const binds: unknown[] = [];
  if (status) {
    where.push("status = ?");
    binds.push(status);
  }
  if (paymentStatus) {
    where.push("payment_status = ?");
    binds.push(paymentStatus);
  }
  if (search) {
    where.push("(order_number LIKE ? OR customer_name LIKE ? OR customer_email LIKE ? OR customer_phone LIKE ?)");
    const like = `%${search}%`;
    binds.push(like, like, like, like);
  }

  const db = getDB();
  const { results: orders } = await db
    .prepare(`SELECT * FROM orders WHERE ${where.join(" AND ")} ORDER BY created_at DESC LIMIT 50`)
    .bind(...binds)
    .all<Order>();

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <h2 className="font-heading font-black text-2xl text-slate-950">Orders &amp; Sales</h2>
      </div>

      <form action="/admin/orders" method="GET" className="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <input
          type="text"
          name="search"
          defaultValue={search}
          placeholder="Order #, customer, phone..."
          className="px-3 py-2 rounded-xl border border-slate-200"
        />
        <select name="status" defaultValue={status} className="px-3 py-2 rounded-xl border border-slate-200">
          <option value="">All Fulfillment Statuses</option>
          {["pending", "processing", "shipped", "delivered", "cancelled"].map((s) => (
            <option key={s} value={s}>{s}</option>
          ))}
        </select>
        <select name="payment_status" defaultValue={paymentStatus} className="px-3 py-2 rounded-xl border border-slate-200">
          <option value="">All Payment Statuses</option>
          {["pending", "paid", "failed", "refunded", "cancelled"].map((s) => (
            <option key={s} value={s}>{s}</option>
          ))}
        </select>
        <button type="submit" className="px-4 py-2 rounded-xl bg-slate-950 text-white font-bold">
          Filter Orders
        </button>
      </form>

      <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden light-card-shadow">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[680px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Order #</th>
                <th className="px-5 py-3">Customer</th>
                <th className="px-5 py-3">Method</th>
                <th className="px-5 py-3">Payment</th>
                <th className="px-5 py-3">Status</th>
                <th className="px-5 py-3 text-right">Total</th>
                <th className="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {orders.map((order) => (
                <tr key={order.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3.5 font-mono font-bold text-slate-950">
                    {order.order_number}
                    <p className="text-[10px] font-sans font-normal text-slate-400">{formatDate(order.created_at)}</p>
                  </td>
                  <td className="px-5 py-3.5">
                    <p className="font-semibold text-slate-900">{order.customer_name}</p>
                    <p className="text-slate-500">{order.customer_phone}</p>
                  </td>
                  <td className="px-5 py-3.5 uppercase font-semibold">{order.payment_method}</td>
                  <td className="px-5 py-3.5"><OrderStatusBadge type="payment" value={order.payment_status} /></td>
                  <td className="px-5 py-3.5"><OrderStatusBadge type="order" value={order.status} /></td>
                  <td className="px-5 py-3.5 text-right font-bold">{formatPrice(order.total_amount)}</td>
                  <td className="px-5 py-3.5 text-right">
                    <Link href={`/admin/orders/${order.id}`} className="font-bold text-[#b89104] hover:underline">
                      Manage →
                    </Link>
                  </td>
                </tr>
              ))}
              {orders.length === 0 && (
                <tr>
                  <td colSpan={7} className="px-5 py-10 text-center text-slate-500">No orders found.</td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

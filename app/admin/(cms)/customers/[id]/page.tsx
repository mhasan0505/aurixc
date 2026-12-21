import Link from "next/link";
import { notFound } from "next/navigation";
import { getDB } from "@/lib/db";
import type { Order, User } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";

export const dynamic = "force-dynamic";

export default async function AdminCustomerDetailPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const { id } = await params;
  const db = getDB();
  const customer = await db.prepare("SELECT * FROM users WHERE id = ?").bind(Number(id)).first<User>();
  if (!customer) notFound();

  const { results: orders } = await db
    .prepare("SELECT * FROM orders WHERE user_id = ? OR LOWER(customer_email) = LOWER(?) ORDER BY created_at DESC")
    .bind(customer.id, customer.email)
    .all<Order>();

  const totalSpent = orders
    .filter((o) => o.payment_status === "paid")
    .reduce((sum, o) => sum + Number(o.total_amount), 0);

  return (
    <div className="space-y-6">
      <div>
        <Link href="/admin/customers" className="text-xs font-bold text-slate-500 hover:text-slate-950">
          ← Back to Customers
        </Link>
        <h2 className="font-heading font-black text-2xl text-slate-950 mt-1">{customer.name}</h2>
        <p className="text-xs text-slate-500">{customer.email} · {customer.phone || "No phone"}</p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div className="bg-white rounded-2xl border border-slate-200 p-5">
          <p className="text-slate-400 font-bold uppercase text-[10px]">Total Orders</p>
          <p className="font-heading font-black text-2xl text-slate-950 mt-1">{orders.length}</p>
        </div>
        <div className="bg-white rounded-2xl border border-slate-200 p-5">
          <p className="text-slate-400 font-bold uppercase text-[10px]">Total Paid Spent</p>
          <p className="font-heading font-black text-2xl text-slate-950 mt-1">{formatPrice(totalSpent)}</p>
        </div>
        <div className="bg-white rounded-2xl border border-slate-200 p-5">
          <p className="text-slate-400 font-bold uppercase text-[10px]">Address</p>
          <p className="font-semibold text-slate-900 mt-1">
            {[customer.address, customer.city].filter(Boolean).join(", ") || "—"}
          </p>
        </div>
      </div>

      <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div className="p-5 border-b border-slate-100">
          <h3 className="font-heading font-bold text-sm text-slate-950">Customer Orders</h3>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[540px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Order #</th>
                <th className="px-5 py-3">Date</th>
                <th className="px-5 py-3">Payment</th>
                <th className="px-5 py-3">Status</th>
                <th className="px-5 py-3 text-right">Total</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {orders.map((o) => (
                <tr key={o.id}>
                  <td className="px-5 py-3 font-mono font-bold">
                    <Link href={`/admin/orders/${o.id}`} className="hover:underline">{o.order_number}</Link>
                  </td>
                  <td className="px-5 py-3 text-slate-500">{formatDate(o.created_at)}</td>
                  <td className="px-5 py-3"><OrderStatusBadge type="payment" value={o.payment_status} /></td>
                  <td className="px-5 py-3"><OrderStatusBadge type="order" value={o.status} /></td>
                  <td className="px-5 py-3 text-right font-bold">{formatPrice(o.total_amount)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

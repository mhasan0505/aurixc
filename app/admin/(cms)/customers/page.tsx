import Link from "next/link";
import { getDB } from "@/lib/db";
import type { User } from "@/lib/types";
import { formatDate } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminCustomersPage() {
  const db = getDB();
  const { results: customers } = await db
    .prepare(
      `SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS orders_count
       FROM users u
       WHERE u.role = 'customer'
       ORDER BY u.created_at DESC`
    )
    .all<User & { orders_count: number }>();

  return (
    <div className="space-y-6">
      <h2 className="font-heading font-black text-2xl text-slate-950">Customers</h2>
      <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden light-card-shadow">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left min-w-[600px]">
            <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
              <tr>
                <th className="px-5 py-3">Customer</th>
                <th className="px-5 py-3">Phone</th>
                <th className="px-5 py-3">City</th>
                <th className="px-5 py-3">Orders</th>
                <th className="px-5 py-3">Joined</th>
                <th className="px-5 py-3 text-right">Details</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {customers.map((c) => (
                <tr key={c.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3.5">
                    <p className="font-bold text-slate-950">{c.name}</p>
                    <p className="text-slate-500">{c.email}</p>
                  </td>
                  <td className="px-5 py-3.5 font-mono">{c.phone || "—"}</td>
                  <td className="px-5 py-3.5">{c.city || "—"}</td>
                  <td className="px-5 py-3.5 font-bold">{c.orders_count}</td>
                  <td className="px-5 py-3.5 text-slate-500">{formatDate(c.created_at)}</td>
                  <td className="px-5 py-3.5 text-right">
                    <Link href={`/admin/customers/${c.id}`} className="font-bold text-[#b89104] hover:underline">
                      View →
                    </Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

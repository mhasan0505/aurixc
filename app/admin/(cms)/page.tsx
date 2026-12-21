import Link from "next/link";
import { AlertTriangle, ArrowRight, Package, ShoppingCart, Users, DollarSign, Clock } from "lucide-react";
import { getActiveCategoriesTree, getDB, mapProductRow } from "@/lib/db";
import type { Order } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";

export const dynamic = "force-dynamic";

export default async function AdminDashboardPage() {
  const db = getDB();
  const [salesRow, ordersRow, pendingRow, productsRow, customersRow, recentOrdersRes, lowStockRes, categories] =
    await Promise.all([
      db.prepare("SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders WHERE payment_status = 'paid'").first<{ total: number }>(),
      db.prepare("SELECT COUNT(*) AS cnt FROM orders").first<{ cnt: number }>(),
      db.prepare("SELECT COUNT(*) AS cnt FROM orders WHERE status = 'pending'").first<{ cnt: number }>(),
      db.prepare("SELECT COUNT(*) AS cnt FROM products WHERE is_active = 1").first<{ cnt: number }>(),
      db.prepare("SELECT COUNT(*) AS cnt FROM users WHERE role = 'customer'").first<{ cnt: number }>(),
      db.prepare("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8").all<Order>(),
      db.prepare("SELECT * FROM products WHERE is_active = 1 AND stock <= 5 ORDER BY stock ASC LIMIT 5").all<Record<string, unknown>>(),
      getActiveCategoriesTree(),
    ]);

  const lowStock = lowStockRes.results.map(mapProductRow);

  const kpis = [
    { label: "Total Paid Sales", value: formatPrice(Number(salesRow?.total ?? 0)), icon: DollarSign },
    { label: "Total Orders", value: String(ordersRow?.cnt ?? 0), icon: ShoppingCart },
    { label: "Pending Orders", value: String(pendingRow?.cnt ?? 0), icon: Clock },
    { label: "Active Products", value: String(productsRow?.cnt ?? 0), icon: Package },
    { label: "Customers", value: String(customersRow?.cnt ?? 0), icon: Users },
  ];

  return (
    <div className="space-y-6">
      {/* KPIs */}
      <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        {kpis.map((kpi) => (
          <div key={kpi.label} className="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between light-card-shadow">
            <div>
              <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{kpi.label}</p>
              <p className="font-heading font-black text-2xl text-slate-950 mt-1">{kpi.value}</p>
            </div>
            <div className="w-10 h-10 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center">
              <kpi.icon className="w-5 h-5" />
            </div>
          </div>
        ))}
      </div>

      {/* Department Overview */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {categories.slice(0, 4).map((cat) => (
          <div key={cat.id} className="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
            <div>
              <p className="font-heading font-bold text-sm text-slate-950">{cat.name}</p>
              <p className="text-xs text-slate-500">{cat.total_count ?? 0} active products</p>
            </div>
            <Link href={`/admin/products?category_id=${cat.id}`} className="text-xs font-bold text-[#b89104] hover:underline">
              View →
            </Link>
          </div>
        ))}
      </div>

      {/* Recent Orders + Low Stock */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden light-card-shadow">
          <div className="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 className="font-heading font-bold text-base text-slate-950">Recent Orders</h2>
            <Link href="/admin/orders" className="text-xs font-bold text-[#b89104] hover:underline">
              View All →
            </Link>
          </div>
          {recentOrdersRes.results.length === 0 ? (
            <p className="p-8 text-center text-xs text-slate-500">No orders placed yet.</p>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-xs text-left min-w-[560px]">
                <thead className="bg-slate-50 text-slate-500 uppercase text-[10px]">
                  <tr>
                    <th className="px-5 py-3">Order #</th>
                    <th className="px-5 py-3">Customer</th>
                    <th className="px-5 py-3">Payment</th>
                    <th className="px-5 py-3">Status</th>
                    <th className="px-5 py-3 text-right">Total</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {recentOrdersRes.results.map((order) => (
                    <tr key={order.id} className="hover:bg-slate-50">
                      <td className="px-5 py-3.5 font-mono font-bold">
                        <Link href={`/admin/orders/${order.id}`} className="text-slate-950 hover:underline">
                          {order.order_number}
                        </Link>
                        <p className="text-[10px] font-sans text-slate-400 font-normal">{formatDate(order.created_at)}</p>
                      </td>
                      <td className="px-5 py-3.5">{order.customer_name}</td>
                      <td className="px-5 py-3.5">
                        <OrderStatusBadge type="payment" value={order.payment_status} />
                      </td>
                      <td className="px-5 py-3.5">
                        <OrderStatusBadge type="order" value={order.status} />
                      </td>
                      <td className="px-5 py-3.5 text-right font-bold">{formatPrice(order.total_amount)}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>

        <div className="space-y-5">
          <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 light-card-shadow">
            <h2 className="font-heading font-bold text-sm text-slate-950 flex items-center gap-2">
              <AlertTriangle className="w-4 h-4 text-amber-500" /> Low Stock Alerts (≤ 5)
            </h2>
            {lowStock.length === 0 ? (
              <p className="text-xs text-slate-500">All products have healthy inventory.</p>
            ) : (
              <div className="divide-y divide-slate-100">
                {lowStock.map((p) => (
                  <Link
                    key={p.id}
                    href={`/admin/products/${p.id}/edit`}
                    className="py-2.5 flex items-center justify-between gap-2 text-xs hover:text-[#b89104]"
                  >
                    <span className="font-semibold truncate">{p.name}</span>
                    <span className="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold shrink-0">
                      {p.stock} left
                    </span>
                  </Link>
                ))}
              </div>
            )}
          </div>

          <div className="bg-slate-950 text-white rounded-2xl p-5 space-y-3">
            <h3 className="font-heading font-bold text-sm">Quick Store Actions</h3>
            <div className="space-y-2 text-xs">
              <Link href="/admin/products/new" className="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#F1C207] text-slate-950 font-bold">
                Add New Product <ArrowRight className="w-3.5 h-3.5" />
              </Link>
              <Link href="/admin/settings" className="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-slate-800 text-slate-200 hover:bg-slate-700 font-semibold">
                Configure shurjoPay <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

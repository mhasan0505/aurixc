import Link from "next/link";
import { notFound } from "next/navigation";
import { getDB } from "@/lib/db";
import type { Order, OrderItem } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";
import { OrderStatusForm } from "@/components/admin/OrderStatusForm";

export const dynamic = "force-dynamic";

export default async function AdminOrderDetailPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const { id } = await params;
  const db = getDB();
  const order = await db.prepare("SELECT * FROM orders WHERE id = ?").bind(Number(id)).first<Order>();
  if (!order) notFound();

  const { results: items } = await db
    .prepare("SELECT * FROM order_items WHERE order_id = ?")
    .bind(order.id)
    .all<OrderItem>();

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between flex-wrap gap-3">
        <div>
          <Link href="/admin/orders" className="text-xs font-bold text-slate-500 hover:text-slate-950">
            ← Back to Orders
          </Link>
          <h2 className="font-heading font-black text-2xl text-slate-950 mt-1 font-mono">
            {order.order_number}
          </h2>
          <p className="text-xs text-slate-500">Placed on {formatDate(order.created_at)}</p>
        </div>
        <div className="flex items-center gap-2">
          <OrderStatusBadge type="payment" value={order.payment_status} />
          <OrderStatusBadge type="order" value={order.status} />
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div className="lg:col-span-2 space-y-6">
          <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div className="p-5 border-b border-slate-100">
              <h3 className="font-heading font-bold text-sm text-slate-950">Order Items</h3>
            </div>
            <div className="divide-y divide-slate-100">
              {items.map((item) => (
                <div key={item.id} className="p-4 flex items-center justify-between text-xs">
                  <div>
                    <p className="font-bold text-slate-950">{item.product_name}</p>
                    <p className="text-slate-500">
                      {item.size} · {item.color} × {item.quantity} ({formatPrice(item.price)} each)
                    </p>
                  </div>
                  <span className="font-bold text-slate-950">{formatPrice(item.subtotal)}</span>
                </div>
              ))}
            </div>
            <div className="p-5 bg-slate-50 border-t border-slate-200 space-y-1.5 text-xs">
              <div className="flex justify-between"><span>Subtotal</span><span>{formatPrice(order.subtotal)}</span></div>
              <div className="flex justify-between"><span>Discount</span><span>-{formatPrice(order.discount_amount)}</span></div>
              <div className="flex justify-between"><span>Shipping</span><span>{formatPrice(order.shipping_fee)}</span></div>
              <div className="flex justify-between font-heading font-black text-base pt-2 border-t border-slate-200">
                <span>Grand Total</span><span>{formatPrice(order.total_amount)}</span>
              </div>
            </div>
          </div>

          {order.payment_data && (
            <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-2">
              <h3 className="font-heading font-bold text-sm text-slate-950">shurjoPay Verification Payload</h3>
              <pre className="text-[11px] bg-slate-950 text-emerald-300 p-4 rounded-xl overflow-x-auto">
                {typeof order.payment_data === "string"
                  ? order.payment_data
                  : JSON.stringify(order.payment_data, null, 2)}
              </pre>
            </div>
          )}
        </div>

        <div className="space-y-6">
          <OrderStatusForm
            orderId={order.id}
            initialStatus={order.status}
            initialPaymentStatus={order.payment_status}
          />
          <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-2 text-xs">
            <h3 className="font-heading font-bold text-sm text-slate-950">Customer &amp; Delivery</h3>
            <p className="font-bold text-slate-900">{order.customer_name}</p>
            <p className="text-slate-600">{order.customer_email}</p>
            <p className="font-mono text-slate-600">{order.customer_phone}</p>
            <p className="text-slate-600 pt-2">{order.shipping_address}</p>
            <p className="text-slate-600">
              {order.shipping_city} {order.shipping_postal_code}
            </p>
            {order.order_notes && (
              <p className="pt-2 text-amber-800 bg-amber-50 p-2.5 rounded-xl">Note: {order.order_notes}</p>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}

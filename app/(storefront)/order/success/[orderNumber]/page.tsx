import Link from "next/link";
import { notFound } from "next/navigation";
import { CheckCircle2, ArrowRight, Package } from "lucide-react";
import { getDB } from "@/lib/db";
import type { Order, OrderItem } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";

export const dynamic = "force-dynamic";

export default async function OrderSuccessPage({
  params,
}: {
  params: Promise<{ orderNumber: string }>;
}) {
  const { orderNumber } = await params;
  const db = getDB();
  const order = await db
    .prepare("SELECT * FROM orders WHERE order_number = ?")
    .bind(orderNumber)
    .first<Order>();

  if (!order) notFound();

  const { results: items } = await db
    .prepare("SELECT * FROM order_items WHERE order_id = ?")
    .bind(order.id)
    .all<OrderItem>();

  return (
    <div className="max-w-3xl mx-auto px-4 sm:px-6 py-12">
      <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 space-y-8 light-card-shadow">
        <div className="text-center space-y-3">
          <div className="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
            <CheckCircle2 className="w-9 h-9" />
          </div>
          <h1 className="font-heading font-black text-2xl sm:text-3xl text-slate-950">
            Thank You for Your Order!
          </h1>
          <p className="text-sm text-slate-600">
            We&apos;ve received your order and our fulfillment team is preparing your items.
          </p>
        </div>

        {/* Metadata Grid */}
        <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-slate-50 rounded-2xl border border-slate-200/80 p-4 text-xs">
          <div>
            <p className="text-slate-500">Order Number</p>
            <p className="font-mono font-bold text-slate-950 mt-0.5">{order.order_number}</p>
          </div>
          <div>
            <p className="text-slate-500">Date</p>
            <p className="font-bold text-slate-950 mt-0.5">{formatDate(order.created_at)}</p>
          </div>
          <div>
            <p className="text-slate-500">Payment</p>
            <div className="mt-1">
              <OrderStatusBadge type="payment" value={order.payment_status} />
            </div>
          </div>
          <div>
            <p className="text-slate-500">Grand Total</p>
            <p className="font-heading font-black text-slate-950 text-sm mt-0.5">
              {formatPrice(order.total_amount)}
            </p>
          </div>
        </div>

        {order.payment_status === "paid" && order.transaction_id && (
          <div className="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex items-center justify-between gap-4 text-xs">
            <div>
              <p className="font-bold text-emerald-900">Verified shurjoPay Transaction</p>
              <p className="text-emerald-700 font-mono mt-0.5">Trx ID: {order.transaction_id}</p>
            </div>
            <img src="/payment_logo/shurjopay.png" alt="shurjoPay" className="h-7 object-contain" />
          </div>
        )}

        {/* Ordered Items */}
        <div className="space-y-3">
          <h2 className="font-heading font-bold text-sm text-slate-950 flex items-center gap-2">
            <Package className="w-4 h-4 text-[#b89104]" /> Ordered Items
          </h2>
          <div className="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
            {items.map((item) => (
              <div key={item.id} className="p-4 flex items-center justify-between gap-4 text-xs">
                <div>
                  <p className="font-bold text-slate-950">{item.product_name}</p>
                  <p className="text-slate-500">
                    {item.size} · {item.color} × {item.quantity}
                  </p>
                </div>
                <span className="font-bold text-slate-950">{formatPrice(item.subtotal)}</span>
              </div>
            ))}
          </div>
        </div>

        {/* Delivery & Status */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-stone-50 rounded-2xl border border-slate-200/80 p-5">
          <div className="space-y-1">
            <p className="font-bold text-slate-950 uppercase tracking-wider text-[11px]">Delivery Address</p>
            <p className="font-semibold text-slate-800">{order.customer_name}</p>
            <p className="text-slate-600">{order.shipping_address}</p>
            <p className="text-slate-600">
              {order.shipping_city} {order.shipping_postal_code}
            </p>
            <p className="font-mono text-slate-600">{order.customer_phone}</p>
          </div>
          <div className="space-y-1.5">
            <p className="font-bold text-slate-950 uppercase tracking-wider text-[11px]">Fulfillment Status</p>
            <OrderStatusBadge type="order" value={order.status} />
            <p className="text-slate-500 pt-1">
              Method: <strong className="uppercase">{order.payment_method}</strong>
            </p>
          </div>
        </div>

        <div className="flex flex-wrap items-center justify-center gap-3 pt-2">
          <Link
            href={`/order/track?order_number=${encodeURIComponent(order.order_number)}`}
            className="px-6 py-3 rounded-xl bg-slate-950 text-white text-xs font-bold hover:bg-slate-800"
          >
            Track This Order
          </Link>
          <Link
            href="/shop"
            className="px-6 py-3 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204] inline-flex items-center gap-1.5"
          >
            Continue Shopping <ArrowRight className="w-3.5 h-3.5" />
          </Link>
        </div>
      </div>
    </div>
  );
}

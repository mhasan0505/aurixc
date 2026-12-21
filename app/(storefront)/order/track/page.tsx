import { getDB } from "@/lib/db";
import type { Order, OrderItem } from "@/lib/types";
import { formatDate, formatPrice } from "@/lib/utils";
import { OrderStatusBadge } from "@/components/OrderStatusBadge";
import { PageHeader } from "@/components/PageHeader";

export const dynamic = "force-dynamic";

const STEPS = [
  { key: "pending", label: "Received" },
  { key: "processing", label: "Quality Check" },
  { key: "shipped", label: "Dispatched" },
  { key: "delivered", label: "Delivered" },
];

export default async function TrackOrderPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const orderNumber = typeof params.order_number === "string" ? params.order_number.trim() : "";
  const phone = typeof params.phone === "string" ? params.phone.trim() : "";

  let order: Order | null = null;
  let items: OrderItem[] = [];

  if (orderNumber) {
    const db = getDB();
    if (phone) {
      order = await db
        .prepare("SELECT * FROM orders WHERE order_number = ? AND customer_phone LIKE ?")
        .bind(orderNumber, `%${phone}%`)
        .first<Order>();
    } else {
      order = await db
        .prepare("SELECT * FROM orders WHERE order_number = ?")
        .bind(orderNumber)
        .first<Order>();
    }
    if (order) {
      const res = await db
        .prepare("SELECT * FROM order_items WHERE order_id = ?")
        .bind(order.id)
        .all<OrderItem>();
      items = res.results;
    }
  }

  const currentStepIdx = order ? STEPS.findIndex((s) => s.key === order.status) : -1;

  return (
    <div>
      <PageHeader
        tag="ORDER TRACKING"
        title="Track Your Parcel"
        subtitle="Enter your Aurixc order number to check live fulfillment and payment status."
      />

      <div className="max-w-3xl mx-auto px-4 sm:px-6 py-10 space-y-8">
        <form
          action="/order/track"
          method="GET"
          className="bg-white rounded-2xl border border-slate-200 p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 light-card-shadow"
        >
          <div>
            <label className="block text-xs font-bold text-slate-700 mb-1">Order Number *</label>
            <input
              required
              type="text"
              name="order_number"
              defaultValue={orderNumber}
              placeholder="ZTS-20261221-XXXXX"
              className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:outline-none focus:border-[#F1C207]"
            />
          </div>
          <div>
            <label className="block text-xs font-bold text-slate-700 mb-1">Phone (Optional)</label>
            <input
              type="text"
              name="phone"
              defaultValue={phone}
              placeholder="01XXXXXXXXX"
              className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#F1C207]"
            />
          </div>
          <div className="flex items-end">
            <button
              type="submit"
              className="w-full py-2.5 px-5 rounded-xl bg-[#F1C207] text-slate-950 font-heading font-black text-xs hover:bg-[#dfb204]"
            >
              Track Order
            </button>
          </div>
        </form>

        {orderNumber && !order && (
          <div className="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-5 text-xs font-semibold text-center">
            No order found matching <span className="font-mono">{orderNumber}</span>. Please double-check your order number.
          </div>
        )}

        {order && (
          <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6 light-card-shadow">
            <div className="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
              <div>
                <p className="text-xs text-slate-500">Order Reference</p>
                <p className="font-mono font-black text-lg text-slate-950">{order.order_number}</p>
                <p className="text-xs text-slate-500">Placed on {formatDate(order.created_at)}</p>
              </div>
              <div className="flex items-center gap-2">
                <OrderStatusBadge type="payment" value={order.payment_status} />
                <OrderStatusBadge type="order" value={order.status} />
              </div>
            </div>

            {/* 4-Step Timeline */}
            {order.status !== "cancelled" && (
              <div className="grid grid-cols-4 gap-1.5 sm:gap-2 py-2">
                {STEPS.map((step, idx) => {
                  const active = idx <= currentStepIdx;
                  return (
                    <div key={step.key} className="text-center space-y-1.5 sm:space-y-2">
                      <div
                        className={`h-2 rounded-full ${
                          active ? "bg-[#F1C207]" : "bg-slate-200"
                        }`}
                      />
                      <p
                        className={`text-[10px] sm:text-[11px] font-bold leading-tight ${
                          active ? "text-slate-950" : "text-slate-400"
                        }`}
                      >
                        {step.label}
                      </p>
                    </div>
                  );
                })}
              </div>
            )}

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-slate-50 rounded-2xl p-4">
              <div>
                <p className="text-slate-500">Recipient</p>
                <p className="font-bold text-slate-950">{order.customer_name}</p>
                <p className="text-slate-600">{order.shipping_address}, {order.shipping_city}</p>
              </div>
              <div className="sm:text-right">
                <p className="text-slate-500">Total Amount</p>
                <p className="font-heading font-black text-xl text-slate-950">
                  {formatPrice(order.total_amount)}
                </p>
                <p className="text-slate-500 uppercase">Method: {order.payment_method}</p>
              </div>
            </div>

            <div className="divide-y divide-slate-100 border border-slate-200 rounded-2xl">
              {items.map((item) => (
                <div key={item.id} className="p-3.5 flex items-center justify-between gap-3 text-xs">
                  <span className="font-semibold text-slate-900 min-w-0">
                    {item.product_name} × {item.quantity}
                  </span>
                  <span className="font-bold text-slate-950 shrink-0">{formatPrice(item.subtotal)}</span>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}

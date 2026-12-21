import { getSettings, setSetting } from "./db";
import type { Order } from "./types";

interface ShurjopayConfig {
  environment: string;
  baseUrl: string;
  username: string;
  password: string;
  prefix: string;
  storeId: number;
}

async function loadConfig(): Promise<ShurjopayConfig> {
  const settings = await getSettings();
  const environment = settings.shurjopay_environment || "sandbox";
  const defaultUrl =
    environment === "live" || environment === "production"
      ? "https://engine.shurjopayment.com/api"
      : "https://sandbox.shurjopayment.com/api";
  const baseUrl = (settings.shurjopay_server_url || defaultUrl).replace(/\/+$/, "");

  return {
    environment,
    baseUrl,
    username: settings.shurjopay_username || "sp_sandbox",
    password: settings.shurjopay_password || "pyyk97hu&6u6",
    prefix: settings.shurjopay_prefix || "AUX",
    storeId: Number(settings.shurjopay_store_id || 1) || 1,
  };
}

export async function authenticateShurjopay(): Promise<{
  success: boolean;
  token?: string;
  storeId?: number;
  message: string;
  environment?: string;
  baseUrl?: string;
  data?: Record<string, unknown>;
}> {
  const config = await loadConfig();
  try {
    const res = await fetch(`${config.baseUrl}/get_token`, {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify({ username: config.username, password: config.password }),
    });
    const data = (await res.json().catch(() => ({}))) as Record<string, unknown>;
    if (res.ok && typeof data.token === "string" && data.token.length > 0) {
      const storeId = Number(data.store_id) || config.storeId;
      if (data.store_id) {
        await setSetting("shurjopay_store_id", String(storeId), "shurjopay");
      }
      return {
        success: true,
        token: data.token,
        storeId,
        message: String(data.message || "Authentication successful"),
        environment: config.environment,
        baseUrl: config.baseUrl,
        data,
      };
    }
    return {
      success: false,
      message: String(data.message || `Authentication failed (HTTP ${res.status})`),
      environment: config.environment,
      baseUrl: config.baseUrl,
    };
  } catch (error) {
    return {
      success: false,
      message: error instanceof Error ? error.message : "Failed to connect to shurjoPay",
      environment: config.environment,
      baseUrl: config.baseUrl,
    };
  }
}

export async function initiateShurjopayPayment(
  order: Order,
  origin: string,
  clientIp = "127.0.0.1"
): Promise<{
  status: "success" | "failed";
  checkout_url?: string;
  sp_order_id?: string | null;
  message?: string;
  raw?: Record<string, unknown>;
}> {
  const config = await loadConfig();
  const auth = await authenticateShurjopay();
  if (!auth.success || !auth.token) {
    return { status: "failed", message: auth.message || "shurjoPay authentication failed" };
  }

  const normalizedIp = clientIp === "::1" || !clientIp ? "127.0.0.1" : clientIp;

  try {
    const res = await fetch(`${config.baseUrl}/secret-pay`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        Authorization: `Bearer ${auth.token}`,
      },
      body: JSON.stringify({
        token: auth.token,
        prefix: config.prefix,
        return_url: `${origin}/payment/shurjopay/callback`,
        cancel_url: `${origin}/payment/shurjopay/cancel`,
        store_id: auth.storeId ?? config.storeId,
        amount: Number(order.total_amount),
        order_id: order.order_number,
        currency: "BDT",
        customer_name: order.customer_name,
        customer_address: order.shipping_address || "Dhaka, Bangladesh",
        customer_email: order.customer_email || "support@aurixc.com",
        customer_phone: order.customer_phone,
        customer_city: order.shipping_city || "Dhaka",
        customer_post_code: order.shipping_postal_code || "1213",
        client_ip: normalizedIp,
        value1: String(order.id),
        value2: order.order_number,
      }),
    });

    const data = (await res.json().catch(() => ({}))) as Record<string, unknown>;
    if (res.ok && typeof data.checkout_url === "string" && data.checkout_url.length > 0) {
      return {
        status: "success",
        checkout_url: data.checkout_url,
        sp_order_id: (data.sp_order_id as string | null) ?? null,
        raw: data,
      };
    }

    return {
      status: "failed",
      message: String(data.message || `Payment initiation failed (HTTP ${res.status})`),
      raw: data,
    };
  } catch (error) {
    return {
      status: "failed",
      message: error instanceof Error ? error.message : "Payment gateway error",
    };
  }
}

export async function verifyShurjopayPayment(spOrderId: string): Promise<{
  success: boolean;
  sp_code?: string;
  bank_status?: string;
  bank_trx_id?: string | null;
  shurjopay_order_id?: string;
  customer_order_id?: string | null;
  payment_method?: string;
  amount?: number | null;
  message?: string;
  raw?: Record<string, unknown>;
}> {
  const config = await loadConfig();
  const auth = await authenticateShurjopay();
  if (!auth.success || !auth.token) {
    return { success: false, message: auth.message || "shurjoPay authentication failed" };
  }

  try {
    const res = await fetch(`${config.baseUrl}/verification`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        Authorization: `Bearer ${auth.token}`,
      },
      body: JSON.stringify({ order_id: spOrderId }),
    });

    const parsed = await res.json().catch(() => null);
    if (!res.ok || !parsed) {
      return { success: false, message: `Verification failed (HTTP ${res.status})` };
    }

    const first = (Array.isArray(parsed) ? parsed[0] : parsed) as Record<string, unknown>;
    const spCode = String(first?.sp_code ?? "");
    const bankStatus = String(first?.bank_status ?? "");
    const txStatus = String(first?.transaction_status ?? "");
    const isSuccess =
      spCode === "1000" &&
      (bankStatus.toUpperCase() === "SUCCESS" || txStatus.toLowerCase() === "completed");

    return {
      success: isSuccess,
      sp_code: spCode,
      bank_status: bankStatus,
      bank_trx_id: (first?.bank_trx_id as string | null) ?? null,
      shurjopay_order_id: String(first?.order_id ?? spOrderId),
      customer_order_id: (first?.customer_order_id as string | null) ?? (first?.value2 as string | null) ?? null,
      payment_method: String(first?.method ?? "shurjoPay"),
      amount: first?.amount ? Number(first.amount) : null,
      raw: first,
    };
  } catch (error) {
    return {
      success: false,
      message: error instanceof Error ? error.message : "Verification request failed",
    };
  }
}

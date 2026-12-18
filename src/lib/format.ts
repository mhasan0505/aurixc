export function formatCurrency(cents: number, currency = "USD"): string {
  const amount = cents / 100;
  try {
    return new Intl.NumberFormat("en-US", {
      style: "currency",
      currency,
      minimumFractionDigits: amount % 1 === 0 ? 0 : 2,
      maximumFractionDigits: 2,
    }).format(amount);
  } catch {
    return `$${amount.toFixed(2)}`;
  }
}

export function slugify(input: string): string {
  return input
    .toLowerCase()
    .trim()
    .replace(/['"]/g, "")
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
}

export function formatDate(date: Date | string): string {
  const d = typeof date === "string" ? new Date(date) : date;
  return new Intl.DateTimeFormat("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  }).format(d);
}

export function formatDateTime(date: Date | string): string {
  const d = typeof date === "string" ? new Date(date) : date;
  return new Intl.DateTimeFormat("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }).format(d);
}

export function formatBytes(bytes: number): string {
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export const ORDER_STATUS_META: Record<
  string,
  { label: string; bg: string; fg: string }
> = {
  PENDING: {
    label: "Pending",
    bg: "var(--status-warning-bg)",
    fg: "var(--status-warning)",
  },
  CONFIRMED: {
    label: "Confirmed",
    bg: "var(--status-info-bg)",
    fg: "var(--status-info)",
  },
  PROCESSING: {
    label: "Processing",
    bg: "var(--status-info-bg)",
    fg: "var(--status-info)",
  },
  SHIPPED: {
    label: "Shipped",
    bg: "var(--status-info-bg)",
    fg: "var(--status-info)",
  },
  DELIVERED: {
    label: "Delivered",
    bg: "var(--status-success-bg)",
    fg: "var(--status-success)",
  },
  CANCELLED: {
    label: "Cancelled",
    bg: "var(--status-danger-bg)",
    fg: "var(--status-danger)",
  },
  REFUNDED: {
    label: "Refunded",
    bg: "var(--surface-subtle)",
    fg: "var(--ink-secondary)",
  },
};

export const PAYMENT_STATUS_META: Record<
  string,
  { label: string; bg: string; fg: string }
> = {
  UNPAID: {
    label: "Unpaid",
    bg: "var(--status-warning-bg)",
    fg: "var(--status-warning)",
  },
  PAID: {
    label: "Paid",
    bg: "var(--status-success-bg)",
    fg: "var(--status-success)",
  },
  REFUNDED: {
    label: "Refunded",
    bg: "var(--surface-subtle)",
    fg: "var(--ink-secondary)",
  },
  FAILED: {
    label: "Failed",
    bg: "var(--status-danger-bg)",
    fg: "var(--status-danger)",
  },
};

export const PRODUCT_STATUS_META: Record<
  string,
  { label: string; bg: string; fg: string }
> = {
  ACTIVE: {
    label: "Active",
    bg: "var(--status-success-bg)",
    fg: "var(--status-success)",
  },
  DRAFT: {
    label: "Draft",
    bg: "var(--surface-subtle)",
    fg: "var(--ink-secondary)",
  },
  ARCHIVED: {
    label: "Archived",
    bg: "var(--status-warning-bg)",
    fg: "var(--status-warning)",
  },
};

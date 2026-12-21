export interface User {
  id: number;
  name: string;
  email: string;
  role: "admin" | "customer";
  phone: string | null;
  address: string | null;
  city: string | null;
  created_at: string;
  updated_at: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  image: string | null;
  parent_id: number | null;
  is_featured: number;
  is_active: number;
  sort_order: number;
  created_at: string;
  updated_at: string;
  products_count?: number;
  total_count?: number;
  children?: Category[];
}

export interface ProductImage {
  id: number;
  product_id: number;
  image_path: string;
  is_primary: number;
  sort_order: number;
}

export interface Review {
  id: number;
  product_id: number;
  user_id: number | null;
  reviewer_name: string;
  reviewer_email: string | null;
  rating: number;
  comment: string | null;
  is_approved: number;
  created_at: string;
}

export interface Product {
  id: number;
  category_id: number | null;
  name: string;
  slug: string;
  sku: string;
  short_description: string | null;
  description: string | null;
  gender: "men" | "women" | "unisex";
  material: string | null;
  care_instructions: string | null;
  price: number;
  sale_price: number | null;
  cost_price: number | null;
  stock: number;
  sizes: string[];
  colors: string[];
  featured_image: string | null;
  is_featured: number;
  is_trending: number;
  is_new_arrival: number;
  is_bestseller: number;
  is_active: number;
  created_at: string;
  updated_at: string;
  category_name?: string | null;
  category_slug?: string | null;
  parent_category_name?: string | null;
  parent_category_slug?: string | null;
  images?: ProductImage[];
  reviews?: Review[];
}

export interface CartItem {
  key: string;
  product_id: number;
  name: string;
  slug: string;
  price: number;
  image: string;
  quantity: number;
  size: string;
  color: string;
}

export interface CartState {
  items: Record<string, CartItem>;
  coupon_code: string | null;
  pending_order_number: string | null;
}

export interface CartTotals {
  items: CartItem[];
  count: number;
  subtotal: number;
  discount: number;
  coupon_code: string | null;
  shippingFee: number;
  freeShippingThreshold: number;
  total: number;
}

export interface OrderItem {
  id: number;
  order_id: number;
  product_id: number | null;
  product_name: string;
  product_sku: string | null;
  product_image: string | null;
  size: string | null;
  color: string | null;
  price: number;
  quantity: number;
  subtotal: number;
}

export interface Order {
  id: number;
  order_number: string;
  user_id: number | null;
  customer_name: string;
  customer_email: string;
  customer_phone: string;
  shipping_address: string;
  shipping_city: string | null;
  shipping_postal_code: string | null;
  shipping_country: string;
  subtotal: number;
  shipping_fee: number;
  discount_amount: number;
  coupon_code: string | null;
  total_amount: number;
  payment_method: "cod" | "shurjopay";
  payment_status: "pending" | "paid" | "failed" | "refunded" | "cancelled";
  status: "pending" | "processing" | "shipped" | "delivered" | "cancelled";
  transaction_id: string | null;
  shurjopay_order_id: string | null;
  bank_trx_id: string | null;
  sp_code: string | null;
  payment_data: Record<string, unknown> | null;
  order_notes: string | null;
  created_at: string;
  updated_at: string;
  items?: OrderItem[];
}

export interface Coupon {
  id: number;
  code: string;
  type: "percent" | "fixed";
  value: number;
  min_spend: number | null;
  max_discount: number | null;
  usage_limit: number | null;
  used_count: number;
  expires_at: string | null;
  is_active: number;
  created_at: string;
}

export interface Banner {
  id: number;
  title: string;
  subtitle: string | null;
  tag: string | null;
  button_text: string;
  button_url: string;
  image_path: string;
  sort_order: number;
  is_active: number;
}

export interface Lookbook {
  id: number;
  title: string;
  slug: string;
  subtitle: string | null;
  season: string | null;
  excerpt: string | null;
  content: string | null;
  image_path: string;
  gallery_images: string[];
  is_featured: number;
  is_published: number;
  sort_order: number;
  created_at: string;
}

export interface StoreSettings {
  store_name: string;
  store_tagline: string;
  store_email: string;
  store_phone: string;
  store_address: string;
  trade_license_no: string;
  managing_director_name: string;
  delivery_time_inside_dhaka: string;
  delivery_time_outside_dhaka: string;
  refund_timeline: string;
  currency_symbol: string;
  currency_code: string;
  shipping_cost_standard: string;
  shipping_cost_outside: string;
  free_shipping_threshold: string;
  shurjopay_environment: string;
  shurjopay_server_url: string;
  shurjopay_username: string;
  shurjopay_password: string;
  shurjopay_prefix: string;
  shurjopay_store_id: string;
  [key: string]: string;
}

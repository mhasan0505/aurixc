-- Aurixc Initial Seed Data for Cloudflare D1
-- Default demo login password for both admin@aurixc.com and customer@aurixc.com: Password123!

INSERT OR IGNORE INTO users (id, name, email, role, phone, address, city, password_hash) VALUES
(1, 'Aurixc Store Admin', 'admin@aurixc.com', 'admin', '+880 1700-000000', 'House 24, Road 11, Banani', 'Dhaka', 'plain:Password123!'),
(2, 'Ariyan Chowdhury', 'customer@aurixc.com', 'customer', '01823456789', 'Road 7, Dhanmondi', 'Dhaka', 'plain:Password123!');

INSERT OR REPLACE INTO settings (key, value, group_name) VALUES
('store_name', 'Aurixc', 'general'),
('store_tagline', 'Modern Fashion, Electronics, Crockeries & Cosmetics', 'general'),
('store_email', 'support@aurixc.com', 'general'),
('store_phone', '+880 1700-000000', 'general'),
('store_address', 'House 24, Road 11, Banani, Dhaka 1213, Bangladesh', 'general'),
('trade_license_no', 'TRAD/DNCC/048291/2026', 'general'),
('managing_director_name', 'Aurixc Commerce Ltd.', 'general'),
('delivery_time_inside_dhaka', '1 to 2 days', 'general'),
('delivery_time_outside_dhaka', '2 to 4 days', 'general'),
('refund_timeline', '7 days hassle-free return & exchange', 'general'),
('currency_symbol', '৳', 'general'),
('currency_code', 'BDT', 'general'),
('shipping_cost_standard', '60', 'general'),
('shipping_cost_outside', '120', 'general'),
('free_shipping_threshold', '3000', 'general'),
('shurjopay_environment', 'sandbox', 'shurjopay'),
('shurjopay_server_url', 'https://sandbox.shurjopayment.com/api', 'shurjopay'),
('shurjopay_username', 'sp_sandbox', 'shurjopay'),
('shurjopay_password', 'pyyk97hu&6u6', 'shurjopay'),
('shurjopay_prefix', 'AUX', 'shurjopay'),
('shurjopay_store_id', '1', 'shurjopay');

-- Primary Categories (4)
INSERT OR IGNORE INTO categories (id, name, slug, description, image, parent_id, is_featured, is_active, sort_order) VALUES
(1, 'Fashion', 'fashion', 'Tailored contemporary apparel, full-grain leather bags, and minimalist everyday footwear.', 'images/aurixc/cat-fashion.jpg', NULL, 1, 1, 1),
(2, 'Electronics', 'electronics', 'High-fidelity audio, GaN fast charging, portable power banks, and smart everyday accessories.', 'images/aurixc/cat-electronics.jpg', NULL, 1, 1, 2),
(3, 'Crockeries', 'crockeries', 'Artisanal stoneware dinnerware, bone china tea sets, and tactile ceramic tableware.', 'images/aurixc/cat-crockeries.jpg', NULL, 1, 1, 3),
(4, 'Cosmetics', 'cosmetics', 'Botanical skincare serums, velvet matte lip essentials, and clean signature fragrances.', 'images/aurixc/cat-cosmetics.jpg', NULL, 1, 1, 4);

-- Child Categories (12)
INSERT OR IGNORE INTO categories (id, name, slug, description, image, parent_id, is_featured, is_active, sort_order) VALUES
(5, 'Apparel & Outerwear', 'fashion-apparel', 'Refined linen blazers, merino knits, and seasonal layers.', 'images/aurixc/prod-fashion-blazer.jpg', 1, 0, 1, 1),
(6, 'Bags & Leather Goods', 'fashion-bags', 'Structured totes and heritage crossbody bags crafted from full-grain leather.', 'images/aurixc/prod-fashion-tote.jpg', 1, 0, 1, 2),
(7, 'Footwear', 'fashion-footwear', 'Minimalist leather sneakers designed for all-day comfort.', 'images/aurixc/prod-fashion-sneakers.jpg', 1, 0, 1, 3),
(8, 'Audio & Earphones', 'electronics-audio', 'ANC wireless earbuds and portable acoustic Bluetooth speakers.', 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg', 2, 0, 1, 1),
(9, 'Chargers & Power', 'electronics-power', '65W GaN multi-port adapters and high-capacity PD power banks.', 'product/Chargers & Power/Chargers_Power (1).jpg', 2, 0, 1, 2),
(10, 'Smart Accessories', 'electronics-accessories', 'Magnetic mounts and precision mobile desk accessories.', 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg', 2, 0, 1, 3),
(11, 'Dinnerware Sets', 'crockeries-dinnerware', 'Matte stoneware dining sets and deep ceramic pasta bowls.', 'images/aurixc/prod-crockery-dinnerware.jpg', 3, 0, 1, 1),
(12, 'Tea & Coffee Sets', 'crockeries-tea-coffee', 'Gold-rimmed bone china tea sets and ceramic pour-over carafes.', 'images/aurixc/prod-crockery-teaset.jpg', 3, 0, 1, 2),
(13, 'Serving & Tableware', 'crockeries-serving', 'Hand-glazed ceramic platters for effortless hosting.', 'images/aurixc/cat-crockeries.jpg', 3, 0, 1, 3),
(14, 'Skincare & Serums', 'cosmetics-skincare', 'Vitamin C radiance serums and ceramide barrier creams.', 'images/aurixc/prod-cosmetics-serum.jpg', 4, 0, 1, 1),
(15, 'Makeup & Lip Care', 'cosmetics-makeup', 'Velvet matte lipsticks and hydrating SPF skin tints.', 'images/aurixc/prod-cosmetics-lipstick.jpg', 4, 0, 1, 2),
(16, 'Fragrance & Body', 'cosmetics-fragrance', 'Warm amber eau de parfum crafted for lasting sillage.', 'images/aurixc/cat-cosmetics.jpg', 4, 0, 1, 3);

-- Products (20 — 5 per pillar)
INSERT OR IGNORE INTO products (id, category_id, name, slug, sku, short_description, description, gender, material, price, sale_price, stock, sizes, colors, featured_image, is_featured, is_trending, is_new_arrival, is_bestseller, is_active) VALUES
(1, 5, 'Aurixc Atelier Sand Linen Blazer', 'aurixc-atelier-sand-linen-blazer', 'AUX-FSH-101', 'Relaxed single-breasted European flax linen blazer with breathable half-lining.', 'Tailored for warm-weather sophistication, the Aurixc Atelier Sand Linen Blazer balances crisp structure with effortless drape. Features horn-effect buttons, welt pockets, and breathable viscose half-lining.', 'unisex', '100% European Flax Linen', 6800, 5490, 28, '["S","M","L","XL"]', '["Sand","Charcoal"]', 'images/aurixc/prod-fashion-blazer.jpg', 1, 1, 1, 1, 1),
(2, 6, 'Sienna Full-Grain Leather Tote', 'sienna-full-grain-leather-tote', 'AUX-FSH-102', 'Structured everyday work tote crafted from vegetable-tanned full-grain leather.', 'Designed to fit a 15-inch laptop with an interior zip divider and brass feet. The Sienna Tote develops a rich natural patina over years of daily use.', 'women', 'Full-Grain Vegetable-Tanned Leather', 7500, 6250, 19, '["One Size"]', '["Sienna","Espresso","Black"]', 'images/aurixc/prod-fashion-tote.jpg', 1, 1, 1, 1, 1),
(3, 7, 'Vero Minimalist Ivory Leather Sneakers', 'vero-minimalist-ivory-leather-sneakers', 'AUX-FSH-103', 'Low-profile Italian calfskin sneakers with cushioned OrthoLite footbed.', 'Clean tonal stitching and a durable stitched rubber cupsole make the Vero sneaker an effortless foundation for tailored or casual looks.', 'unisex', 'Full-Grain Calfskin & Natural Rubber', 5200, 4390, 34, '["40","41","42","43","44"]', '["Ivory","Stone"]', 'images/aurixc/prod-fashion-sneakers.jpg', 1, 0, 1, 0, 1),
(4, 5, 'Nordic Merino Ribbed Crewneck Knit', 'nordic-merino-ribbed-crewneck-knit', 'AUX-FSH-104', 'Fine-gauge extra-fine merino wool sweater with subtle fisherman rib.', 'Naturally thermoregulating and itch-free, knitted in a mid-weight gauge ideal for transitional layering.', 'unisex', '100% Extra-Fine Merino Wool', 3900, 3290, 24, '["S","M","L","XL"]', '["Oatmeal","Slate"]', 'images/aurixc/cat-fashion.jpg', 0, 1, 0, 0, 1),
(5, 6, 'Aurelia Heritage Crossbody Saddle Bag', 'aurelia-heritage-crossbody-saddle-bag', 'AUX-FSH-105', 'Compact curved leather saddle bag with adjustable brass buckle strap.', 'Sleek magnetic flap closure with suede-lined interior and quick-access rear slip pocket.', 'women', 'Pebbled Calfskin Leather', 4600, NULL, 4, '["One Size"]', '["Cognac","Obsidian"]', 'images/aurixc/prod-fashion-tote.jpg', 0, 0, 1, 0, 1),

(6, 8, 'AirBeats Pro ANC TWS Earbuds', 'airbeats-pro-anc-tws-earbuds', 'AUX-ELC-201', 'Hybrid active noise cancelling wireless earbuds with 36-hour battery life.', 'Engineered with 11mm dynamic titanium drivers, 42dB hybrid ANC, transparency mode, Bluetooth 5.3 multipoint, and IPX5 sweat resistance.', 'unisex', 'Matte Polycarbonate & Silicone Tips', 3200, 2490, 45, '["Standard"]', '["Matte Black","Pearl White"]', 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg', 1, 1, 1, 1, 1),
(7, 8, 'SoundPro Pulse X20 Bluetooth Speaker', 'soundpro-pulse-x20-bluetooth-speaker', 'AUX-ELC-202', '20W room-filling acoustic portable speaker with IPX7 waterproofing.', 'Dual passive bass radiators deliver crisp highs and punchy low-end for up to 18 hours per USB-C charge.', 'unisex', 'Woven Acoustic Fabric & Aluminum', 2950, 2290, 32, '["Standard"]', '["Graphite","Forest"]', 'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg', 1, 1, 0, 1, 1),
(8, 9, 'VoltSpeed 65W GaN 3-Port Charger', 'voltspeed-65w-gan-3-port-charger', 'AUX-ELC-203', 'Ultra-compact 65W Gallium Nitride wall charger for laptops, tablets, and phones.', 'Features dual USB-C PD 3.0 ports and one USB-A QC port with intelligent thermal protection.', 'unisex', 'Flame-Retardant PC & GaN Chipset', 2400, 1890, 50, '["65W 3-Port"]', '["Obsidian","Frost White"]', 'product/Chargers & Power/Chargers_Power (1).jpg', 0, 1, 1, 0, 1),
(9, 9, 'PowerMax 20000mAh PD Power Bank', 'powermax-20000mah-pd-power-bank', 'AUX-ELC-204', 'High-density 20,000mAh 22.5W fast-charging portable battery with LED display.', 'Airline-safe capacity capable of charging a smartphone 4+ times with simultaneous triple-device output.', 'unisex', 'Anodized Aluminum & ABS', 2850, 2350, 38, '["20000mAh"]', '["Space Gray","Midnight"]', 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg', 0, 0, 1, 1, 1),
(10, 10, 'MagGrip 360 Magnetic Car & Desk Mount', 'maggrip-360-magnetic-car-desk-mount', 'AUX-ELC-205', 'N52 neodymium magnetic phone mount with 360-degree CNC alloy ball joint.', 'Instant one-handed attachment for MagSafe phones or any smartphone with the included ultra-thin metal ring.', 'unisex', 'CNC Aluminum Alloy', 1450, 1150, 3, '["Standard"]', '["Titanium Gray"]', 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg', 0, 0, 0, 0, 1),

(11, 11, 'Kyoto 16-Piece Stoneware Dinnerware Set', 'kyoto-16-piece-stoneware-dinnerware-set', 'AUX-CRK-301', 'Kiln-fired matte speckled stoneware service for 4 — microwave & dishwasher safe.', 'Includes 4 dinner plates, 4 salad plates, 4 cereal bowls, and 4 mugs finished in an organic reactive satin glaze.', 'unisex', 'High-Fired Natural Stoneware', 8900, 7490, 22, '["16-Piece Set"]', '["Warm Sand","Slate Mist"]', 'images/aurixc/prod-crockery-dinnerware.jpg', 1, 1, 1, 1, 1),
(12, 12, 'Lumiere Bone China Gold-Rimmed Tea Set', 'lumiere-bone-china-gold-rimmed-tea-set', 'AUX-CRK-302', 'Fine translucent bone china teapot with 6 cups and saucers accented in 24k gold rim.', 'Crafted for ceremonial afternoon tea and refined gifting, presented in a cushioned Aurixc keepsake box.', 'unisex', 'Fine Bone China & Gold Trim', 5600, 4690, 18, '["13-Piece Set"]', '["Ivory Gold"]', 'images/aurixc/prod-crockery-teaset.jpg', 1, 1, 1, 1, 1),
(13, 13, 'Artisan Ceramic Serving Platter Trio', 'artisan-ceramic-serving-platter-trio', 'AUX-CRK-303', 'Three nested oval serving platters with raised organic rims for hosting.', 'Resistant to chipping and thermal shock, designed to transition cleanly from oven to dining table.', 'unisex', 'Hand-Glazed Ceramic', 3400, 2890, 26, '["3-Piece Trio"]', '["Chalk White","Terracotta"]', 'images/aurixc/cat-crockeries.jpg', 0, 0, 1, 0, 1),
(14, 12, 'Nordic Pour-Over Ceramic Carafe Duo', 'nordic-pour-over-ceramic-carafe-duo', 'AUX-CRK-304', 'Fluted ceramic dripper and 600ml thermal carafe for specialty filter coffee.', 'Precision spiral ribs regulate extraction speed for clean, aromatic pour-over mornings.', 'unisex', 'Matte Porcelain & Walnut Collar', 3800, 3190, 15, '["600ml Set"]', '["Matte Charcoal","Cream"]', 'images/aurixc/prod-crockery-teaset.jpg', 0, 1, 0, 0, 1),
(15, 11, 'Solstice Deep Pasta Ceramic Bowls', 'solstice-deep-pasta-ceramic-bowls', 'AUX-CRK-305', 'Set of 4 wide-rimmed deep bowls perfect for pasta, grain bowls, and curries.', 'Generous 22cm diameter with stackable foot rings and scratch-resistant glaze.', 'unisex', 'Vitrified Stoneware', 2900, NULL, 4, '["Set of 4"]', '["Linen White","Clay"]', 'images/aurixc/prod-crockery-dinnerware.jpg', 0, 0, 0, 0, 1),

(16, 14, 'Lumina Vitamin C + Ferulic Radiance Serum', 'lumina-vitamin-c-ferulic-radiance-serum', 'AUX-COS-401', '15% L-Ascorbic Acid brightening serum stabilized with Vitamin E and Ferulic Acid.', 'Dermatologist-tested formula that targets dullness, uneven tone, and environmental oxidative stress without stickiness.', 'unisex', '15% Vitamin C + Ferulic + Vitamin E (30ml)', 2850, 2350, 48, '["30ml"]', '["Clear Amber"]', 'images/aurixc/prod-cosmetics-serum.jpg', 1, 1, 1, 1, 1),
(17, 15, 'Velour Atelier Matte Lipstick Trio', 'velour-atelier-matte-lipstick-trio', 'AUX-COS-402', 'Three universally flattering cloud-matte lip shades enriched with squalane.', 'Weightless high-pigment color in Rosewood, Terracotta Nude, and Classic Crimson with 10-hour comfort wear.', 'women', 'Botanical Squalane & Shea Butter', 3400, 2790, 36, '["3 x 3.8g Trio"]', '["Signature Trio"]', 'images/aurixc/prod-cosmetics-lipstick.jpg', 1, 1, 1, 1, 1),
(18, 14, 'Botanica Ceramide Barrier Repair Cream', 'botanica-ceramide-barrier-repair-cream', 'AUX-COS-403', 'Rich yet breathable daily moisturizer with 5 essential ceramides and centella.', 'Restores compromised moisture barriers and calms redness for dewy, resilient skin.', 'unisex', 'Ceramide NP/AP/EOP + Centella (50ml)', 2600, 2190, 30, '["50ml"]', '["Fragrance-Free"]', 'images/aurixc/cat-cosmetics.jpg', 0, 1, 1, 0, 1),
(19, 16, 'Ambre Velours Eau de Parfum 100ml', 'ambre-velours-eau-de-parfum-100ml', 'AUX-COS-404', 'Warm modern fragrance blending bergamot, smoked vanilla, and white cedarwood.', 'Small-batch compounded at 20% parfum concentration for effortless day-to-evening longevity.', 'unisex', 'Eau de Parfum 100ml', 6400, 5490, 16, '["100ml"]', '["Amber Glass"]', 'images/aurixc/cat-cosmetics.jpg', 0, 1, 0, 0, 1),
(20, 15, 'Silk Glow Hydrating Skin Tint SPF30', 'silk-glow-hydrating-skin-tint-spf30', 'AUX-COS-405', 'Sheer buildable mineral skin tint with hyaluronic acid and broad-spectrum SPF 30.', 'Evens skin tone with a breathable second-skin finish that never settles into fine lines.', 'women', 'Hyaluronic Acid + Mineral Zinc (35ml)', 2350, NULL, 5, '["35ml"]', '["Light Neutral","Medium Warm","Tan Golden"]', 'images/aurixc/prod-cosmetics-serum.jpg', 0, 0, 1, 0, 1);

-- Product Images
INSERT OR IGNORE INTO product_images (id, product_id, image_path, is_primary, sort_order) VALUES
(1, 1, 'images/aurixc/prod-fashion-blazer.jpg', 1, 0),
(2, 1, 'images/aurixc/cat-fashion.jpg', 0, 1),
(3, 2, 'images/aurixc/prod-fashion-tote.jpg', 1, 0),
(4, 2, 'images/aurixc/cat-fashion.jpg', 0, 1),
(5, 3, 'images/aurixc/prod-fashion-sneakers.jpg', 1, 0),
(6, 3, 'images/aurixc/cat-fashion.jpg', 0, 1),
(7, 4, 'images/aurixc/cat-fashion.jpg', 1, 0),
(8, 5, 'images/aurixc/prod-fashion-tote.jpg', 1, 0),
(9, 6, 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg', 1, 0),
(10, 6, 'images/aurixc/cat-electronics.jpg', 0, 1),
(11, 7, 'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg', 1, 0),
(12, 7, 'images/aurixc/cat-electronics.jpg', 0, 1),
(13, 8, 'product/Chargers & Power/Chargers_Power (1).jpg', 1, 0),
(14, 9, 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg', 1, 0),
(15, 10, 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg', 1, 0),
(16, 11, 'images/aurixc/prod-crockery-dinnerware.jpg', 1, 0),
(17, 11, 'images/aurixc/cat-crockeries.jpg', 0, 1),
(18, 12, 'images/aurixc/prod-crockery-teaset.jpg', 1, 0),
(19, 12, 'images/aurixc/cat-crockeries.jpg', 0, 1),
(20, 13, 'images/aurixc/cat-crockeries.jpg', 1, 0),
(21, 14, 'images/aurixc/prod-crockery-teaset.jpg', 1, 0),
(22, 15, 'images/aurixc/prod-crockery-dinnerware.jpg', 1, 0),
(23, 16, 'images/aurixc/prod-cosmetics-serum.jpg', 1, 0),
(24, 16, 'images/aurixc/cat-cosmetics.jpg', 0, 1),
(25, 17, 'images/aurixc/prod-cosmetics-lipstick.jpg', 1, 0),
(26, 17, 'images/aurixc/cat-cosmetics.jpg', 0, 1),
(27, 18, 'images/aurixc/cat-cosmetics.jpg', 1, 0),
(28, 19, 'images/aurixc/cat-cosmetics.jpg', 1, 0),
(29, 20, 'images/aurixc/prod-cosmetics-serum.jpg', 1, 0);

-- Banners (3)
INSERT OR IGNORE INTO banners (id, title, subtitle, tag, button_text, button_url, image_path, sort_order, is_active) VALUES
(1, 'Curated Modern Living — All in One Store', 'Discover tailored fashion, precision electronics, artisanal crockeries, and botanical cosmetics delivered nationwide.', 'AURIXC 2026 COLLECTION', 'Explore Catalog', '/shop', 'images/aurixc/hero-main.jpg', 1, 1),
(2, 'Tailored Fashion & Botanical Beauty', 'Effortless silhouettes paired with clinically backed skincare and velvet lip rituals.', 'FASHION & COSMETICS', 'Shop Fashion & Beauty', '/shop?category=fashion', 'images/aurixc/hero-fashion-cosmetics.jpg', 2, 1),
(3, 'Smart Electronics & Artisanal Crockeries', 'Upgrade your workspace acoustics and dining table aesthetics with timeless objects.', 'ELECTRONICS & CROCKERIES', 'Shop Home & Tech', '/shop?category=crockeries', 'images/aurixc/hero-electronics-crockeries.jpg', 3, 1);

-- Lookbooks (2)
INSERT OR IGNORE INTO lookbooks (id, title, slug, subtitle, season, excerpt, content, image_path, gallery_images, is_featured, is_published, sort_order) VALUES
(1, 'The Modern Wardrobe & Clean Ritual Edit', 'modern-wardrobe-and-clean-ritual-edit', 'Effortless tailoring meets luminous skin', '2026 Editorial', 'A curated pairing of breathable flax linen tailoring, vegetable-tanned leather goods, and antioxidant skincare.', 'Modern dressing is about fewer, better pieces that move seamlessly from morning briefings to evening dinners. Pair the Aurixc Atelier Sand Linen Blazer with our Sienna Full-Grain Leather Tote and finish the ritual with Lumina Vitamin C Serum for an understated, luminous presence.', 'images/aurixc/hero-fashion-cosmetics.jpg', '["images/aurixc/cat-fashion.jpg","images/aurixc/cat-cosmetics.jpg"]', 1, 1, 1),
(2, 'Elevated Living: Tactile Crockeries & Acoustic Tech', 'elevated-living-crockeries-and-acoustic-tech', 'Designing calmer, smarter home spaces', 'Home & Tech Guide', 'How matte stoneware tableware and crisp wireless acoustics transform everyday routines at home.', 'Great objects earn their place on your table and desk. From the Kyoto 16-Piece Stoneware Dinnerware Set to the SoundPro Pulse X20 Speaker and VoltSpeed 65W GaN Charger, every piece in this edit blends tactile craft with dependable performance.', 'images/aurixc/hero-electronics-crockeries.jpg', '["images/aurixc/cat-crockeries.jpg","images/aurixc/cat-electronics.jpg"]', 1, 1, 2);

-- Coupons (2)
INSERT OR IGNORE INTO coupons (id, code, type, value, min_spend, max_discount, usage_limit, used_count, expires_at, is_active) VALUES
(1, 'AURIXC10', 'percent', 10, 1000, 2000, 500, 0, '2027-12-31T23:59:59Z', 1),
(2, 'WELCOME500', 'fixed', 500, 3500, NULL, 200, 0, '2027-12-31T23:59:59Z', 1);

-- Reviews (4)
INSERT OR IGNORE INTO reviews (id, product_id, user_id, reviewer_name, reviewer_email, rating, comment, is_approved) VALUES
(1, 1, 2, 'Nadia Rahman', 'nadia.rahman@example.com', 5, 'The linen weight and drape feel genuinely tailored. Wore it all day in Dhaka heat and stayed completely comfortable.', 1),
(2, 6, 2, 'Tanvir Hasan', 'tanvir.hasan@example.com', 5, 'Noise cancellation blocks out traffic cleanly and the battery easily lasts my whole work week.', 1),
(3, 11, 2, 'Farhana Kabir', 'farhana.kabir@example.com', 5, 'Packed with extraordinary care—every piece arrived spotless and the matte sand glaze looks boutique-grade.', 1),
(4, 16, 2, 'Maliha Chowdhury', 'maliha.chowdhury@example.com', 5, 'Absorbs instantly with zero stickiness. Noticed a brighter complexion within two weeks.', 1);

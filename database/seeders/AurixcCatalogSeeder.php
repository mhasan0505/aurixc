<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Lookbook;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class AurixcCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();

        // 1. Primary 4 Categories: Fashion, Electronics, Crockeries, Cosmetics
        $primaryCategories = [
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Tailored contemporary apparel, full-grain leather bags, and minimalist everyday footwear.',
                'image' => 'images/aurixc/cat-fashion.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
                'children' => [
                    [
                        'name' => 'Apparel & Outerwear',
                        'slug' => 'fashion-apparel',
                        'description' => 'Breathable linen blazers, structured coats, and elevated wardrobe staples.',
                        'image' => 'images/aurixc/prod-fashion-blazer.jpg',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Bags & Leather Goods',
                        'slug' => 'fashion-bags',
                        'description' => 'Full-grain leather totes, structured crossbodies, and minimalist wallets.',
                        'image' => 'images/aurixc/prod-fashion-tote.jpg',
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Footwear',
                        'slug' => 'fashion-footwear',
                        'description' => 'Handcrafted leather low-top sneakers and all-day comfort silhouettes.',
                        'image' => 'images/aurixc/prod-fashion-sneakers.jpg',
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Precision wireless audio, high-efficiency GaN chargers, portable power banks, and smart accessories.',
                'image' => 'images/aurixc/cat-electronics.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
                'children' => [
                    [
                        'name' => 'Audio & Earphones',
                        'slug' => 'electronics-audio',
                        'description' => 'Active Noise Cancelling TWS earbuds, studio headphones, and Bluetooth speakers.',
                        'image' => 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Chargers & Power',
                        'slug' => 'electronics-power',
                        'description' => '65W GaN fast chargers, PD power banks, and braided charging cables.',
                        'image' => 'product/Chargers & Power/Chargers_Power (1).jpg',
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Smart Accessories',
                        'slug' => 'electronics-accessories',
                        'description' => 'Magnetic car mounts, ergonomic desk stands, and high-speed storage.',
                        'image' => 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Crockeries',
                'slug' => 'crockeries',
                'description' => 'Handcrafted speckled stoneware dinnerware, gold-rimmed bone china tea sets, and modern tableware.',
                'image' => 'images/aurixc/cat-crockeries.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
                'children' => [
                    [
                        'name' => 'Dinnerware Sets',
                        'slug' => 'crockeries-dinnerware',
                        'description' => 'Artisanal stoneware dinner plates, salad bowls, and complete dining sets.',
                        'image' => 'images/aurixc/prod-crockery-dinnerware.jpg',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Tea & Coffee Sets',
                        'slug' => 'crockeries-tea-coffee',
                        'description' => 'Fine bone china teapots, espresso cups, and handcrafted pour-over vessels.',
                        'image' => 'images/aurixc/prod-crockery-teaset.jpg',
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Serving & Tableware',
                        'slug' => 'crockeries-serving',
                        'description' => 'Serving platters, ceramic carafes, and dining table essentials.',
                        'image' => 'images/aurixc/cat-crockeries.jpg',
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Cosmetics',
                'slug' => 'cosmetics',
                'description' => 'Botanical brightening serums, velvet matte lip colors, and clean luxury beauty essentials.',
                'image' => 'images/aurixc/cat-cosmetics.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
                'children' => [
                    [
                        'name' => 'Skincare & Serums',
                        'slug' => 'cosmetics-skincare',
                        'description' => 'Vitamin C brightening serums, barrier-repair moisturizers, and cleansers.',
                        'image' => 'images/aurixc/prod-cosmetics-serum.jpg',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Makeup & Lip Care',
                        'slug' => 'cosmetics-makeup',
                        'description' => 'Velvet matte lipsticks, satin foundations, and long-wear pigments.',
                        'image' => 'images/aurixc/prod-cosmetics-lipstick.jpg',
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Fragrance & Body',
                        'slug' => 'cosmetics-fragrance',
                        'description' => 'Signature Eau de Parfum blends and nourishing botanical body oils.',
                        'image' => 'images/aurixc/cat-cosmetics.jpg',
                        'sort_order' => 3,
                    ],
                ],
            ],
        ];

        $categoryMap = [];
        $activeSlugs = [];

        foreach ($primaryCategories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['parent_id' => null])
            );
            $categoryMap[$parent->slug] = $parent;
            $activeSlugs[] = $parent->slug;

            foreach ($children as $childData) {
                $child = Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    array_merge($childData, [
                        'parent_id' => $parent->id,
                        'is_featured' => false,
                        'is_active' => true,
                    ])
                );
                $categoryMap[$child->slug] = $child;
                $activeSlugs[] = $child->slug;
            }
        }

        // Deactivate legacy categories outside Aurixc's 4-pillar catalog
        Category::whereNotIn('slug', $activeSlugs)->update([
            'is_active' => false,
            'is_featured' => false,
        ]);

        // 2. Curated Multi-Category Products (20 products — 5 per main category)
        $products = [
            // ================= FASHION =================
            [
                'category_slug' => 'fashion-apparel',
                'name' => 'Aurixc Atelier Sand Linen Tailored Blazer',
                'slug' => 'aurixc-atelier-sand-linen-blazer',
                'sku' => 'AUX-FSH-101',
                'price' => 6800.00,
                'sale_price' => 5490.00,
                'stock' => 28,
                'gender' => 'unisex',
                'short_description' => 'Relaxed single-breasted European flax linen blazer with breathable half-canvas structure.',
                'description' => "Crafted from 100% mid-weight Belgian linen, the Aurixc Atelier Sand Blazer balances crisp architectural tailoring with effortless breathability.\n\nDetails:\n- Softly structured shoulders with notched lapel\n- Natural horn buttons and breathable cupro lining\n- Dual welt pockets and interior chest pocket\n- Pre-washed for a refined, lived-in drape",
                'material' => '100% Belgian Flax Linen',
                'fabric_details' => '240 GSM Breathable Weave • Dry Clean Recommended',
                'care_instructions' => 'Dry clean or cold gentle steam to preserve lapel structure.',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Sand Beige', 'Charcoal Slate', 'Warm Ivory'],
                'featured_image' => 'images/aurixc/prod-fashion-blazer.jpg',
                'images' => ['images/aurixc/prod-fashion-blazer.jpg', 'images/aurixc/cat-fashion.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'fashion-bags',
                'name' => 'Sienna Full-Grain Leather Structured Tote',
                'slug' => 'sienna-full-grain-leather-tote',
                'sku' => 'AUX-FSH-102',
                'price' => 7500.00,
                'sale_price' => 6250.00,
                'stock' => 19,
                'gender' => 'women',
                'short_description' => 'Hand-stitched cognac leather work-to-weekend tote with padded 14" laptop sleeve.',
                'description' => "Designed for modern commutes and weekend escapes, the Sienna Tote is cut from vegetable-tanned full-grain leather that develops a rich patina over time.\n\nDetails:\n- Fits up to a 14-inch laptop with magnetic bridge closure\n- Brushed light-gold hardware and protective base studs\n- Interior zipped organizer and two slip pockets",
                'material' => 'Vegetable-Tanned Full-Grain Leather',
                'fabric_details' => 'Cotton Twill Interior • Brushed Brass Hardware',
                'care_instructions' => 'Wipe with a soft dry cloth and condition every 6 months.',
                'sizes' => ['One Size (14" Laptop)'],
                'colors' => ['Cognac Tan', 'Espresso Brown', 'Onyx Black'],
                'featured_image' => 'images/aurixc/prod-fashion-tote.jpg',
                'images' => ['images/aurixc/prod-fashion-tote.jpg', 'images/aurixc/cat-fashion.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'fashion-footwear',
                'name' => 'Vero Minimalist Ivory Leather Sneakers',
                'slug' => 'vero-minimalist-ivory-leather-sneakers',
                'sku' => 'AUX-FSH-103',
                'price' => 5200.00,
                'sale_price' => 4390.00,
                'stock' => 34,
                'gender' => 'unisex',
                'short_description' => 'Low-profile Italian calfskin court sneakers with cushioned OrthoLite footbed.',
                'description' => "Clean court geometry meets all-day cushioning. The Vero Sneaker pairs supple ivory leather with a stitched tonal rubber cupsole for effortless versatility.\n\nDetails:\n- Supple full-grain leather upper and breathable leather lining\n- Side-stitched durable rubber cupsole\n- Waxed cotton laces with spare pair included",
                'material' => 'Full-Grain Calfskin Leather',
                'fabric_details' => 'Stitched Natural Rubber Cupsole',
                'care_instructions' => 'Clean with damp cloth and mild leather soap.',
                'sizes' => ['39', '40', '41', '42', '43', '44'],
                'colors' => ['Chalk Ivory', 'Pure White', 'Stone Grey'],
                'featured_image' => 'images/aurixc/prod-fashion-sneakers.jpg',
                'images' => ['images/aurixc/prod-fashion-sneakers.jpg', 'images/aurixc/cat-fashion.jpg'],
                'is_featured' => true,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'fashion-apparel',
                'name' => 'Nordic Merino Ribbed Crewneck Knit',
                'slug' => 'nordic-merino-ribbed-crewneck-knit',
                'sku' => 'AUX-FSH-104',
                'price' => 3900.00,
                'sale_price' => 3290.00,
                'stock' => 24,
                'gender' => 'unisex',
                'short_description' => 'Fine-gauge extra-soft merino blend sweater engineered for breathable layering.',
                'description' => 'Knitted from ultra-fine merino wool blended with organic cotton for lightweight warmth without bulk. Features subtle ribbed cuffs and a clean modern neckline.',
                'material' => '70% Extra-Fine Merino Wool, 30% Organic Cotton',
                'fabric_details' => '12-Gauge Fine Knit',
                'care_instructions' => 'Cold hand wash and dry flat.',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Oatmeal', 'Deep Navy', 'Forest Olive'],
                'featured_image' => 'images/aurixc/cat-fashion.jpg',
                'images' => ['images/aurixc/cat-fashion.jpg', 'images/aurixc/prod-fashion-blazer.jpg'],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'fashion-bags',
                'name' => 'Aurelia Heritage Crossbody Saddle Bag',
                'slug' => 'aurelia-heritage-crossbody-saddle-bag',
                'sku' => 'AUX-FSH-105',
                'price' => 4600.00,
                'sale_price' => null,
                'stock' => 4,
                'gender' => 'women',
                'short_description' => 'Compact architectural crossbody with adjustable strap and magnetic flap.',
                'description' => 'Sculpted for effortless evening-to-day wear, the Aurelia Saddle Bag holds your smartphone, cardholder, and daily cosmetics in a sleek curved silhouette.',
                'material' => 'Pebbled Calf Leather',
                'fabric_details' => 'Suede Lining • Gold-Plated Clasp',
                'care_instructions' => 'Store in included cotton dust bag when not in use.',
                'sizes' => ['Compact'],
                'colors' => ['Warm Saddle', 'Jet Black'],
                'featured_image' => 'images/aurixc/prod-fashion-tote.jpg',
                'images' => ['images/aurixc/prod-fashion-tote.jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],

            // ================= ELECTRONICS =================
            [
                'category_slug' => 'electronics-audio',
                'name' => 'AirBeats Pro ANC True Wireless Earbuds',
                'slug' => 'airbeats-pro-anc-tws-earbuds',
                'sku' => 'AUX-ELC-201',
                'price' => 3200.00,
                'sale_price' => 2490.00,
                'stock' => 45,
                'gender' => 'unisex',
                'short_description' => 'Active Noise Cancellation (-35dB), Quad-Mic ENC clarity, and 36-hour battery.',
                'description' => "Block out ambient noise and enjoy studio-tuned acoustic precision with the AirBeats Pro ANC. Powered by 13mm titanium drivers and Bluetooth 5.3.\n\nHighlights:\n- Hybrid Active Noise Cancellation + Transparency Mode\n- 45ms low-latency audio sync\n- Wireless charging case with USB-C fast top-up",
                'material' => 'Matte Polycarbonate & Silicone Tips',
                'fabric_details' => '12 Months Official Brand Warranty',
                'care_instructions' => 'IPX5 Sweat & Splash Resistant. Keep charging pins dry.',
                'sizes' => ['Standard Edition'],
                'colors' => ['Obsidian Black', 'Ceramic White'],
                'featured_image' => 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                'images' => [
                    'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                    'images/aurixc/cat-electronics.jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'electronics-audio',
                'name' => 'SoundPro Pulse X20 Portable Bluetooth Speaker',
                'slug' => 'soundpro-pulse-x20-bluetooth-speaker',
                'sku' => 'AUX-ELC-202',
                'price' => 2950.00,
                'sale_price' => 2290.00,
                'stock' => 32,
                'gender' => 'unisex',
                'short_description' => '20W 360-degree stereo speaker with dual bass radiators and IPX7 waterproofing.',
                'description' => 'Engineered for rich indoor acoustics and outdoor resilience, the SoundPro Pulse X20 delivers 18 hours of uninterrupted playback with TWS stereo pairing.',
                'material' => 'Acoustic Woven Mesh & Shock-Resistant Polymer',
                'fabric_details' => '6 Months Replacement Warranty',
                'care_instructions' => 'Keep USB-C port flap sealed near water.',
                'sizes' => ['20W Stereo'],
                'colors' => ['Midnight Black', 'Ocean Slate'],
                'featured_image' => 'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg',
                'images' => [
                    'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg',
                    'images/aurixc/cat-electronics.jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => false,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'electronics-power',
                'name' => 'VoltSpeed 65W GaN 3-Port Fast Wall Charger',
                'slug' => 'voltspeed-65w-gan-3-port-charger',
                'sku' => 'AUX-ELC-203',
                'price' => 2400.00,
                'sale_price' => 1890.00,
                'stock' => 50,
                'gender' => 'unisex',
                'short_description' => 'Ultra-compact Gallium Nitride PD 3.0 charger for laptops, tablets, and smartphones.',
                'description' => 'Power your MacBook, tablet, and smartphone simultaneously from a single pocket-sized brick. Built with intelligent thermal monitoring and surge protection.',
                'material' => 'Flame-Retardant Matte PC',
                'fabric_details' => '2x USB-C PD + 1x USB-A QC 3.0 • 12 Months Warranty',
                'care_instructions' => 'Use certified 100W E-Marker cables for full 65W output.',
                'sizes' => ['65W 3-Port'],
                'colors' => ['Graphite Black', 'Glacier White'],
                'featured_image' => 'product/Chargers & Power/Chargers_Power (1).jpg',
                'images' => ['product/Chargers & Power/Chargers_Power (1).jpg'],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'electronics-power',
                'name' => 'PowerMax 20000mAh 22.5W PD Digital Power Bank',
                'slug' => 'powermax-20000mah-pd-power-bank',
                'sku' => 'AUX-ELC-204',
                'price' => 2850.00,
                'sale_price' => 2350.00,
                'stock' => 38,
                'gender' => 'unisex',
                'short_description' => 'Airline-safe 20000mAh lithium-polymer battery with smart LED percentage readout.',
                'description' => 'Charge your smartphone up to 4 times on a single trip. Features bidirectional USB-C Power Delivery and multi-layer short-circuit protection.',
                'material' => 'Anodized Texture ABS Alloy',
                'fabric_details' => '20000mAh • 22.5W Fast Output • LED Display',
                'care_instructions' => 'Recharge at least once every 3 months for battery longevity.',
                'sizes' => ['20000mAh'],
                'colors' => ['Matte Black', 'Titanium Silver'],
                'featured_image' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg',
                'images' => ['product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'electronics-accessories',
                'name' => 'MagGrip 360 Magnetic Aluminum Car & Desk Mount',
                'slug' => 'maggrip-360-magnetic-car-desk-mount',
                'sku' => 'AUX-ELC-205',
                'price' => 1450.00,
                'sale_price' => 1150.00,
                'stock' => 3,
                'gender' => 'unisex',
                'short_description' => 'N52 neodymium magnetic mount with 360-degree CNC-machined ball joint.',
                'description' => 'Engineered for zero wobble even on rough roads. Compatible natively with MagSafe devices and includes two ultra-thin magnetic rings for any smartphone.',
                'material' => 'CNC Anodized Aluminum & Soft Silicone Pad',
                'fabric_details' => 'N52 Strong Magnet Array • 360° Swivel',
                'care_instructions' => 'Clean mounting surface thoroughly before installation.',
                'sizes' => ['Universal Fit'],
                'colors' => ['Space Grey', 'Matte Black'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                'images' => ['product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],

            // ================= CROCKERIES =================
            [
                'category_slug' => 'crockeries-dinnerware',
                'name' => 'Kyoto 16-Piece Speckled Stoneware Dinnerware Set',
                'slug' => 'kyoto-16-piece-stoneware-dinnerware-set',
                'sku' => 'AUX-CRK-301',
                'price' => 8900.00,
                'sale_price' => 7490.00,
                'stock' => 22,
                'gender' => 'unisex',
                'short_description' => 'Service for 4 in kiln-fired matte ivory stoneware with organic terracotta rims.',
                'description' => "Elevate everyday dining with the Kyoto 16-Piece Stoneware Set. Each piece is kiln-fired at 1280°C for chip resistance and finished with a tactile matte reactive glaze.\n\nIncludes:\n- 4 Dinner Plates (10.5\")\n- 4 Salad / Dessert Plates (8.2\")\n- 4 Deep Soup & Pasta Bowls\n- 4 Ergonomic 350ml Stoneware Mugs",
                'material' => 'High-Fired Lead-Free Stoneware Ceramic',
                'fabric_details' => 'Microwave, Oven (220°C) & Dishwasher Safe',
                'care_instructions' => 'Dishwasher safe; avoid thermal shock from freezer directly to hot oven.',
                'sizes' => ['16-Piece (Service for 4)', '32-Piece (Service for 8)'],
                'colors' => ['Speckled Ivory', 'Sage Mist', 'Charcoal Clay'],
                'featured_image' => 'images/aurixc/prod-crockery-dinnerware.jpg',
                'images' => ['images/aurixc/prod-crockery-dinnerware.jpg', 'images/aurixc/cat-crockeries.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'crockeries-tea-coffee',
                'name' => 'Lumiere Bone China Gold-Rimmed Tea Set (6-Piece)',
                'slug' => 'lumiere-bone-china-gold-rimmed-tea-set',
                'sku' => 'AUX-CRK-302',
                'price' => 5600.00,
                'sale_price' => 4690.00,
                'stock' => 18,
                'gender' => 'unisex',
                'short_description' => 'Fine translucent bone china teapot with matching teacups and saucers trimmed in 24k gold.',
                'description' => "Host refined afternoon teas with the Lumiere Bone China Set. Lightweight yet remarkably durable, featuring hand-painted gold trim and an integrated stainless steel tea infuser.\n\nIncludes:\n- 1x 900ml Bone China Teapot with lid\n- 2x 220ml Teacups & Saucers\n- Presentation gift box",
                'material' => 'Fine Bone China with 24k Gold Trim',
                'fabric_details' => 'Lead-Free Glaze • Gift Box Included',
                'care_instructions' => 'Hand wash gently to protect gold rim finish. Do not microwave.',
                'sizes' => ['6-Piece Set (For 2)', '14-Piece Set (For 6)'],
                'colors' => ['Porcelain White & Gold', 'Blush Ivory & Gold'],
                'featured_image' => 'images/aurixc/prod-crockery-teaset.jpg',
                'images' => ['images/aurixc/prod-crockery-teaset.jpg', 'images/aurixc/cat-crockeries.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'crockeries-serving',
                'name' => 'Artisan Ceramic Serving Platter & Dipping Trio',
                'slug' => 'artisan-ceramic-serving-platter-trio',
                'sku' => 'AUX-CRK-303',
                'price' => 3400.00,
                'sale_price' => 2890.00,
                'stock' => 26,
                'gender' => 'unisex',
                'short_description' => 'Sculptural oval stoneware platter paired with three matching condiment ramekins.',
                'description' => 'Crafted for effortless hosting, this organic-edged stoneware platter pairs beautifully with artisanal appetizers, mezze spreads, and dessert presentations.',
                'material' => 'Matte Glazed Stoneware',
                'fabric_details' => 'Dishwasher & Microwave Safe',
                'care_instructions' => 'Dishwasher safe; use soft sponge for stubborn stains.',
                'sizes' => ['4-Piece Platter Set'],
                'colors' => ['Warm Linen', 'Eucalyptus Sage'],
                'featured_image' => 'images/aurixc/cat-crockeries.jpg',
                'images' => ['images/aurixc/cat-crockeries.jpg', 'images/aurixc/prod-crockery-dinnerware.jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'crockeries-tea-coffee',
                'name' => 'Nordic Pour-Over Ceramic Carafe & Espresso Duo',
                'slug' => 'nordic-pour-over-ceramic-carafe-duo',
                'sku' => 'AUX-CRK-304',
                'price' => 3800.00,
                'sale_price' => 3190.00,
                'stock' => 15,
                'gender' => 'unisex',
                'short_description' => 'Hand-thrown stoneware coffee dripper, 600ml server, and two double-walled ceramic cups.',
                'description' => 'Designed for specialty coffee rituals, the matte ribbed dripper promotes even extraction while keeping your brew warm from first pour to last sip.',
                'material' => 'High-Fired Ceramic Stoneware',
                'fabric_details' => 'Compatible with V60 02 Filters',
                'care_instructions' => 'Dishwasher safe.',
                'sizes' => ['4-Piece Coffee Set'],
                'colors' => ['Matte Sand', 'Slate Ash'],
                'featured_image' => 'images/aurixc/prod-crockery-teaset.jpg',
                'images' => ['images/aurixc/prod-crockery-teaset.jpg'],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'crockeries-dinnerware',
                'name' => 'Solstice Deep Pasta & Ramen Ceramic Bowls (Set of 4)',
                'slug' => 'solstice-deep-pasta-ceramic-bowls',
                'sku' => 'AUX-CRK-305',
                'price' => 2900.00,
                'sale_price' => null,
                'stock' => 4,
                'gender' => 'unisex',
                'short_description' => 'Wide-rimmed 900ml stoneware bowls ideal for pasta, grain bowls, and hearty broths.',
                'description' => 'Stackable, scratch-resistant ceramic bowls featuring a silky satin interior and tactile raw-clay foot ring.',
                'material' => 'Lead-Free Stoneware',
                'fabric_details' => 'Set of 4 • 900ml Capacity Each',
                'care_instructions' => 'Microwave and dishwasher safe.',
                'sizes' => ['Set of 4'],
                'colors' => ['Ivory Speckle', 'Terracotta'],
                'featured_image' => 'images/aurixc/prod-crockery-dinnerware.jpg',
                'images' => ['images/aurixc/prod-crockery-dinnerware.jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],

            // ================= COSMETICS =================
            [
                'category_slug' => 'cosmetics-skincare',
                'name' => 'Lumina 15% Vitamin C + Ferulic Radiance Serum',
                'slug' => 'lumina-vitamin-c-ferulic-radiance-serum',
                'sku' => 'AUX-COS-401',
                'price' => 2850.00,
                'sale_price' => 2350.00,
                'stock' => 48,
                'gender' => 'unisex',
                'short_description' => 'Dermatologist-tested brightening antioxidant serum in UV-protective amber glass.',
                'description' => "Formulated with stabilized 15% L-Ascorbic Acid, Vitamin E, and Ferulic Acid, Lumina Radiance Serum visibly brightens dull skin, softens dark spots, and defends against daily environmental stress.\n\nKey Actives:\n- 15% Stabilized Vitamin C for even skin tone\n- 1% Vitamin E + 0.5% Ferulic Acid antioxidant complex\n- Fragrance-free, paraben-free, vegan & cruelty-free",
                'material' => '30ml UV-Protective Amber Glass Dropper',
                'fabric_details' => 'Dermatologically Tested • All Skin Types',
                'care_instructions' => 'Apply 3–4 drops every morning before sunscreen. Store in a cool, dark place.',
                'sizes' => ['30ml', '50ml Value Size'],
                'colors' => ['Original Formula'],
                'featured_image' => 'images/aurixc/prod-cosmetics-serum.jpg',
                'images' => ['images/aurixc/prod-cosmetics-serum.jpg', 'images/aurixc/cat-cosmetics.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'cosmetics-makeup',
                'name' => 'Velour Atelier Matte Lipstick Trio Collection',
                'slug' => 'velour-atelier-matte-lipstick-trio',
                'sku' => 'AUX-COS-402',
                'price' => 3400.00,
                'sale_price' => 2790.00,
                'stock' => 36,
                'gender' => 'women',
                'short_description' => 'Weightless, hyaluronic-infused velvet matte lipsticks in Rosewood, Terracotta, and Ruby.',
                'description' => "High-impact single-swipe pigment without the dryness. Enriched with botanical squalane and hyaluronic microspheres for 10-hour featherlight comfort.\n\nShades Included:\n- 01 Velvet Rosewood (Everyday Nude Rose)\n- 02 Spiced Terracotta (Warm Autumn Brick)\n- 03 Atelier Ruby (Classic Blue-Toned Red)",
                'material' => 'Magnetic Brushed-Gold & Matte Case (3 × 3.8g)',
                'fabric_details' => 'Cruelty-Free • Paraben-Free • Hydrating Matte',
                'care_instructions' => 'Keep tightly capped away from direct heat.',
                'sizes' => ['Full Trio (3 × 3.8g)', 'Single Shade (3.8g)'],
                'colors' => ['Trio Gift Set', 'Rosewood', 'Terracotta', 'Atelier Ruby'],
                'featured_image' => 'images/aurixc/prod-cosmetics-lipstick.jpg',
                'images' => ['images/aurixc/prod-cosmetics-lipstick.jpg', 'images/aurixc/cat-cosmetics.jpg'],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'cosmetics-skincare',
                'name' => 'Botanica Ceramide Barrier Repair Night Cream',
                'slug' => 'botanica-ceramide-barrier-repair-cream',
                'sku' => 'AUX-COS-403',
                'price' => 2600.00,
                'sale_price' => 2190.00,
                'stock' => 30,
                'gender' => 'unisex',
                'short_description' => 'Rich whipped moisturizer with 5 essential ceramides, niacinamide, and squalane.',
                'description' => 'Replenishes moisture overnight and calms sensitized skin barriers with a cloud-like, non-comedogenic finish.',
                'material' => '50ml Frosted Glass Jar',
                'fabric_details' => 'Fragrance-Free • Safe for Sensitive Skin',
                'care_instructions' => 'Massage gently onto clean face and neck morning and night.',
                'sizes' => ['50ml'],
                'colors' => ['Unscented'],
                'featured_image' => 'images/aurixc/cat-cosmetics.jpg',
                'images' => ['images/aurixc/cat-cosmetics.jpg', 'images/aurixc/prod-cosmetics-serum.jpg'],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'cosmetics-fragrance',
                'name' => 'Ambre Velours Eau de Parfum (100ml)',
                'slug' => 'ambre-velours-eau-de-parfum-100ml',
                'sku' => 'AUX-COS-404',
                'price' => 6400.00,
                'sale_price' => 5490.00,
                'stock' => 16,
                'gender' => 'unisex',
                'short_description' => 'Warm modern fragrance blending Calabrian bergamot, smoked cedarwood, and amber.',
                'description' => 'Long-lasting unisex Eau de Parfum crafted with 22% French perfume oil concentration for an unforgettable warm trail.',
                'material' => '100ml Heavy Glass Flacon',
                'fabric_details' => '22% Extrait-Grade EDP • 8–10 Hour Longevity',
                'care_instructions' => 'Spritz on pulse points; store out of direct sunlight.',
                'sizes' => ['50ml', '100ml'],
                'colors' => ['Ambre Velours'],
                'featured_image' => 'images/aurixc/cat-cosmetics.jpg',
                'images' => ['images/aurixc/cat-cosmetics.jpg'],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'cosmetics-makeup',
                'name' => 'Silk Glow Hydrating Skin Tint SPF 30',
                'slug' => 'silk-glow-hydrating-skin-tint-spf30',
                'sku' => 'AUX-COS-405',
                'price' => 2350.00,
                'sale_price' => null,
                'stock' => 5,
                'gender' => 'women',
                'short_description' => 'Breathable sheer-to-medium skin tint with mineral SPF 30 and luminous finish.',
                'description' => 'Blurs pores and evens redness while delivering broad-spectrum daily UV protection and 12-hour hydration.',
                'material' => '35ml Pump Bottle',
                'fabric_details' => 'Non-Comedogenic • Mineral Broad-Spectrum SPF 30',
                'care_instructions' => 'Shake well before use and blend with fingertips or brush.',
                'sizes' => ['35ml'],
                'colors' => ['Ivory 01', 'Warm Sand 02', 'Golden Honey 03', 'Rich Espresso 04'],
                'featured_image' => 'images/aurixc/prod-cosmetics-serum.jpg',
                'images' => ['images/aurixc/prod-cosmetics-serum.jpg'],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
        ];

        $seededProductIds = [];
        foreach ($products as $pData) {
            $category = $categoryMap[$pData['category_slug']] ?? null;
            if (! $category) {
                continue;
            }

            $images = $pData['images'] ?? [];
            unset($pData['category_slug'], $pData['images']);

            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                array_merge($pData, [
                    'category_id' => $category->id,
                    'title' => $pData['name'],
                    'is_active' => true,
                ])
            );

            $seededProductIds[] = $product->id;

            // Sync gallery images cleanly
            $product->images()->delete();
            foreach ($images as $idx => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'is_primary' => $idx === 0,
                    'sort_order' => $idx,
                ]);
            }
        }

        // Deactivate legacy products not belonging to Aurixc catalog
        Product::whereNotIn('id', $seededProductIds)->update([
            'is_active' => false,
            'is_featured' => false,
            'is_new_arrival' => false,
        ]);

        // 3. Hero Banners (3 Modern Editorial Slides)
        Banner::query()->delete();
        $banners = [
            [
                'title' => 'Curated Modern Living — All in One Store',
                'subtitle' => 'Explore Fashion, Precision Electronics, Artisan Crockeries & Clean Cosmetics.',
                'tag' => 'AURIXC 2026 COLLECTION',
                'button_text' => 'Explore Catalog',
                'button_url' => '/shop',
                'image_path' => 'images/aurixc/hero-main.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Tailored Fashion & Botanical Beauty',
                'subtitle' => 'Belgian linen tailoring, full-grain leather, and dermatologist-backed skincare.',
                'tag' => 'FASHION & COSMETICS',
                'button_text' => 'Shop Fashion & Beauty',
                'button_url' => '/shop?category=fashion',
                'image_path' => 'images/aurixc/hero-fashion-cosmetics.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Smart Electronics & Artisanal Crockeries',
                'subtitle' => 'Upgrade your workspace audio and elevate your dining table with kiln-fired stoneware.',
                'tag' => 'ELECTRONICS & CROCKERIES',
                'button_text' => 'Shop Home & Tech',
                'button_url' => '/shop?category=crockeries',
                'image_path' => 'images/aurixc/hero-electronics-crockeries.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }

        // 4. Editorial Lookbooks / Curated Guides
        Lookbook::query()->delete();
        $lookbooks = [
            [
                'title' => 'The Modern Wardrobe & Clean Ritual Edit',
                'slug' => 'modern-wardrobe-and-clean-ritual-edit',
                'subtitle' => 'How to pair breathable tailoring with a streamlined morning skincare routine.',
                'season' => '2026 Editorial',
                'excerpt' => 'Discover our editors’ picks across Belgian linen tailoring, full-grain leather totes, and antioxidant-rich botanical serums.',
                'description' => "Modern luxury is defined by intention: fewer, better pieces that move effortlessly from morning meetings to evening gatherings.\n\nPair the Aurixc Atelier Sand Linen Blazer with structured cognac leather and finish your morning ritual with Lumina 15% Vitamin C Serum for all-day radiance.",
                'cover_image' => 'images/aurixc/hero-fashion-cosmetics.jpg',
                'image_path' => 'images/aurixc/hero-fashion-cosmetics.jpg',
                'gallery_images' => [
                    'images/aurixc/cat-fashion.jpg',
                    'images/aurixc/cat-cosmetics.jpg',
                ],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Elevated Living: Tactile Crockeries & Acoustic Tech',
                'slug' => 'elevated-living-crockeries-and-acoustic-tech',
                'subtitle' => 'Designing a calm, functional home with kiln-fired ceramics and studio wireless sound.',
                'season' => 'Home & Tech Guide',
                'excerpt' => 'From 16-piece speckled stoneware dining sets to ANC earbuds and 65W GaN chargers, explore essentials engineered to last.',
                'description' => 'Your surroundings shape how you work and unwind. Combine the tactile warmth of Kyoto Stoneware Dinnerware and Lumiere Bone China with seamless wireless audio and clutter-free GaN charging.',
                'cover_image' => 'images/aurixc/hero-electronics-crockeries.jpg',
                'image_path' => 'images/aurixc/hero-electronics-crockeries.jpg',
                'gallery_images' => [
                    'images/aurixc/cat-crockeries.jpg',
                    'images/aurixc/cat-electronics.jpg',
                ],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($lookbooks as $lb) {
            Lookbook::create($lb);
        }

        // 5. Coupons
        Coupon::updateOrCreate(
            ['code' => 'AURIXC10'],
            [
                'type' => 'percent',
                'value' => 10,
                'min_spend' => 1000,
                'max_discount' => 2000,
                'usage_limit' => 500,
                'max_uses' => 500,
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'WELCOME500'],
            [
                'type' => 'fixed',
                'value' => 500,
                'min_spend' => 3500,
                'usage_limit' => 200,
                'max_uses' => 200,
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ]
        );

        // 6. Verified Customer Reviews
        $reviewSamples = [
            'aurixc-atelier-sand-linen-blazer' => ['Nadia Rahman', 5, 'Tailoring feels genuinely boutique-grade and the Belgian linen drapes beautifully in warm weather.'],
            'airbeats-pro-anc-tws-earbuds' => ['Tanvir Hasan', 5, 'Crisp audio separation and the noise cancellation completely quiets my commute.'],
            'kyoto-16-piece-stoneware-dinnerware-set' => ['Farhana Kabir', 5, 'The speckled matte finish looks stunning on our dining table and survived dishwasher cycles flawlessly.'],
            'lumina-vitamin-c-ferulic-radiance-serum' => ['Maliha Chowdhury', 5, 'Absorbs instantly with zero stickiness. Noticed visibly brighter skin within two weeks.'],
        ];

        foreach ($reviewSamples as $slug => [$name, $rating, $comment]) {
            $product = Product::where('slug', $slug)->first();
            if ($product && ! Review::where('product_id', $product->id)->where('reviewer_name', $name)->exists()) {
                Review::create([
                    'product_id' => $product->id,
                    'user_id' => $customer?->id,
                    'reviewer_name' => $name,
                    'customer_name' => $name,
                    'reviewer_email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
                    'customer_email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
                    'rating' => $rating,
                    'review' => $comment,
                    'comment' => $comment,
                    'is_approved' => true,
                ]);
            }
        }
    }
}

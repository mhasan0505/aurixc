<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();

        // 1. Remove legacy clothing categories and products
        $legacyCategorySlugs = [
            'luxury-panjabi',
            'womens-pret',
            'bespoke-suits',
            'formal-shirts',
            'accessories',
            'three-piece-collection',
            'two-piece-suits',
            'kurtis-and-tunics',
            'readymade-khaddar-suits',
            'festive-party-wear',
            'casual-cotton-lawn',
        ];

        $legacyCategoryIds = Category::whereIn('slug', $legacyCategorySlugs)->pluck('id');

        if ($legacyCategoryIds->isNotEmpty()) {
            // Delete legacy products and images
            $legacyProductIds = Product::whereIn('category_id', $legacyCategoryIds)->pluck('id');
            ProductImage::whereIn('product_id', $legacyProductIds)->delete();
            Review::whereIn('product_id', $legacyProductIds)->delete();
            Product::whereIn('id', $legacyProductIds)->delete();
            Category::whereIn('id', $legacyCategoryIds)->delete();
        }

        // Also remove any older mock products that do not match the telecom catalog
        Product::where('slug', 'like', 'the-imperial%')
            ->orWhere('slug', 'like', 'ivory-gold%')
            ->orWhere('slug', 'like', 'crimson-regal%')
            ->orWhere('slug', 'like', 'sartorial-%')
            ->orWhere('slug', 'like', 'etoile-%')
            ->orWhere('slug', 'like', 'giza-87%')
            ->delete();

        // 2. Full Category & Subcategory Catalog Structure
        $catalogConfig = [
            'Audio & Earphones' => [
                'slug' => 'audio-and-earphones',
                'sort_order' => 1,
                'desc' => 'True Wireless Earbuds (TWS), high-bass Bluetooth speakers, ANC neckbands, and low-latency gaming earphones.',
                'cover' => 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                'subcategories' => [
                    'Bluetooth Speakers' => [
                        'slug' => 'bluetooth-speakers',
                        'sku_prefix' => 'SPK',
                        'sort_order' => 1,
                        'desc' => 'Portable wireless Bluetooth speakers with rich acoustic bass, waterproof casing, and long battery life.',
                        'brands' => ['SoundPro', 'JBL Compatible', 'Havit', 'Remax', 'Joyroom', 'A4Tech'],
                        'base_name' => 'Portable Wireless Bluetooth Speaker',
                        'price_min' => 1250, 'price_max' => 4800,
                        'sizes' => ['Standard 10W', 'Pro 20W', 'Max 30W'],
                        'colors' => ['Midnight Black', 'Ocean Blue', 'Military Green', 'Charcoal Gray'],
                        'warranty' => '6 Months Official Brand Replacement Warranty',
                    ],
                    'Gaming Earphones' => [
                        'slug' => 'gaming-earphones',
                        'sku_prefix' => 'GAM',
                        'sort_order' => 2,
                        'desc' => 'Ultra low-latency gaming earphones with detachable boom mic, 360 spatial sound, and L-plug design.',
                        'brands' => ['HyperStrike', 'Plextone', 'Havit', 'Fantech', 'Bloody'],
                        'base_name' => 'Low-Latency Gaming Earphones with Mic',
                        'price_min' => 550, 'price_max' => 2250,
                        'sizes' => ['Standard 3.5mm Jack', 'Type-C Digital'],
                        'colors' => ['Gunmetal Black', 'Esports Red', 'Cyber Yellow'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'Neckband' => [
                        'slug' => 'neckband',
                        'sku_prefix' => 'NCK',
                        'sort_order' => 3,
                        'desc' => 'Magnetic collar Bluetooth neckbands with high endurance battery and sweat-resistant design.',
                        'brands' => ['BassRocker', 'Oraimo', 'Realme TechLife', 'UiiSii', 'Remax'],
                        'base_name' => 'Magnetic Wireless Sports Neckband',
                        'price_min' => 850, 'price_max' => 2450,
                        'sizes' => ['Standard Fit'],
                        'colors' => ['Classic Black', 'Navy Blue', 'Silver Gray'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'TWS Earbuds' => [
                        'slug' => 'tws-earbuds',
                        'sku_prefix' => 'TWS',
                        'sort_order' => 4,
                        'desc' => 'Active noise cancelling True Wireless Stereo earbuds with touch sensors and wireless charging.',
                        'brands' => ['AirBeats Pro', 'Haylou', 'QCY', 'SoundPEATS', 'Joyroom', 'Remax'],
                        'base_name' => 'ANC True Wireless Stereo Earbuds',
                        'price_min' => 1350, 'price_max' => 3950,
                        'sizes' => ['Compact In-Ear'],
                        'colors' => ['Ceramic White', 'Obsidian Black', 'Matte Grey'],
                        'warranty' => '6 Months Official Warranty',
                    ],
                    'Wired Earphones' => [
                        'slug' => 'wired-earphones',
                        'sku_prefix' => 'WIR',
                        'sort_order' => 5,
                        'desc' => 'High-fidelity 3.5mm and Type-C wired in-ear monitors with inline HD microphones and tangle-free cables.',
                        'brands' => ['AcousticPure', 'KZ Audio', 'QKZ', 'Remax', 'UiiSii'],
                        'base_name' => 'Hi-Fi In-Ear Wired Earphones with Mic',
                        'price_min' => 250, 'price_max' => 1150,
                        'sizes' => ['3.5mm Audio Jack', 'Type-C Audio Jack'],
                        'colors' => ['Glossy Black', 'Metallic Silver', 'Ruby Red'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                ],
            ],
            'Chargers & Power' => [
                'slug' => 'chargers-and-power',
                'sort_order' => 2,
                'desc' => 'Fast wall chargers, 65W GaN adapters, multi-port USB hubs, and certified high-speed charging units.',
                'cover' => 'product/Chargers & Power/Chargers_Power (1).jpg',
                'subcategories' => [
                    'Wall & GaN Chargers' => [
                        'slug' => 'wall-and-fast-chargers',
                        'sku_prefix' => 'CHA',
                        'sort_order' => 1,
                        'dir' => 'Chargers & Power',
                        'desc' => 'Multi-protocol Power Delivery (PD 3.0) and Quick Charge 4+ wall adapters and GaN tech blocks.',
                        'brands' => ['TurboCharge', 'Anker', 'Baseus', 'Ugreen', 'Joyroom', 'LDNIO'],
                        'base_name' => 'GaN PD Fast Wall Charger Adapter',
                        'price_min' => 550, 'price_max' => 2850,
                        'sizes' => ['20W Compact', '33W SuperVOOC', '65W GaN Dual Port', '100W Multi-Port'],
                        'colors' => ['Glacier White', 'Matte Black'],
                        'warranty' => '1 Year Official Brand Warranty',
                    ],
                ],
            ],
            'Mobile & Smartphone Accessories' => [
                'slug' => 'mobile-accessories',
                'sort_order' => 3,
                'desc' => 'Smartphone stands, car mounts, mobile gaming controllers, protective lens, cables, and daily phone essentials.',
                'cover' => 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                'subcategories' => [
                    'Camera Lens Protector' => [
                        'slug' => 'camera-lens-protector',
                        'sku_prefix' => 'CAM',
                        'sort_order' => 1,
                        'desc' => '9H diamond hardness scratch-resistant camera tempered glass and aviation alloy protector rings.',
                        'brands' => ['ArmorShield', 'Baseus', 'Gorilla Tech', 'Nillkin'],
                        'base_name' => '9H Diamond Tempered Glass Camera Lens Protector',
                        'price_min' => 150, 'price_max' => 450,
                        'sizes' => ['Individual Rings', 'Full Coverage Glass'],
                        'colors' => ['Titanium Gray', 'Crystal Clear', 'Deep Black'],
                        'warranty' => 'Replacement on delivery defects',
                    ],
                    'Car Phone Holder' => [
                        'slug' => 'car-phone-holder',
                        'sku_prefix' => 'CAR',
                        'sort_order' => 2,
                        'desc' => '360-degree rotating dashboard, air vent, and MagSafe magnetic car phone mounts.',
                        'brands' => ['AutoGrip', 'Baseus', 'Joyroom', 'Remax', 'Yesido'],
                        'base_name' => '360 Rotating Dashboard Car Phone Mount',
                        'price_min' => 450, 'price_max' => 1650,
                        'sizes' => ['Air Vent Mount', 'Suction Dashboard Mount', 'Magnetic MagSafe'],
                        'colors' => ['Matte Black', 'Carbon Fiber Black'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'Charging Cable' => [
                        'slug' => 'charging-cable',
                        'sku_prefix' => 'CBL',
                        'sort_order' => 3,
                        'desc' => 'Heavy-duty braided Type-C, Lightning, and Micro-USB fast charging and 480Mbps data sync cables.',
                        'brands' => ['PowerLink', 'Baseus', 'Ugreen', 'Joyroom', 'Remax'],
                        'base_name' => 'Braided Fast Charging & Data Sync Cable',
                        'price_min' => 180, 'price_max' => 750,
                        'sizes' => ['1 Meter (3.3ft)', '2 Meter (6.6ft)'],
                        'colors' => ['Braided Black', 'Deep Blue', 'Silver Gray'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'Fast Charger' => [
                        'slug' => 'fast-charger',
                        'sku_prefix' => 'FCH',
                        'sort_order' => 4,
                        'desc' => 'High-ampere quick charging adapters for Android, iPhone, iPad, and portable smart tech.',
                        'brands' => ['QuickVolt', 'Anker', 'Baseus', 'Oraimo', 'LDNIO'],
                        'base_name' => 'QC 3.0 / PD Fast Wall Charger Adapter',
                        'price_min' => 450, 'price_max' => 1950,
                        'sizes' => ['18W QuickCharge', '25W Super Fast', '30W PD Fast'],
                        'colors' => ['Glossy White', 'Matte Black'],
                        'warranty' => '6 Months Official Warranty',
                    ],
                    'Mobile Gaming Controller' => [
                        'slug' => 'mobile-gaming-controller',
                        'sku_prefix' => 'CTL',
                        'sort_order' => 5,
                        'desc' => 'Mechanical mobile triggers, gamepads, cooling fan radiator grips, and finger sleeves.',
                        'brands' => ['BattleGrip', 'Flydigi', 'GameSir', 'Black Shark', 'Memo'],
                        'base_name' => 'Mobile Gaming Trigger Controller & Grip',
                        'price_min' => 350, 'price_max' => 2450,
                        'sizes' => ['Dual Triggers', '4-Trigger Controller', 'Cooling Fan Edition'],
                        'colors' => ['Stealth Black', 'Gaming Red', 'Cyber Blue'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'Mobile Phone Cases' => [
                        'slug' => 'mobile-phone-cases',
                        'sku_prefix' => 'CAS',
                        'sort_order' => 6,
                        'desc' => 'Shockproof silicone, hybrid matte, and anti-drop armor phone cases for premium device protection.',
                        'brands' => ['FlexArmor', 'Nillkin', 'X-Level', 'Ringke', 'Spigen Design'],
                        'base_name' => 'Shockproof Matte Anti-Drop Phone Case',
                        'price_min' => 250, 'price_max' => 850,
                        'sizes' => ['Ultra-Slim Fit', 'Heavy Duty Armor'],
                        'colors' => ['Midnight Black', 'Navy Blue', 'Frosted Clear', 'Olive Green'],
                        'warranty' => 'QC Passed Premium Guarantee',
                    ],
                    'OTG Adapter' => [
                        'slug' => 'otg-adapter',
                        'sku_prefix' => 'OTG',
                        'sort_order' => 7,
                        'desc' => 'High-speed USB 3.0 Type-C and Micro-USB On-The-Go converters for smartphones and tablets.',
                        'brands' => ['UltraLink', 'Ugreen', 'Baseus', 'Vention', 'Remax'],
                        'base_name' => 'High-Speed USB 3.0 Type-C OTG Adapter',
                        'price_min' => 120, 'price_max' => 450,
                        'sizes' => ['Type-C to USB-A', 'Micro-USB to USB-A', '2-in-1 Dual Converter'],
                        'colors' => ['Space Gray', 'Matte Silver', 'Midnight Black'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'Phone Holder' => [
                        'slug' => 'phone-holder',
                        'sku_prefix' => 'HLD',
                        'sort_order' => 8,
                        'desc' => 'Adjustable aluminum desktop phone and tablet stands for video calls, study, and live streaming.',
                        'brands' => ['DeskPro', 'Baseus', 'Orico', 'Ugreen', 'Havit'],
                        'base_name' => 'Foldable Adjustable Aluminum Desktop Phone Stand',
                        'price_min' => 250, 'price_max' => 950,
                        'sizes' => ['Compact Pocket Size', 'Heavy Duty Weighted Base'],
                        'colors' => ['Silver Metallic', 'Deep Gray', 'Rose Gold', 'Piano Black'],
                        'warranty' => '6 Months Brand Warranty',
                    ],
                    'Pop Socket' => [
                        'slug' => 'pop-socket',
                        'sku_prefix' => 'POP',
                        'sort_order' => 9,
                        'desc' => 'Collapsible expanding grip and phone stands with designer patterns for comfortable one-hand grip.',
                        'brands' => ['FlexGrip', 'PopStyle', 'UrbanGrip'],
                        'base_name' => 'Expanding Collapsible Phone Grip & Stand',
                        'price_min' => 80, 'price_max' => 250,
                        'sizes' => ['Standard 40mm'],
                        'colors' => ['Abstract Art', 'Matte Carbon', 'Galaxy Print', 'Minimal Black'],
                        'warranty' => 'QC Checked Premium Adhesive',
                    ],
                    'Screen Protector' => [
                        'slug' => 'screen-protector',
                        'sku_prefix' => 'SCR',
                        'sort_order' => 10,
                        'desc' => 'Full glue 9D/11D tempered glass protectors with oleophobic anti-fingerprint coating.',
                        'brands' => ['CrystalGuard', 'Gorilla Tech', 'King Kong', 'Baseus Glass'],
                        'base_name' => '9D / 11D Full Curved Tempered Glass Screen Protector',
                        'price_min' => 150, 'price_max' => 600,
                        'sizes' => ['Clear HD', 'Matte Gaming Anti-Glare', 'Privacy Tint'],
                        'colors' => ['Ultra-Clear HD', 'Anti-Spy Privacy'],
                        'warranty' => 'Breakage-Free Transit Guarantee',
                    ],
                    'Selfie Stick' => [
                        'slug' => 'selfie-stick',
                        'sku_prefix' => 'SLF',
                        'sort_order' => 11,
                        'desc' => 'Extendable wireless Bluetooth selfie sticks with built-in tripod legs and remote shutter.',
                        'brands' => ['SnapPro', 'Yunteng', 'Remax', 'Baseus', 'Havit'],
                        'base_name' => 'Extendable Wireless Bluetooth Tripod Selfie Stick',
                        'price_min' => 450, 'price_max' => 1850,
                        'sizes' => ['Compact 70cm', 'Pro Extended 1.3m'],
                        'colors' => ['Matte Black', 'Pearl White', 'Rose Pink'],
                        'warranty' => '6 Months Replacement Warranty',
                    ],
                    'SIM Adapter' => [
                        'slug' => 'sim-adapter',
                        'sku_prefix' => 'SIM',
                        'sort_order' => 12,
                        'desc' => 'All-in-one 4-in-1 Nano to Micro & Standard SIM card adapter converter kit with steel eject pin.',
                        'brands' => ['Noosy', 'Universal Pro', 'TechKit'],
                        'base_name' => 'Universal 4-in-1 Nano to Micro SIM Adapter Kit',
                        'price_min' => 60, 'price_max' => 200,
                        'sizes' => ['Complete 4-in-1 Set'],
                        'colors' => ['Precision Black', 'Clean White'],
                        'warranty' => 'QC Passed Kit',
                    ],
                    'Wireless Charger' => [
                        'slug' => 'wireless-charger',
                        'sku_prefix' => 'WCH',
                        'sort_order' => 13,
                        'desc' => '15W Qi-certified fast wireless charging pads and desktop magnetic induction stands.',
                        'brands' => ['AirPower', 'Baseus', 'Anker', 'Joyroom', 'Ugreen'],
                        'base_name' => '15W Fast Wireless Charging Pad with Qi Induction',
                        'price_min' => 650, 'price_max' => 2450,
                        'sizes' => ['10W Standard Pad', '15W Fast Magnetic Stand'],
                        'colors' => ['Obsidian Black', 'Snow White', 'Alloy Silver'],
                        'warranty' => '1 Year Official Brand Warranty',
                    ],
                ],
            ],
            'Power Bank & Portable Power' => [
                'slug' => 'power-banks',
                'sort_order' => 4,
                'desc' => 'High capacity 10000mAh to 30000mAh portable power banks with 22.5W / 65W PD fast charging.',
                'cover' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg',
                'subcategories' => [
                    'High-Capacity Power Banks' => [
                        'slug' => 'portable-power-banks',
                        'sku_prefix' => 'PBK',
                        'sort_order' => 1,
                        'dir' => 'Power Bank & Portable Power',
                        'desc' => 'High-efficiency lithium polymer power banks with digital LED status display and multi-device fast charge.',
                        'brands' => ['MegaPower', 'Remax', 'Joyroom', 'Baseus', 'Romoss', 'Oraimo'],
                        'base_name' => 'Fast Charge Power Bank with Digital LED Display',
                        'price_min' => 1250, 'price_max' => 3850,
                        'sizes' => ['10000mAh Slim 22.5W', '20000mAh Long-Life 22.5W', '30000mAh Monster 65W PD'],
                        'colors' => ['Graphite Black', 'Midnight Blue', 'Snow White'],
                        'warranty' => '1 Year Brand Replacement Warranty',
                    ],
                ],
            ],
            'Storage & Memory' => [
                'slug' => 'storage-and-memory',
                'sort_order' => 5,
                'desc' => 'High-speed USB 3.0/3.2 flash pen drives, dual Type-C OTG drives, and Class 10 High-Endurance MicroSD cards.',
                'cover' => 'product/Storage & Memory/Pen Drive/Pen_Drive (1).jpg',
                'subcategories' => [
                    'Pen Drive' => [
                        'slug' => 'pen-drive',
                        'sku_prefix' => 'PDR',
                        'sort_order' => 1,
                        'desc' => 'High-speed USB 3.0 & 3.2 Gen 1 metal flash drives and dual Type-C OTG flash memory.',
                        'brands' => ['SpeedDrive', 'SanDisk Ultra', 'Kingston DataTraveler', 'HP', 'Transcend JetFlash'],
                        'base_name' => 'USB 3.0 / 3.2 High-Speed Metal Flash Pen Drive',
                        'price_min' => 450, 'price_max' => 2450,
                        'sizes' => ['32GB USB 3.0', '64GB High-Speed', '128GB Metal Casing', '256GB Dual OTG'],
                        'colors' => ['Brushed Silver Metal', 'Titanium Dark', 'Matte Gold'],
                        'warranty' => '5 Years Brand Replacement Warranty',
                    ],
                    'SD Card' => [
                        'slug' => 'sd-card',
                        'sku_prefix' => 'SDC',
                        'sort_order' => 2,
                        'desc' => 'Class 10 U3 V30 high-endurance MicroSD memory cards for smartphones, dashcams, and action cameras.',
                        'brands' => ['UltraPro', 'SanDisk Ultra', 'Samsung EVO Plus', 'Kingston Canvas', 'Lexar High-Performance'],
                        'base_name' => 'Class 10 A1/V30 High-Speed MicroSD Memory Card with Adapter',
                        'price_min' => 420, 'price_max' => 2150,
                        'sizes' => ['32GB Class 10', '64GB U3 100MB/s', '128GB 4K UHD V30'],
                        'colors' => ['Red/Gold Standard', 'Black High-Endurance'],
                        'warranty' => '7 Years / Lifetime Official Warranty',
                    ],
                ],
            ],
        ];

        $productCount = 0;
        $imageCount = 0;

        foreach ($catalogConfig as $parentName => $parentInfo) {
            // Create or update Top-Level Parent Category
            $parentCategory = Category::updateOrCreate(
                ['slug' => $parentInfo['slug']],
                [
                    'name' => $parentName,
                    'description' => $parentInfo['desc'],
                    'image' => $parentInfo['cover'],
                    'parent_id' => null,
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => $parentInfo['sort_order'],
                ]
            );

            // Process Each Subcategory
            foreach ($parentInfo['subcategories'] as $subName => $subInfo) {
                $subFolder = $subInfo['dir'] ?? "$parentName/$subName";
                $fullFolderPath = public_path("product/$subFolder");

                // Subcategory cover image
                $firstImage = "product/$subFolder/".str_replace(' ', '_', $subName).' (1).jpg';
                if (! file_exists(public_path($firstImage))) {
                    $found = glob("$fullFolderPath/*.*");
                    $firstImage = ! empty($found) ? 'product/'.str_replace('\\', '/', substr($found[0], strlen(public_path('product/')))) : $parentInfo['cover'];
                }

                $subcategory = Category::updateOrCreate(
                    ['slug' => $subInfo['slug']],
                    [
                        'name' => $subName,
                        'description' => $subInfo['desc'],
                        'image' => $firstImage,
                        'parent_id' => $parentCategory->id,
                        'is_featured' => false,
                        'is_active' => true,
                        'sort_order' => $subInfo['sort_order'],
                    ]
                );

                // Scan files in this folder
                $files = glob("$fullFolderPath/*.*");
                $groups = [];
                foreach ($files as $f) {
                    $relPath = 'product/'.str_replace('\\', '/', substr($f, strlen(public_path('product/'))));
                    $base = basename($f);
                    if (preg_match('/\((\d+)\)/', $base, $matches)) {
                        $num = (int) $matches[1];
                        $groups[$num][] = $relPath;
                    } else {
                        $groups[$base][] = $relPath;
                    }
                }

                ksort($groups);

                // Create each product in the group
                foreach ($groups as $num => $imgList) {
                    $productCount++;
                    $brand = $subInfo['brands'][$num % count($subInfo['brands'])];
                    $seriesStr = sprintf('%02d', $num);
                    $title = "{$brand} {$subInfo['base_name']} (Series {$seriesStr})";
                    $sku = sprintf('ZTS-%s-%03d', $subInfo['sku_prefix'], $num);
                    $slug = Str::slug($title.'-'.$sku);

                    // Dynamic price calculation
                    $step = max(50, (int) round(($subInfo['price_max'] - $subInfo['price_min']) / 40));
                    $basePrice = $subInfo['price_min'] + (($num * 17) % max(1, ($subInfo['price_max'] - $subInfo['price_min'])));
                    $price = round($basePrice / 50) * 50;

                    // Sale price on ~35% of products
                    $hasDiscount = ($num % 3 === 0);
                    $salePrice = $hasDiscount ? round(($price * 0.82) / 10) * 10 : null;
                    $costPrice = round($price * 0.65);

                    // Primary image preference
                    usort($imgList, function ($a, $b) {
                        $aExt = pathinfo($a, PATHINFO_EXTENSION);
                        $bExt = pathinfo($b, PATHINFO_EXTENSION);
                        $order = ['jpg' => 1, 'png' => 2, 'webp' => 3];

                        return ($order[$aExt] ?? 4) <=> ($order[$bExt] ?? 4);
                    });

                    $primaryImage = $imgList[0];

                    $isFeatured = ($num <= 3);
                    $isTrending = ($num % 5 === 1);
                    $isNewArrival = ($num % 4 === 2);
                    $isBestseller = ($num % 6 === 0);

                    $shortDesc = "Genuine {$brand} {$subName}. Tested and verified for performance with {$subInfo['warranty']}.";
                    $longDesc = "Experience premium quality with the {$title}.\n\n"
                        ."Designed for everyday reliability and top performance in Bangladesh.\n\n"
                        ."Highlights:\n"
                        ."- 100% Genuine Authentic Brand Unit\n"
                        ."- Rigorous quality inspection passed\n"
                        ."- {$subInfo['warranty']}\n"
                        .'- Fast nationwide delivery from Natore store';

                    $product = Product::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'category_id' => $subcategory->id,
                            'name' => $title,
                            'title' => $title,
                            'sku' => $sku,
                            'short_description' => $shortDesc,
                            'description' => $longDesc,
                            'gender' => 'unisex',
                            'material' => 'High-Grade Polycarbonate & Premium Metal Components',
                            'fabric_details' => $subInfo['warranty'],
                            'care_instructions' => 'Keep in clean, dry place. Avoid excessive heat or moisture.',
                            'price' => $price,
                            'sale_price' => $salePrice,
                            'cost_price' => $costPrice,
                            'stock' => 15 + (($num * 7) % 45),
                            'sizes' => $subInfo['sizes'],
                            'colors' => $subInfo['colors'],
                            'featured_image' => $primaryImage,
                            'is_featured' => $isFeatured,
                            'is_trending' => $isTrending,
                            'is_new_arrival' => $isNewArrival,
                            'is_bestseller' => $isBestseller,
                            'is_active' => true,
                        ]
                    );

                    // Sync Product Images
                    ProductImage::where('product_id', $product->id)->delete();
                    foreach ($imgList as $idx => $imgPath) {
                        $imageCount++;
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => $imgPath,
                            'is_primary' => ($idx === 0),
                            'sort_order' => $idx,
                        ]);
                    }

                    // Seed authentic reviews on featured & bestseller products
                    if ($isFeatured || $isBestseller) {
                        Review::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'customer_email' => 'customer'.$num.'@example.com',
                            ],
                            [
                                'user_id' => $customer?->id,
                                'customer_name' => ($num % 2 === 0) ? 'Tanzim Hasan' : 'Mahmudul Islam',
                                'reviewer_name' => ($num % 2 === 0) ? 'Tanzim Hasan' : 'Mahmudul Islam',
                                'rating' => 5,
                                'comment' => "Received 100% authentic {$brand} product from Zahid Telecom & Stationary. Fast delivery to Natore within 24 hours, highly recommended!",
                                'review' => "Received 100% authentic {$brand} product from Zahid Telecom & Stationary. Fast delivery to Natore within 24 hours, highly recommended!",
                                'is_approved' => true,
                            ]
                        );
                    }
                }
            }
        }

        $this->command?->info("Successfully seeded {$productCount} products with {$imageCount} image records across 5 parent categories and 22 subcategories.");
    }
}

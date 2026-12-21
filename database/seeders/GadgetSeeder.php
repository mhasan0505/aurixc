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

class GadgetSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();

        // 1. Primary Categories
        $categoriesData = [
            [
                'name' => 'Audio & Earphones',
                'slug' => 'audio-and-earphones',
                'description' => 'True Wireless Earbuds (TWS), high-bass Bluetooth speakers, ANC neckbands, and low-latency gaming earphones.',
                'image' => 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Chargers & Power',
                'slug' => 'chargers-and-power',
                'description' => 'Fast wall chargers, 65W GaN adapters, multi-port hubs, wireless charging pads, and durable braided cables.',
                'image' => 'product/Chargers & Power/Chargers_Power (1).jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Power Banks',
                'slug' => 'power-banks',
                'description' => 'High capacity 10000mAh to 30000mAh portable battery packs with 22.5W / 65W PD fast charging and digital LED display.',
                'image' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Mobile Accessories',
                'slug' => 'mobile-accessories',
                'description' => 'Mobile gaming controllers, 360 car mounts, desktop phone stands, camera protectors, OTG adapters, and selfie sticks.',
                'image' => 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Storage & Memory',
                'slug' => 'storage-and-memory',
                'description' => 'High-speed USB 3.0/3.2 flash pen drives, dual Type-C OTG drives, and Class 10 High-Endurance MicroSD cards.',
                'image' => 'product/Storage & Memory/Pen Drive/Pen_Drive (1).jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $categories[$cData['slug']] = Category::updateOrCreate(
                ['slug' => $cData['slug']],
                $cData
            );
        }

        // Deactivate old categories that don't match the new catalog
        Category::whereNotIn('slug', array_keys($categories))->update([
            'is_active' => false,
            'is_featured' => false,
        ]);

        // 2. Curated Authentic Products with Real Assets
        $products = [
            // ================= AUDIO & EARPHONES =================
            [
                'category_slug' => 'audio-and-earphones',
                'name' => 'SoundPro Pulse X20 Bluetooth Wireless Speaker',
                'slug' => 'soundpro-pulse-x20-bluetooth-speaker',
                'price' => 2450.00,
                'sale_price' => 1990.00,
                'stock' => 35,
                'short_description' => '20W stereo output, dual passive bass radiators, IPX7 waterproof, 18 hours playtime.',
                'description' => "Experience immersive 360-degree room-filling acoustic sound with the SoundPro Pulse X20. Equipped with dual 10W neodymium drivers and dual passive bass radiators that deliver crystal clear highs and punchy bass.\n\nKey Highlights:\n- Bluetooth 5.3 with 15m transmission range\n- Built-in microphone for hands-free calling\n- TWS pairing mode (pair 2 speakers together)\n- 3600mAh battery providing up to 18 hours playtime\n- Type-C fast recharge in 2.5 hours",
                'material' => 'Rubberized Shock-Resistant ABS & Mesh',
                'fabric_details' => 'Warranty: 6 Months Brand Replacement Warranty',
                'care_instructions' => 'IPX7 Waterproof. Keep charging port rubber flap sealed around water.',
                'sizes' => ['Standard 20W'],
                'colors' => ['Midnight Black', 'Ocean Blue', 'Military Green'],
                'featured_image' => 'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg',
                'images' => [
                    'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg',
                    'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (2).jpg',
                    'product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'audio-and-earphones',
                'name' => 'AirBeats Pro ANC True Wireless Earbuds',
                'slug' => 'airbeats-pro-anc-tws-earbuds',
                'price' => 2800.00,
                'sale_price' => 2250.00,
                'stock' => 42,
                'short_description' => 'Active Noise Cancellation (-30dB), Quad Mic ENC for crystal calls, 36 hours total battery.',
                'description' => "Block out external chatter and immerse yourself in studio-grade audio with the AirBeats Pro ANC TWS. Features 13mm titanium dynamic drivers and dedicated low-latency gaming mode (45ms).\n\nKey Highlights:\n- Active Noise Cancellation & Transparency Mode\n- Quad Environmental Noise Cancellation (ENC) microphones\n- Ergonomic semi in-ear fit with 3 pairs of silicone tips\n- Touch sensor controls for playback, calls, and voice assistant\n- Wireless charging case + Type-C fast charge",
                'material' => 'Glossy Polycarbonate with Metallic Trims',
                'fabric_details' => 'Warranty: 6 Months Official Warranty',
                'care_instructions' => 'Clean ear tips regularly. IPX5 sweatproof.',
                'sizes' => ['Standard'],
                'colors' => ['Ceramic White', 'Obsidian Black'],
                'featured_image' => 'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                'images' => [
                    'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (1).jpg',
                    'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (2).jpg',
                    'product/Audio & Earphones/TWS Earbuds/TWS_Earbuds (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'audio-and-earphones',
                'name' => 'BassRocker Heavy Bass Wireless Neckband',
                'slug' => 'bassrocker-heavy-bass-wireless-neckband',
                'price' => 1450.00,
                'sale_price' => 1150.00,
                'stock' => 50,
                'short_description' => 'Magnetic earbuds, vibration call alert, 40 hours long battery life, Type-C quick charging.',
                'description' => "Designed for athletes and all-day phone talkers. The BassRocker Neckband delivers thumping bass with 12mm composite drivers and ultra-flexible skin-friendly liquid silicone collar.\n\nKey Highlights:\n- 40 Hours playtime on single charge\n- 10 min charge gives 10 hours playback\n- Magnetic instant auto on/off connection\n- HD calling with CVC noise cancellation\n- Dedicated bass boost toggle button",
                'material' => 'Skin-friendly Liquid Silicone & Aluminum Alloy',
                'fabric_details' => 'Warranty: 6 Months Replacement Warranty',
                'care_instructions' => 'Sweat-resistant. Wipe clean after workouts.',
                'sizes' => ['Standard'],
                'colors' => ['Midnight Black', 'Shadow Red'],
                'featured_image' => 'product/Audio & Earphones/Neckband/Neckband (1).jpg',
                'images' => [
                    'product/Audio & Earphones/Neckband/Neckband (1).jpg',
                    'product/Audio & Earphones/Neckband/Neckband (2).jpg',
                    'product/Audio & Earphones/Neckband/Neckband (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'audio-and-earphones',
                'name' => 'CyberStrike 3.5mm Low-Latency Gaming Earphones',
                'slug' => 'cyberstrike-low-latency-gaming-earphones',
                'price' => 950.00,
                'sale_price' => 750.00,
                'stock' => 30,
                'short_description' => 'Dual microphone with detachable boom mic, 3D spatial surround sound, L-shaped 3.5mm jack.',
                'description' => "Dominate PUBG, Free Fire, and COD Mobile with CyberStrike. Features dual mics: in-line microphone plus a 360-degree flexible plug-in boom mic for crystal clear team voice chat without background noise.\n\nKey Highlights:\n- 10mm dynamic drivers tuned for footsteps and gunfire recognition\n- Ergonomic shark-fin earhooks prevent slippage during intense matches\n- L-shaped 3.5mm audio jack prevents cord interference while holding phone\n- Compatible with Android, iPhone, iPad, PC, and Nintendo Switch",
                'material' => 'Anodized Aluminum & Tangle-Free TPE Cord',
                'fabric_details' => 'Warranty: 3 Months Warranty',
                'care_instructions' => 'Keep jack clean and avoid harsh bending.',
                'sizes' => ['3.5mm Jack'],
                'colors' => ['Cyber Red', 'Stealth Black'],
                'featured_image' => 'product/Audio & Earphones/Gaming Earphones/Gaming_Earphones (1).jpg',
                'images' => [
                    'product/Audio & Earphones/Gaming Earphones/Gaming_Earphones (1).jpg',
                    'product/Audio & Earphones/Gaming Earphones/Gaming_Earphones (2).jpg',
                    'product/Audio & Earphones/Gaming Earphones/Gaming_Earphones (3).jpg',
                ],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'audio-and-earphones',
                'name' => 'Hi-Res Crystal Sound 3.5mm Wired Earphones',
                'slug' => 'hi-res-crystal-sound-wired-earphones',
                'price' => 450.00,
                'sale_price' => 350.00,
                'stock' => 60,
                'short_description' => 'Copper coil acoustics, HD microphone with volume slider, tangle-free oxygen-free cable.',
                'description' => "Affordable, reliable, and crystal clear wired earphones for everyday calls, online classes, and rich music playback.\n\nKey Highlights:\n- 14.2mm large drivers for natural vocals and balanced treble\n- One-button remote control for answering calls and skipping tracks\n- Gold-plated 3.5mm audio connector prevents signal distortion\n- Lightweight comfortable in-ear profile",
                'material' => 'Aluminum Alloy Housing & TPE Cable',
                'fabric_details' => 'Warranty: 1 Month Checking Warranty',
                'care_instructions' => 'Avoid extreme pulling or moisture.',
                'sizes' => ['3.5mm Jack'],
                'colors' => ['Silver White', 'Metallic Grey'],
                'featured_image' => 'product/Audio & Earphones/Wired Earphones/Wired_Earphones (1).jpg',
                'images' => [
                    'product/Audio & Earphones/Wired Earphones/Wired_Earphones (1).jpg',
                    'product/Audio & Earphones/Wired Earphones/Wired_Earphones (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => true,
            ],

            // ================= CHARGERS & POWER =================
            [
                'category_slug' => 'chargers-and-power',
                'name' => 'VoltSpeed 65W GaN III Fast Wall Charger',
                'slug' => 'voltspeed-65w-gan-iii-fast-charger',
                'price' => 2600.00,
                'sale_price' => 2100.00,
                'stock' => 25,
                'short_description' => 'Gallium Nitride (GaN) technology, 2x Type-C + 1x USB-A ports, charges laptops, tablets & smartphones.',
                'description' => "Power up your entire digital setup with one compact charger. Powered by advanced GaN III technology that generates 50% less heat and achieves 3x faster charging speeds.\n\nKey Highlights:\n- 65W Maximum Output (Charges MacBook Air/Pro, Dell XPS, iPhone, Samsung)\n- Compatible with PD 3.0, QC 4+, PPS, AFC, FCP protocols\n- Intelligent power distribution across 3 ports simultaneously\n- 8-Layer multi-protection against overvoltage, overheating, and short circuits\n- Foldable compact travel-ready design",
                'material' => 'Fireproof V0 PC Shell & GaN Semiconductors',
                'fabric_details' => 'Warranty: 1 Year Official Brand Warranty',
                'care_instructions' => 'Use certified 60W+ PD cables for maximum charging rate.',
                'sizes' => ['65W Tri-Port'],
                'colors' => ['Matte Black', 'Pure White'],
                'featured_image' => 'product/Chargers & Power/Chargers_Power (1).jpg',
                'images' => [
                    'product/Chargers & Power/Chargers_Power (1).jpg',
                    'product/Chargers & Power/Chargers_Power (2).jpg',
                    'product/Chargers & Power/Chargers_Power (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'chargers-and-power',
                'name' => 'TurboCharge 33W QC 3.0 PD Fast Adapter',
                'slug' => 'turbocharge-33w-qc-pd-fast-adapter',
                'price' => 1250.00,
                'sale_price' => 950.00,
                'stock' => 40,
                'short_description' => 'Dual Port (Type-C PD + USB-A QC 3.0), fast charges iPhone, Xiaomi, Samsung, Realme.',
                'description' => "Charges your phone from 0% to 65% in just 30 minutes. Features dual ports so you can charge two devices at the same time safely.\n\nKey Highlights:\n- 33W Power Delivery 3.0 output\n- Smart voltage regulation chips prevent battery degradation\n- Compact ergonomic shell fits standard Bangladesh wall sockets\n- Universal 100V-240V AC international input",
                'material' => 'High-grade Fire Retardant PC',
                'fabric_details' => 'Warranty: 6 Months Replacement Warranty',
                'care_instructions' => 'Unplug when not in use for energy efficiency.',
                'sizes' => ['33W Dual Port'],
                'colors' => ['Arctic White', 'Midnight Black'],
                'featured_image' => 'product/Chargers & Power/Chargers_Power (4).jpg',
                'images' => [
                    'product/Chargers & Power/Chargers_Power (4).jpg',
                    'product/Chargers & Power/Chargers_Power (5).jpg',
                    'product/Chargers & Power/Chargers_Power (6).jpg',
                ],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'chargers-and-power',
                'name' => 'Armored Braided 100W PD Type-C to Type-C Cable (1.5M)',
                'slug' => 'armored-braided-100w-type-c-cable',
                'price' => 550.00,
                'sale_price' => 420.00,
                'stock' => 60,
                'short_description' => 'E-Marker smart chip, 5A 100W fast charge, 480Mbps data transfer, zinc alloy connectors.',
                'description' => "Engineered with double-braided nylon weave tested to withstand 20,000+ bends without fraying. Embedded with an authentic E-Marker chip that safely negotiates up to 100W PD power.\n\nKey Highlights:\n- Supports 100W (20V/5A) Power Delivery\n- Compatible with MacBook, iPad Pro, Samsung Galaxy, and all Type-C laptops\n- Zinc alloy unibody connector heads resist oxidation\n- 480Mbps high-speed file transfer",
                'material' => 'Military-Grade High Density Nylon & Zinc Alloy',
                'fabric_details' => 'Warranty: 6 Months Replacement Warranty',
                'care_instructions' => 'Includes velcro cable organizer strap.',
                'sizes' => ['1.5 Meter', '2.0 Meter'],
                'colors' => ['Space Grey', 'Stealth Black'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Charging Cable/Charging_Cable (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Charging Cable/Charging_Cable (1).jpg',
                    'product/Mobile & Smartphone Accessories/Charging Cable/Charging_Cable (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'chargers-and-power',
                'name' => 'FastCharge 15W Qi Wireless Desktop Charging Pad',
                'slug' => 'fastcharge-15w-qi-wireless-charging-pad',
                'price' => 1400.00,
                'sale_price' => 1100.00,
                'stock' => 20,
                'short_description' => '15W rapid wireless charging, breathing LED indicator, anti-slip silicone ring, foreign object detection.',
                'description' => "Simply place your Qi-enabled smartphone or earbuds on the pad for effortless wireless charging. Ultra-slim profile with aviation-grade aluminum base for superior thermal dissipation.\n\nKey Highlights:\n- 15W/10W/7.5W/5W adaptive output\n- Charges through phone cases up to 5mm thick\n- Foreign Object Detection (FOD) prevents heating on keys or coins\n- Soft ambient LED ring sleep-friendly design",
                'material' => 'Aviation Aluminum Base & Mirror Acrylic Surface',
                'fabric_details' => 'Warranty: 6 Months Brand Warranty',
                'care_instructions' => 'Avoid metallic case attachments.',
                'sizes' => ['15W Slim Pad'],
                'colors' => ['Midnight Black', 'Metallic Silver'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Wireless Charger/Wireless_Charger (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Wireless Charger/Wireless_Charger (1).jpg',
                    'product/Mobile & Smartphone Accessories/Wireless Charger/Wireless_Charger (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],

            // ================= POWER BANKS =================
            [
                'category_slug' => 'power-banks',
                'name' => 'PowerMax 20000mAh 22.5W Two-Way Fast Charge Power Bank',
                'slug' => 'powermax-20000mah-22-5w-power-bank',
                'price' => 2500.00,
                'sale_price' => 1990.00,
                'stock' => 38,
                'short_description' => 'Digital LED battery display, 22.5W Huawei SuperCharge & PD 20W, charges 3 devices at once.',
                'description' => "Never run out of juice on long journeys, load-shedding, or busy work days. Massive 20,000mAh premium lithium-polymer cells can charge an iPhone 15 up to 4.5 times or Samsung S24 up to 3.8 times.\n\nKey Highlights:\n- Precise smart digital percentage LED display\n- 2x USB-A 22.5W Fast Charge + 1x Type-C 20W Bi-directional port\n- Airline travel approved (74Wh compliance)\n- Built-in multi-protection chip against short-circuit and over-discharge",
                'material' => 'Textured Matte Fireproof Polycarbonate',
                'fabric_details' => 'Warranty: 6 Months Official Warranty',
                'care_instructions' => 'Charge fully before first trip. Avoid high temperature storage.',
                'sizes' => ['20000mAh'],
                'colors' => ['Carbon Black', 'Polar White'],
                'featured_image' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg',
                'images' => [
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (1).jpg',
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (2).jpg',
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'power-banks',
                'name' => 'SlimPocket 10000mAh Ultra-Thin Magnetic Wireless Power Bank',
                'slug' => 'slimpocket-10000mah-magnetic-power-bank',
                'price' => 2100.00,
                'sale_price' => 1750.00,
                'stock' => 25,
                'short_description' => 'Strong MagSafe magnetic snap-on, 15W wireless + 20W PD Type-C, pocket-friendly slim profile.',
                'description' => "Snap-and-charge convenience on the go. Equipped with strong N52 neodymium magnets that securely lock onto iPhone 12/13/14/15/16 and MagSafe cases without blocking camera lenses.\n\nKey Highlights:\n- 10,000mAh high-density polymer cells in a 16mm slim profile\n- 15W fast wireless charging + 20W PD wired Type-C port\n- Foldable kickstand for watching YouTube or FaceTime while charging\n- Premium soft-touch silicone surface protects phone back from scratches",
                'material' => 'Rubberized Soft-Touch ABS & Aluminum Stand',
                'fabric_details' => 'Warranty: 6 Months Warranty',
                'care_instructions' => 'Compatible with MagSafe and Qi-certified devices.',
                'sizes' => ['10000mAh MagSafe'],
                'colors' => ['Slate Grey', 'Deep Navy', 'Alpine White'],
                'featured_image' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (4).jpg',
                'images' => [
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (4).jpg',
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (5).jpg',
                    'product/Power Bank & Portable Power/Power_Bank_Portable_Power (6).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],

            // ================= MOBILE ACCESSORIES =================
            [
                'category_slug' => 'mobile-accessories',
                'name' => 'ApexGamer Pro Mobile Controller Trigger with Cooling Fan',
                'slug' => 'apexgamer-pro-mobile-gaming-trigger',
                'price' => 1250.00,
                'sale_price' => 950.00,
                'stock' => 35,
                'short_description' => '6-finger claw operation, mechanical alloy triggers, 4500RPM silent cooling fan, 1200mAh battery.',
                'description' => "Elevate your PUBG, Free Fire, and COD Mobile gameplay from amateur to pro. The 6-finger layout allows you to move, aim, turn, and shoot simultaneously with zero screen latency.\n\nKey Highlights:\n- Responsive mechanical mouse-click micro-switches\n- High-velocity silent cooling fan prevents thermal phone throttling\n- Built-in 1200mAh battery powers fan and emergency phone top-up\n- Universal spring clip fits 4.7 to 6.8 inch smartphones with cases",
                'material' => 'Ergonomic ABS Grip & Alloy Triggers',
                'fabric_details' => 'Warranty: 3 Months Warranty',
                'care_instructions' => 'Adjust capacitive buttons accurately in-game controls setup.',
                'sizes' => ['Universal Fit'],
                'colors' => ['Cyber Black / Red'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (1).jpg',
                    'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (2).jpg',
                    'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'mobile-accessories',
                'name' => 'MagGrip 360 Rotation Car Air Vent Phone Mount',
                'slug' => 'maggrip-360-car-air-vent-phone-mount',
                'price' => 650.00,
                'sale_price' => 490.00,
                'stock' => 45,
                'short_description' => '6x N52 strong magnets, 360-degree ball joint, silicone air vent hook clip, one-hand operation.',
                'description' => "Keep your phone steady and within safe glance while navigating GPS. Engineered with a twist-lock vent hook that tightly grips car air vents without shaking even on rough roads.\n\nKey Highlights:\n- 360-degree swivel head for landscape or portrait viewing\n- Closed magnetic field does not interfere with phone GPS or cellular signal\n- Includes 2 thin metal plates with 3M adhesive\n- One-second dock and detach with single hand",
                'material' => 'Aluminum Alloy Bezel & Anti-Scratch Silicone',
                'fabric_details' => 'Warranty: 6 Months Replacement Warranty',
                'care_instructions' => 'Fits horizontal and vertical air vent slats.',
                'sizes' => ['Universal Car Mount'],
                'colors' => ['Midnight Black', 'Metallic Silver'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (1).jpg',
                    'product/Mobile & Smartphone Accessories/Car Phone Holder/Car_Phone_Holder (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => false,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'mobile-accessories',
                'name' => 'Multi-Angle Foldable Aluminum Desktop Phone & Tablet Stand',
                'slug' => 'aluminum-desktop-phone-tablet-stand',
                'price' => 750.00,
                'sale_price' => 590.00,
                'stock' => 30,
                'short_description' => 'Dual hinge angle adjustment, weighted non-tip base, cable pass-through hole, pocket foldable.',
                'description' => "The ideal desk companion for video meetings, Zoom calls, binge-watching tutorials, and typing. Crafted from 3mm thick solid aluminum with anti-skid silicone pads.\n\nKey Highlights:\n- Dual 270-degree hinges offer infinite viewing angles\n- Weighted anti-tip base holds devices up to 11 inches stably\n- Reserved charging port hole allows clean cord routing\n- Folds completely flat for carrying in your laptop bag",
                'material' => 'Heavy Anodized Aerospace Aluminum Alloy',
                'fabric_details' => 'Warranty: 1 Year Warranty',
                'care_instructions' => 'Wipe with microfiber cloth.',
                'sizes' => ['Universal Stand'],
                'colors' => ['Space Grey', 'Silver Metallic'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Phone Holder/Phone_Holder (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Phone Holder/Phone_Holder (1).jpg',
                    'product/Mobile & Smartphone Accessories/Phone Holder/Phone_Holder (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => true,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'mobile-accessories',
                'name' => 'Bluetooth Wireless Extendable Selfie Stick with Tripod & Remote',
                'slug' => 'bluetooth-selfie-stick-with-tripod',
                'price' => 850.00,
                'sale_price' => 690.00,
                'stock' => 28,
                'short_description' => '100cm telescopic rod, detachable wireless Bluetooth shutter remote, integrated tripod legs.',
                'description' => "Capture stunning group photos, TikToks, and travel vlogs effortlessly. Unfolds into a stable tabletop or floor tripod within seconds.\n\nKey Highlights:\n- 7-Section stainless steel telescopic rod extends up to 100cm\n- Detachable 10-meter wireless Bluetooth shutter clicker\n- 360-degree rotatable phone clamp with landscape and portrait lock\n- Ultra-compact 19cm collapsed length fits inside pockets or purses",
                'material' => 'Stainless Steel Core & Reinforced ABS',
                'fabric_details' => 'Warranty: 3 Months Warranty',
                'care_instructions' => 'CR1632 replaceable battery included in remote.',
                'sizes' => ['100cm Telescopic'],
                'colors' => ['Matte Black'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/Selfie Stick/Selfie_Stick (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/Selfie Stick/Selfie_Stick (1).jpg',
                    'product/Mobile & Smartphone Accessories/Selfie Stick/Selfie_Stick (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => false,
            ],
            [
                'category_slug' => 'mobile-accessories',
                'name' => 'Ultra-Compact Metal Type-C to USB 3.0 OTG Adapter',
                'slug' => 'metal-type-c-usb-3-otg-adapter',
                'price' => 250.00,
                'sale_price' => 190.00,
                'stock' => 75,
                'short_description' => 'Plug and play, connect pen drives, mouse, keyboards to Type-C Android & iPad devices, 5Gbps speed.',
                'description' => "Instantly connect flash drives, game controllers, keyboards, and card readers to your smartphone or tablet. Aluminum alloy unibody casing provides rapid heat dissipation and lifetime durability.\n\nKey Highlights:\n- USB 3.0 SuperSpeed data transfer up to 5Gbps\n- Plug-and-play with zero driver configuration\n- Mini keychain lanyard hole for easy carry\n- Compatible with all Type-C phones, tablets, and MacBooks",
                'material' => 'Electroplated Aluminum Alloy',
                'fabric_details' => 'Warranty: 3 Months Replacement Warranty',
                'care_instructions' => 'Ensure OTG connection is enabled in phone settings if required.',
                'sizes' => ['Type-C to USB-A'],
                'colors' => ['Deep Grey', 'Silver'],
                'featured_image' => 'product/Mobile & Smartphone Accessories/OTG Adapter/OTG_Adapter (1).jpg',
                'images' => [
                    'product/Mobile & Smartphone Accessories/OTG Adapter/OTG_Adapter (1).jpg',
                    'product/Mobile & Smartphone Accessories/OTG Adapter/OTG_Adapter (2).jpg',
                ],
                'is_featured' => false,
                'is_trending' => false,
                'is_new_arrival' => false,
                'is_bestseller' => true,
            ],

            // ================= STORAGE & MEMORY =================
            [
                'category_slug' => 'storage-and-memory',
                'name' => 'DataGlide Dual OTG USB 3.1 & Type-C Flash Drive',
                'slug' => 'dataglide-dual-otg-usb-type-c-flash-drive',
                'price' => 1250.00,
                'sale_price' => 990.00,
                'stock' => 40,
                'short_description' => 'Swivel 2-in-1 Type-C + USB 3.1 connectors, up to 150MB/s read speeds, metal shockproof body.',
                'description' => "Seamlessly transfer files between your Android phone, iPad, laptop, and PC without cables or internet. High-grade flash controller provides sustained transfer speeds for 4K video, photos, and music.\n\nKey Highlights:\n- 2-in-1 Dual interfaces: Reversible USB Type-C and traditional USB-A 3.1\n- Read speeds up to 150MB/s for instant large file moving\n- 360-degree swivel zinc alloy metal protection cap\n- Waterproof, dustproof, and X-ray resistant",
                'material' => 'Zinc Alloy Unibody Metal Casing',
                'fabric_details' => 'Warranty: 3 Years Official Replacement Warranty',
                'care_instructions' => 'Format with exFAT for cross-platform compatibility.',
                'sizes' => ['64GB', '128GB'],
                'colors' => ['Titanium Silver'],
                'featured_image' => 'product/Storage & Memory/Pen Drive/Pen_Drive (1).jpg',
                'images' => [
                    'product/Storage & Memory/Pen Drive/Pen_Drive (1).jpg',
                    'product/Storage & Memory/Pen Drive/Pen_Drive (2).jpg',
                    'product/Storage & Memory/Pen Drive/Pen_Drive (3).jpg',
                ],
                'is_featured' => true,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
            [
                'category_slug' => 'storage-and-memory',
                'name' => 'ProSpeed Class 10 High-Endurance MicroSD Card with Adapter',
                'slug' => 'prospeed-class-10-microsd-card',
                'price' => 950.00,
                'sale_price' => 790.00,
                'stock' => 50,
                'short_description' => 'UHS-I U3 V30 rating, 100MB/s read speed, 4K UHD video recording, ideal for phones, dashcams & drones.',
                'description' => "Expand storage for your smartphone, action camera, drone, CCTV, or gaming console. Built with high-endurance MLC flash cells engineered to record thousands of continuous hours.\n\nKey Highlights:\n- Up to 100MB/s Read and 60MB/s Write performance\n- V30 video speed class supports uninterrupted 4K UHD video capture\n- A1 App Performance rated for fast mobile gaming and app launches\n- Includes full-size SD adapter for laptop and camera card slots",
                'material' => 'Silicon Semiconductor with Protective Coating',
                'fabric_details' => 'Warranty: 5 Years Limited Replacement Warranty',
                'care_instructions' => 'Shockproof, temperature-proof, waterproof, and X-ray proof.',
                'sizes' => ['32GB', '64GB', '128GB'],
                'colors' => ['Black / Red Gold'],
                'featured_image' => 'product/Storage & Memory/SD Card/SD_Card (1).jpg',
                'images' => [
                    'product/Storage & Memory/SD Card/SD_Card (1).jpg',
                    'product/Storage & Memory/SD Card/SD_Card (2).jpg',
                    'product/Storage & Memory/SD Card/SD_Card (3).jpg',
                ],
                'is_featured' => false,
                'is_trending' => true,
                'is_new_arrival' => true,
                'is_bestseller' => true,
            ],
        ];

        foreach ($products as $pData) {
            $catSlug = $pData['category_slug'];
            unset($pData['category_slug']);

            $images = $pData['images'] ?? [];
            unset($pData['images']);

            $catId = $categories[$catSlug]->id ?? $categories['audio-and-earphones']->id;

            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                array_merge($pData, [
                    'category_id' => $catId,
                    'title' => $pData['name'],
                    'gender' => 'unisex',
                    'is_active' => true,
                ])
            );

            // Clean old product images & re-add
            ProductImage::where('product_id', $product->id)->delete();
            foreach ($images as $idx => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img,
                    'is_primary' => ($idx === 0),
                    'sort_order' => $idx,
                ]);
            }

            // Add verified reviews
            Review::updateOrCreate([
                'product_id' => $product->id,
                'customer_email' => 'tanzim@example.com',
            ], [
                'user_id' => $customer?->id,
                'customer_name' => 'Tanzim Hasan',
                'rating' => 5,
                'comment' => 'Outstanding build quality and 100% genuine product. Tested with my phone immediately, arrived in Natore within 24 hours!',
                'is_approved' => true,
            ]);

            Review::updateOrCreate([
                'product_id' => $product->id,
                'customer_email' => 'sharif@example.com',
            ], [
                'user_id' => null,
                'customer_name' => 'Shariful Islam',
                'rating' => 5,
                'comment' => 'Excellent customer support from Zahid Telecom & Stationary. Fast charging and performance work exactly as advertised.',
                'is_approved' => true,
            ]);
        }

        // 3. Hero Banners for Zahid Telecom & Stationary
        $banners = [
            [
                'title' => 'Mobile Accessories & Electronics',
                'subtitle' => '100% Original Products • Best Quality Guaranteed • Fast Delivery All Over BD',
                'tag' => 'ZAHID TELECOM OFFICIAL',
                'button_text' => 'Shop All Accessories',
                'button_url' => '/shop',
                'image_path' => 'hero/hero_banner.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Gadgets & Accessories',
                'subtitle' => 'Upgrade Your Everyday Work, Audio & Mobile Setup with Authentic Gear',
                'tag' => 'PREMIUM TECH 2026',
                'button_text' => 'Explore Gadgets',
                'button_url' => '/shop',
                'image_path' => 'hero/hero_banner1.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Smart Tech & Genuine Essentials',
                'subtitle' => 'All Your Tech Needs, One Trusted Shop — Quality You Deserve, Service You Can Trust',
                'tag' => 'TRUSTED TECH STORE',
                'button_text' => 'Browse Authentic Gear',
                'button_url' => '/shop',
                'image_path' => 'hero/hero_banner2.png',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        Banner::truncate();
        foreach ($banners as $b) {
            Banner::create($b);
        }

        // 4. Tech Guides & Buying Stories (Lookbooks)
        $lookbooks = [
            [
                'title' => 'The Ultimate Mobile Gaming Setup 2026',
                'slug' => 'ultimate-mobile-gaming-setup-2026',
                'season' => 'Pro Gamer Edition',
                'excerpt' => 'Master 6-finger claw gameplay with mechanical triggers, active cooling fans, and ultra-low latency earphones.',
                'content' => "Competitive mobile esports demand millisecond accuracy and zero thermal throttling. In this guide, our tech team at Zahid Telecom & Stationary breaks down the ideal setup for PUBG Mobile, Free Fire, and Warzone.\n\nFrom high-velocity magnetic cooling fans to 3.5mm L-shaped gaming earphones that keep your hands free from cord drag, discover the gear that will take your K/D ratio to champion tiers.",
                'image_path' => 'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (2).jpg',
                'cover_image' => 'product/Mobile & Smartphone Accessories/Mobile Gaming Controller/Mobile_Gaming_Controller (2).jpg',
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Fast Charging 101: GaN Adapters vs Standard Chargers',
                'slug' => 'fast-charging-101-gan-adapters-guide',
                'season' => 'Tech Insights 2026',
                'excerpt' => 'Why Gallium Nitride (GaN) is replacing silicon and how to pick the safest high-wattage charger for your devices.',
                'content' => "Traditional silicon chargers generate significant heat at high wattages, leading to bulky bricks. GaN (Gallium Nitride) technology conducts electrons 1,000 times more efficiently, allowing smaller 65W and 100W chargers that run remarkably cooler.\n\nLearn how Power Delivery (PD) and PPS protocols safeguard your battery life while cutting charge times in half.",
                'image_path' => 'product/Chargers & Power/Chargers_Power (2).jpg',
                'cover_image' => 'product/Chargers & Power/Chargers_Power (2).jpg',
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Everyday Carry (EDC) Tech Essentials for Commuters',
                'slug' => 'everyday-carry-tech-essentials-guide',
                'season' => 'EDC Guide 2026',
                'excerpt' => 'Compact power banks, magnetic car mounts, and dual OTG drives to keep you productive everywhere in Bangladesh.',
                'content' => 'Whether commuting through Natore or traveling nationwide, having a streamlined EDC tech kit prevents frantic searches for wall sockets and messy cords. Explore our top recommended pocket-friendly accessories built for everyday durability.',
                'image_path' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (2).jpg',
                'cover_image' => 'product/Power Bank & Portable Power/Power_Bank_Portable_Power (2).jpg',
                'is_published' => true,
                'sort_order' => 3,
            ],
        ];

        Lookbook::truncate();
        foreach ($lookbooks as $lb) {
            Lookbook::create($lb);
        }

        // 5. Promotional Coupons
        Coupon::updateOrCreate(['code' => 'ZTS10'], [
            'type' => 'percent',
            'value' => 10.00,
            'min_spend' => 1000.00,
            'max_uses' => 500,
            'uses_count' => 8,
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'ZTM10'], [
            'type' => 'percent',
            'value' => 10.00,
            'min_spend' => 1000.00,
            'max_uses' => 500,
            'uses_count' => 8,
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'GADGET50'], [
            'type' => 'fixed',
            'value' => 50.00,
            'min_spend' => 500.00,
            'max_uses' => 1000,
            'uses_count' => 15,
            'expires_at' => now()->addMonths(12),
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'FREESHIP'], [
            'type' => 'fixed',
            'value' => 60.00,
            'min_spend' => 1500.00,
            'max_uses' => 300,
            'uses_count' => 12,
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);
    }
}

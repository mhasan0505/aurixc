<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WomensClothingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();

        // 1. Create or Update 6 Authentic Women's Traditional Categories
        $categoriesConfig = [
            [
                'name' => 'Exclusive 3-Piece Collection',
                'slug' => 'three-piece-collection',
                'description' => 'Elegantly crafted traditional 3-piece salwar kameez, lawn suits, and organza dupatta ensembles for weddings & festivities.',
                'image' => 'product/womens_clothings/Owmens Clothing (1).webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Designer 2-Piece Suits',
                'slug' => 'two-piece-suits',
                'description' => 'Contemporary matching kurti and cigarette pant/dupatta sets designed for modern elegance and effortless daily grace.',
                'image' => 'product/womens_clothings/Sapphire RTW 2Pc  WinterCollection  Size XS, M, L Available..webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Chic Kurtis & Tunics',
                'slug' => 'kurtis-and-tunics',
                'description' => 'Artisanal single-piece short & long kurtis with delicate resham embroidery, block prints, and breathable styling.',
                'image' => 'product/womens_clothings/Floral Printed Short Kurti  Round Neck with Slit Stylish Kurta.webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Readymade Khaddar & Linen',
                'slug' => 'readymade-khaddar-suits',
                'description' => 'Comfortable all-season handloom suits with heritage block prints, textured weaves, and relaxed tailoring.',
                'image' => 'product/womens_clothings/Readymade Khaddar Suit.webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Festive & Party Wear',
                'slug' => 'festive-party-wear',
                'description' => 'Opulent traditional attire featuring delicate zari threadwork, resham highlights, and regal silhouettes for special occasions.',
                'image' => 'product/womens_clothings/Owmen  (32).webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Casual Cotton & Lawn',
                'slug' => 'casual-cotton-lawn',
                'description' => 'Breathable pure combed cotton and soft digital printed lawn suits for stylish, airy all-day comfort in tropical weather.',
                'image' => 'product/womens_clothings/cotton kurtas for women.webp',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        $categoryModels = [];
        foreach ($categoriesConfig as $catData) {
            $cat = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
            $categoryModels[$catData['slug']] = $cat;
        }

        // Deactivate old legacy categories & products so the website is dedicated to traditional dresses
        Category::whereNotIn('slug', array_keys($categoryModels))->update([
            'is_active' => false,
            'is_featured' => false,
        ]);

        $activeCatIds = collect($categoryModels)->pluck('id')->all();
        Product::whereNotIn('category_id', $activeCatIds)->update([
            'is_active' => false,
            'is_featured' => false,
        ]);

        // 2. Scan All Images from public/product/womens_clothings
        $dirPath = public_path('product/womens_clothings');
        if (! File::exists($dirPath)) {
            $dirPath = public_path('women clothing');
        }

        $files = File::exists($dirPath) ? File::files($dirPath) : [];

        // Title and description templates for realistic women traditional apparel
        $traditionalTitles = [
            'Exclusive 3-Piece Collection' => [
                'Imperial Resham Embroidered Lawn 3-Piece Suit',
                'Gul Ahmed Digital Printed Swiss Lawn 3-Piece',
                'Aarong Heritage Handloom Cotton 3-Piece Kameez',
                'Multani Chunri Hand-Dyed 3-Piece Ensemble',
                'Kashmiri Aari Needlework Georgette 3-Piece',
                'Lavender Mist Floral Lawn 3-Piece with Chiffon Dupatta',
                'Emerald Royal Zari Embroidered 3-Piece Suit',
                'Crimson Gold Festive Organza 3-Piece Kameez',
                'Monochrome Classic Block Print 3-Piece Cotton Suit',
                'Blush Pink Chanderi Silk 3-Piece Salwar Set',
                'Ocean Blue Printed Slub Cotton 3-Piece',
                'Mustard Amber Festive Resham 3-Piece Dress',
                'Teal Blossom Pure Cotton Lawn 3-Piece',
                'Vintage Ivory Threadwork 3-Piece Salwar Kameez',
                'Deep Plum Embroidered Jacquard 3-Piece',
                'Sunshine Yellow Hand-Block 3-Piece Lawn Set',
            ],
            'Designer 2-Piece Suits' => [
                'Sapphire RTW 2-Piece Contemporary Kurti & Trouser',
                'Modern Pastel Floral 2-Piece Kurti & Pant Set',
                'Indigo Chevron Printed Cotton 2-Piece Set',
                'Agha Noor Inspired Organza Yoke 2-Piece',
                'Beige Linen Straight Kurti with Cigarette Pant',
                'Olive Green Minimalist 2-Piece Casual Suit',
                'Dusty Rose Kurti with Printed Voile Dupatta',
                'Classic Monochrome Check 2-Piece Kurti Set',
                'Peach Blossom Cotton Silk 2-Piece Co-Ord',
                'Charcoal Grey Resham Embroidered 2-Piece',
                'Terracotta Geometric Printed 2-Piece Ensemble',
                'Sky Breeze Printed Lawn 2-Piece Suit',
                'Maroon Elegance Pintuck 2-Piece Set',
            ],
            'Chic Kurtis & Tunics' => [
                'Floral Printed Short Kurti with Round Neck Slit',
                'Hand-Embroidered Artisanal Pure Cotton Short Kurti',
                'Indigo Paisley Traditional Cotton Kurti with Lace Trims',
                'Brown Aesthetic Pure Cotton Everyday Kurti',
                'Cotton Printed Flared A-Line Casual Kurti',
                'Sapphire RTW Ready-to-Wear Floral Tunic',
                'Ruby Red Resham Embroidered Festive Kurti',
                'Blush Pink Summer Comfort Indian Kurta',
                'Mint Green Botanical Print Cotton Kurti',
                'Sunset Orange Bohemian Tassel Short Kurti',
                'Classic Navy Slit Neckline Cotton Tunic',
                'Lavender Garden Printed Everyday Kurta',
            ],
            'Readymade Khaddar & Linen' => [
                'Readymade Handspun Winter Khaddar 3-Piece Suit',
                'Textured Earthy Khaddar Kurti & Shawl Set',
                'Rust Orange Handloom Khaddar 2-Piece Suit',
                'Deep Forest Green Woven Khaddar Ensemble',
                'Heritage Weave Khaddar Printed Salwar Kameez',
                'Coffee Brown Linen-Khaddar Fusion Dress',
                'Vintage Khaddar Suit with Embroidered Neckline',
                'Charcoal Warm Khaddar Daily Wear 3-Piece',
            ],
            'Festive & Party Wear' => [
                'Royal Zari & Sequence Embroidered Festive 3-Piece',
                'Opulent Velvet Trimmed Partywear Salwar Suit',
                'Majestic Gold Zardosi Organza Festive Kameez',
                'Midnight Obsidian Festive Georgette 3-Piece',
                'Rose Gold Shimmer Festive Lawn Ensemble',
                'Maroon Mughal Heritage Embroidered 3-Piece',
                'Lilac Symphony Hand-Embellished Festive Kameez',
                'Ruby Crimson Grand Celebration 3-Piece Suit',
            ],
            'Casual Cotton & Lawn' => [
                'Pure Combed Cotton Summer Office & College Kurta',
                'Breeze Pastel Printed Lawn Everyday 3-Piece',
                'Soft Sunshine Cotton Printed Daily Suit',
                'Aqua Green Breathable Lawn Casual Ensemble',
                'Lilac Bloom Pure Cotton Relaxed Fit Dress',
                'Dotted Monotone Pure Cotton Summer Kurta',
                'Peachy Coral Daily Wear Lawn 2-Piece',
                'Earthy Clay Hand-Block Printed Cotton Kameez',
            ],
        ];

        // Specific price mapping: strictly between 800 and 1500 Taka!
        $pricingTiers = [
            // [regular_price, sale_price or null]
            [850.00, null],
            [890.00, 820.00],
            [950.00, 890.00],
            [990.00, null],
            [1050.00, 950.00],
            [1100.00, null],
            [1150.00, 990.00],
            [1190.00, 1050.00],
            [1200.00, null],
            [1250.00, 1100.00],
            [1290.00, 1150.00],
            [1350.00, 1190.00],
            [1390.00, 1250.00],
            [1450.00, 1290.00],
            [1490.00, 1350.00],
            [1500.00, 1390.00],
        ];

        $materials = [
            '100% Pure Combed Cotton with Voile Dupatta',
            'Premium Digital Printed Swiss Lawn & Chiffon Dupatta',
            'Handspun Textured Khaddar with Warm Finish',
            'Lightweight Linen Cotton with Slub Texture',
            'Pure Cotton Silk with Resham Threadwork',
            'Soft Breathable Georgette with Cotton Lining',
            'Fine Viscose Rayon with Artisanal Lace Trims',
        ];

        $fabricsDetails = [
            'Top (Kameez): 2.5 Meters Pure Fabric | Bottom (Shalwar): 2.25 Meters | Dupatta: 2.5 Meters Light Drape',
            'Kurti: 2.25 Meters Digital Print | Trouser: 2.0 Meters Matching Solid Tone',
            'Full Stitched Ready-to-Wear | Soft Inner Lining Attached | Overlocked Finishing',
            'Semi-Stitched Suit with Pre-Embroidered Neckline & Border Lace',
        ];

        $careInstructions = 'Gentle machine wash with mild detergent or dry clean recommended. Do not bleach. Dry in shade inside out. Warm iron on reverse.';

        $colorPalettes = [
            ['Blush Pink', 'Ivory Cream', 'Rose Gold'],
            ['Emerald Green', 'Forest Teal', 'Antique Gold'],
            ['Crimson Red', 'Maroon Wine', 'Golden Zari'],
            ['Sky Blue', 'Pastel Aqua', 'White Pearl'],
            ['Mustard Yellow', 'Ochre Amber', 'Charcoal'],
            ['Lavender Mist', 'Lilac Purple', 'Soft Silver'],
            ['Midnight Black', 'Classic Monochrome', 'Ivory'],
            ['Earthy Mocha', 'Terracotta Rust', 'Sand Beige'],
        ];

        $createdProducts = [];

        foreach ($files as $index => $file) {
            $filename = $file->getFilename();
            $relativePath = 'product/womens_clothings/'.$filename;

            // Determine category matching by filename hints or round-robin
            $filenameLower = strtolower($filename);
            $selectedCatSlug = null;

            if (str_contains($filenameLower, 'khaddar')) {
                $selectedCatSlug = 'readymade-khaddar-suits';
            } elseif (str_contains($filenameLower, 'kurti') || str_contains($filenameLower, 'kurta')) {
                if (str_contains($filenameLower, '2pc') || str_contains($filenameLower, '2-piece') || str_contains($filenameLower, '2 pc')) {
                    $selectedCatSlug = 'two-piece-suits';
                } else {
                    $selectedCatSlug = 'kurtis-and-tunics';
                }
            } elseif (str_contains($filenameLower, '2pc') || str_contains($filenameLower, '2-piece')) {
                $selectedCatSlug = 'two-piece-suits';
            } elseif (str_contains($filenameLower, 'festive') || str_contains($filenameLower, 'party') || str_contains($filenameLower, 'indian kurta')) {
                $selectedCatSlug = 'festive-party-wear';
            } elseif (str_contains($filenameLower, 'cotton') || str_contains($filenameLower, 'office')) {
                $selectedCatSlug = 'casual-cotton-lawn';
            } else {
                // Round robin across traditional categories with emphasis on 3-piece and 2-piece
                $weightedSlugs = [
                    'three-piece-collection',
                    'three-piece-collection',
                    'two-piece-suits',
                    'two-piece-suits',
                    'kurtis-and-tunics',
                    'readymade-khaddar-suits',
                    'festive-party-wear',
                    'casual-cotton-lawn',
                ];
                $selectedCatSlug = $weightedSlugs[$index % count($weightedSlugs)];
            }

            $category = $categoryModels[$selectedCatSlug];

            // Product Title Generation
            $titlesPool = $traditionalTitles[$category->name] ?? $traditionalTitles['Exclusive 3-Piece Collection'];
            $baseTitle = $titlesPool[$index % count($titlesPool)];
            $productTitle = $baseTitle.' - Vol. '.($index + 1);

            // Give specific custom titles for clearly named files
            if (str_contains($filenameLower, 'readymade khaddar suit')) {
                $productTitle = 'Readymade Handspun Khaddar 3-Piece Suit';
            } elseif (str_contains($filenameLower, 'sapphire rtw 2pc')) {
                $productTitle = 'Sapphire RTW 2-Piece Winter Luxury Suit';
            } elseif (str_contains($filenameLower, 'sapphire rtw 1pc')) {
                $productTitle = 'Sapphire RTW Single Piece Lawn Kurti';
            } elseif (str_contains($filenameLower, 'pink colour indian kurta')) {
                $productTitle = 'Blush Pink Indian Style Festive Embroidered Kurta';
            } elseif (str_contains($filenameLower, 'red colour indian kurta')) {
                $productTitle = 'Imperial Crimson Red Indian Festive Kurti';
            } elseif (str_contains($filenameLower, 'short kurti for women')) {
                $productTitle = 'Bohemian Floral Short Kurti for Women';
            } elseif (str_contains($filenameLower, 'brown aesthetic kurti')) {
                $productTitle = 'Mocha Aesthetic Pure Cotton Kurti';
            } elseif (str_contains($filenameLower, 'indigo paisley')) {
                $productTitle = 'Indigo Paisley Cotton Kurti with Delicate Lace';
            } elseif (str_contains($filenameLower, 'floral printed cotton short')) {
                $productTitle = 'Botanical Bloom Cotton Short Kurta';
            }

            $tier = $pricingTiers[$index % count($pricingTiers)];
            $price = $tier[0];
            $salePrice = $tier[1];

            // Ensure strictly within 800 - 1500 taka
            $price = max(800.00, min(1500.00, $price));
            if ($salePrice !== null) {
                $salePrice = max(800.00, min(1500.00, $salePrice));
                if ($salePrice >= $price) {
                    $salePrice = null;
                }
            }

            $productSlug = Str::slug($productTitle).'-'.($index + 1);
            $sku = 'AFH-W'.str_pad($index + 1, 4, '0', STR_PAD_LEFT);

            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'slug' => $productSlug,
                    'name' => $productTitle,
                    'title' => $productTitle,
                    'short_description' => 'Graceful Bangladeshi women’s traditional attire made with breathable premium fabric, refined embroidery, and comfortable styling.',
                    'description' => "Indulge in authentic traditional craftsmanship tailored for modern Bangladeshi women. Each piece from Ashiqur Fashion House is cut to ensure all-day drape, breathable comfort, and effortless charm whether worn for university, work, family gatherings, or grand celebrations.\n\nCrafted with high-thread-count cotton weaves, careful interlock stitching, and vivid colourfast prints that endure wash after wash.",
                    'gender' => 'women',
                    'material' => $materials[$index % count($materials)],
                    'fabric_details' => $fabricsDetails[$index % count($fabricsDetails)],
                    'care_instructions' => $careInstructions,
                    'price' => $price,
                    'sale_price' => $salePrice,
                    'cost_price' => round($price * 0.55, 2),
                    'stock' => rand(15, 60),
                    'sizes' => ['36 (S)', '38 (M)', '40 (L)', '42 (XL)', '44 (XXL)'],
                    'colors' => $colorPalettes[$index % count($colorPalettes)],
                    'featured_image' => $relativePath,
                    'is_featured' => ($index % 4 === 0),
                    'is_trending' => ($index % 3 === 0),
                    'is_new_arrival' => ($index % 2 === 0),
                    'is_bestseller' => ($index % 5 === 0),
                    'is_active' => true,
                ]
            );

            // Add Product Image
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'image_path' => $relativePath],
                [
                    'sort_order' => 0,
                ]
            );

            // Seed authentic reviews for top products
            if ($index % 3 === 0) {
                $reviewsPool = [
                    [
                        'name' => 'Farhana Yasmin',
                        'rating' => 5,
                        'comment' => 'The fabric is exceptionally soft and comfortable for daily wear. The embroidery finish is top-notch!',
                    ],
                    [
                        'name' => 'Nusrat Jahan',
                        'rating' => 5,
                        'comment' => 'Received exactly what I ordered within 2 days in Dhaka. Color is vibrant and fitting is spot on.',
                    ],
                    [
                        'name' => 'Sadia Afrin',
                        'rating' => 5,
                        'comment' => 'Beautiful dress! The dupatta is lovely and the material feels premium. Worth every taka.',
                    ],
                    [
                        'name' => 'Tasnuva Chowdhury',
                        'rating' => 5,
                        'comment' => 'Bought this 3-piece for a family event and got so many compliments. Perfect summer festive wear.',
                    ],
                ];

                $r = $reviewsPool[$index % count($reviewsPool)];
                Review::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'customer_name' => $r['name'],
                    ],
                    [
                        'user_id' => $customer?->id,
                        'customer_email' => strtolower(str_replace(' ', '', $r['name'])).'@example.com',
                        'rating' => $r['rating'],
                        'comment' => $r['comment'],
                        'is_approved' => true,
                    ]
                );
            }

            $createdProducts[] = $product;
        }

        // 3. Update Hero Banners to Dedicated Women's Traditional Collections
        $banners = [
            [
                'title' => 'Festive Lawn & Cotton 3-Piece Ensembles',
                'subtitle' => 'Handcrafted delicate resham embroidery, ethereal digital prints, and soft chiffon dupattas.',
                'tag' => 'Traditional Festive 2026',
                'button_text' => 'Explore 3-Piece Collection',
                'button_url' => '/shop?category=three-piece-collection',
                'image_path' => 'product/womens_clothings/Owmens Clothing (1).webp',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Chic Ready-to-Wear 2-Piece Suits',
                'subtitle' => 'Contemporary matching kurti and cigarette trousers tailored for modern elegance and effortless daily luxury.',
                'tag' => 'Everyday Glamour',
                'button_text' => 'Shop 2-Piece Suits',
                'button_url' => '/shop?category=two-piece-suits',
                'image_path' => 'product/womens_clothings/Sapphire RTW 2Pc  WinterCollection  Size XS, M, L Available..webp',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Handspun Khaddar & Festive Kurtis',
                'subtitle' => 'Traditional textured handloom weaves, floral kurtas, and artisanal block print silhouettes.',
                'tag' => 'Artisan Handloom Edit',
                'button_text' => 'Discover Kurtis & Khaddar',
                'button_url' => '/shop?category=readymade-khaddar-suits',
                'image_path' => 'product/womens_clothings/Readymade Khaddar Suit.webp',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['sort_order' => $b['sort_order']], $b);
        }
    }
}

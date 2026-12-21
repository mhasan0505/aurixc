<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aurixc | Modern Fashion, Electronics, Crockeries & Cosmetics')</title>
    <meta name="description" content="@yield('meta_description', 'Aurixc — Modern multi-category e-commerce destination for curated Fashion, precision Electronics, artisanal Crockeries, and clean Cosmetics.')">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind CSS CDN Fallback for Dynamic Utility Classes -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                container: {
                    center: true,
                    padding: {
                        DEFAULT: '1rem',
                        sm: '1.5rem',
                        lg: '2rem',
                    },
                },
                extend: {
                    colors: {
                        primary: '#0f172a',
                        brand: {
                            DEFAULT: '#F1C207',
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#F1C207',
                            600: '#dfb204',
                            700: '#b89104',
                            800: '#854d0e',
                            900: '#713f12',
                        },
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }
        .light-card-shadow {
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -2px rgba(15, 23, 42, 0.03);
        }
        .light-card-hover {
            transition: all 0.25s ease;
        }
        .light-card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px -6px rgba(15, 23, 42, 0.10), 0 4px 10px -2px rgba(15, 23, 42, 0.05);
        }
        ::selection {
            background-color: #F1C207;
            color: #0f172a;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-stone-50/70 text-slate-800 font-sans antialiased selection:bg-[#F1C207] selection:text-slate-950 flex flex-col min-h-screen overflow-x-hidden">

    <!-- Top Announcement & Hotline Bar -->
    <x-top-bar />

    <!-- Main Navigation Header -->
    <x-navbar />

    <!-- Flash Notifications -->
    <x-flash-messages />

    <!-- Main Content -->
    <main class="grow">
        @yield('content')
    </main>

    <!-- Aurixc Storefront Footer -->
    <x-footer />

    @yield('scripts')
</body>
</html>

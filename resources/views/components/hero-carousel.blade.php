@props([
    'banners' => collect(),
])

@php
    $slides = $banners->isNotEmpty() ? $banners->map(function ($banner) {
        return [
            'id' => $banner->id,
            'image' => $banner->image_path,
            'title' => $banner->title,
            'subtitle' => $banner->subtitle,
            'tag' => $banner->tag,
            'button_text' => $banner->button_text ?: 'Shop Now',
            'button_url' => $banner->button_url ?: route('shop.index'),
        ];
    }) : collect([
        [
            'id' => 1,
            'image' => asset('images/aurixc/hero-main.jpg'),
            'title' => 'Curated Modern Living — All in One Store',
            'subtitle' => 'Fashion, Precision Electronics, Artisan Crockeries & Clean Cosmetics.',
            'tag' => 'AURIXC 2026 COLLECTION',
            'button_text' => 'Explore Catalog',
            'button_url' => route('shop.index'),
        ],
        [
            'id' => 2,
            'image' => asset('images/aurixc/hero-fashion-cosmetics.jpg'),
            'title' => 'Tailored Fashion & Botanical Beauty',
            'subtitle' => 'Belgian linen tailoring, full-grain leather, and dermatologist-backed skincare.',
            'tag' => 'FASHION & COSMETICS',
            'button_text' => 'Shop Fashion & Beauty',
            'button_url' => route('shop.index', ['category' => 'fashion']),
        ],
        [
            'id' => 3,
            'image' => asset('images/aurixc/hero-electronics-crockeries.jpg'),
            'title' => 'Smart Electronics & Artisanal Crockeries',
            'subtitle' => 'Upgrade your workspace audio and elevate your dining table with kiln-fired stoneware.',
            'tag' => 'ELECTRONICS & CROCKERIES',
            'button_text' => 'Shop Home & Tech',
            'button_url' => route('shop.index', ['category' => 'crockeries']),
        ],
    ]);

    $totalSlides = $slides->count();
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6 pb-2 sm:pb-4" aria-label="Featured Hero Showcase">
    <!-- Carousel Main Viewport -->
    <div id="hero-carousel"
         class="relative w-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border border-slate-200/90 bg-slate-950 group/carousel select-none aspect-[16/9] sm:aspect-[21/9] lg:aspect-[23/9] min-h-[240px] xs:min-h-[280px] sm:min-h-[380px] md:min-h-[440px] lg:min-h-[500px]"
         role="region"
         aria-roledescription="carousel"
         aria-label="Promotions and Featured Gadgets">

        <!-- Slides Wrapper -->
        <div class="relative w-full h-full overflow-hidden">
            @foreach($slides as $index => $slide)
                <div class="hero-slide absolute inset-0 w-full h-full transition-all duration-700 ease-out will-change-[opacity,transform] {{ $index === 0 ? 'opacity-100 scale-100 z-10 pointer-events-auto' : 'opacity-0 scale-[1.02] z-0 pointer-events-none' }}"
                     data-slide-index="{{ $index }}"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $slide['title'] }} ({{ $index + 1 }} of {{ $totalSlides }})">

                    <a href="{{ $slide['button_url'] }}"
                       class="block w-full h-full relative overflow-hidden group/slide cursor-pointer"
                       title="{{ $slide['title'] }} - {{ $slide['subtitle'] }}">

                        <!-- High-Definition Hero Banner Image -->
                        <img src="{{ $slide['image'] }}"
                             alt="{{ $slide['title'] }}"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                             fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                             decoding="async"
                             class="w-full h-full object-cover object-center group-hover/slide:scale-[1.015] transition-transform duration-1000 ease-out select-none">

                        <!-- Subtle Left-to-Right Editorial Contrast Scrim for Headline & CTA -->
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/35 to-transparent pointer-events-none"></div>

                        <!-- Editorial Slide Copy & CTA Overlay -->
                        <div class="absolute inset-y-0 left-0 flex flex-col justify-end sm:justify-center p-5 sm:p-10 lg:p-14 max-w-xl z-10 space-y-2.5 sm:space-y-4">
                            @if(!empty($slide['tag']))
                                <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white font-mono text-[10px] sm:text-[11px] tracking-widest uppercase font-bold shadow-lg inline-flex items-center gap-1.5 w-fit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#F1C207]"></span>
                                    {{ $slide['tag'] }}
                                </span>
                            @endif

                            <h1 class="font-heading text-xl sm:text-3xl lg:text-5xl font-black text-white tracking-tight leading-[1.1] drop-shadow-sm">
                                {{ $slide['title'] }}
                            </h1>

                            @if(!empty($slide['subtitle']))
                                <p class="hidden sm:block text-xs sm:text-sm lg:text-base text-slate-200 font-normal leading-relaxed max-w-md">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif

                            <div class="pt-1">
                                <span class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 text-xs font-black uppercase tracking-wider shadow-lg transition-transform duration-200 group-hover/slide:translate-x-1">
                                    <span>{{ $slide['button_text'] }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Floating Slide Counter Pill (Top Right) -->
        <div class="absolute top-3 sm:top-5 right-3 sm:right-6 z-20 px-3 py-1 rounded-full bg-slate-950/65 backdrop-blur-md border border-white/20 text-white text-[10px] sm:text-xs font-mono font-bold tracking-widest flex items-center gap-2 shadow-xl pointer-events-none">
            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span id="hero-counter">01 / {{ sprintf('%02d', $totalSlides) }}</span>
        </div>

        <!-- Navigation Chevrons (Prev / Next Buttons) -->
        <button type="button"
                id="hero-prev-btn"
                class="absolute left-2.5 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-slate-950/40 hover:bg-slate-900/90 text-white backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-200 opacity-80 sm:opacity-0 group-hover/carousel:opacity-100 hover:scale-110 shadow-xl focus:opacity-100 focus:outline-none"
                aria-label="Previous slide">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>

        <button type="button"
                id="hero-next-btn"
                class="absolute right-2.5 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-slate-950/40 hover:bg-slate-900/90 text-white backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-200 opacity-80 sm:opacity-0 group-hover/carousel:opacity-100 hover:scale-110 shadow-xl focus:opacity-100 focus:outline-none"
                aria-label="Next slide">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        <!-- Floating Navigation Indicator Island (Bottom Center / Right) -->
        <div class="absolute bottom-3 sm:bottom-6 right-3 sm:right-8 z-20 flex items-center gap-2 p-1.5 rounded-full bg-slate-950/65 backdrop-blur-md border border-white/20 shadow-xl">
            <!-- Autoplay Pause / Play Toggle -->
            <button type="button"
                    id="hero-toggle-play-btn"
                    class="w-6 h-6 rounded-full flex items-center justify-center text-white/80 hover:text-white transition focus:outline-none"
                    aria-label="Pause slide auto-rotation"
                    title="Pause / Resume Rotation">
                <svg id="hero-pause-icon" class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                <svg id="hero-play-icon" class="w-3 h-3 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </button>

            <div class="h-3 w-px bg-white/25"></div>

            <!-- Slide Indicator Buttons -->
            <div class="flex items-center gap-1.5 sm:gap-2 px-1">
                @foreach($slides as $index => $slide)
                    <button type="button"
                            class="hero-indicator-btn relative h-2 rounded-full transition-all duration-300 focus:outline-none overflow-hidden {{ $index === 0 ? 'w-8 sm:w-10 bg-white/30' : 'w-2 sm:w-2.5 bg-white/40 hover:bg-white/70' }}"
                            data-target-index="{{ $index }}"
                            aria-label="Switch to slide {{ $index + 1 }}">
                        <span class="hero-indicator-progress absolute inset-0 bg-white rounded-full transition-all duration-300 {{ $index === 0 ? 'w-full' : 'w-0' }}"></span>
                    </button>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- Lightweight, High-Performance Slider Engine -->
<script>
    (function () {
        const carousel = document.getElementById('hero-carousel');
        if (!carousel) return;

        const slides = carousel.querySelectorAll('.hero-slide');
        const indicators = carousel.querySelectorAll('.hero-indicator-btn');
        const prevBtn = document.getElementById('hero-prev-btn');
        const nextBtn = document.getElementById('hero-next-btn');
        const counter = document.getElementById('hero-counter');
        const togglePlayBtn = document.getElementById('hero-toggle-play-btn');
        const pauseIcon = document.getElementById('hero-pause-icon');
        const playIcon = document.getElementById('hero-play-icon');

        const total = slides.length;
        if (total <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
            return;
        }

        let currentIndex = 0;
        let autoplayInterval = 5000;
        let timer = null;
        let isPlaying = true;
        let touchStartX = 0;
        let touchEndX = 0;

        function updateSlide(targetIndex) {
            if (targetIndex === currentIndex) return;

            // Update Slide Visibility
            slides.forEach((slide, idx) => {
                if (idx === targetIndex) {
                    slide.classList.remove('opacity-0', 'scale-[1.02]', 'z-0', 'pointer-events-none');
                    slide.classList.add('opacity-100', 'scale-100', 'z-10', 'pointer-events-auto');
                } else {
                    slide.classList.remove('opacity-100', 'scale-100', 'z-10', 'pointer-events-auto');
                    slide.classList.add('opacity-0', 'scale-[1.02]', 'z-0', 'pointer-events-none');
                }
            });

            // Update Indicators
            indicators.forEach((btn, idx) => {
                const progress = btn.querySelector('.hero-indicator-progress');
                if (idx === targetIndex) {
                    btn.classList.remove('w-2', 'sm:w-2.5', 'bg-white/40');
                    btn.classList.add('w-8', 'sm:w-10', 'bg-white/30');
                    if (progress) {
                        progress.classList.remove('w-0');
                        progress.classList.add('w-full');
                    }
                } else {
                    btn.classList.remove('w-8', 'sm:w-10', 'bg-white/30');
                    btn.classList.add('w-2', 'sm:w-2.5', 'bg-white/40');
                    if (progress) {
                        progress.classList.remove('w-full');
                        progress.classList.add('w-0');
                    }
                }
            });

            // Update Counter
            if (counter) {
                const currentStr = String(targetIndex + 1).padStart(2, '0');
                const totalStr = String(total).padStart(2, '0');
                counter.textContent = currentStr + ' / ' + totalStr;
            }

            currentIndex = targetIndex;
        }

        function next() {
            const nextIdx = (currentIndex + 1) % total;
            updateSlide(nextIdx);
        }

        function prev() {
            const prevIdx = (currentIndex - 1 + total) % total;
            updateSlide(prevIdx);
        }

        function startAutoplay() {
            stopAutoplay();
            if (!isPlaying) return;
            timer = setInterval(next, autoplayInterval);
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        // Button Listeners
        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                prev();
                if (isPlaying) startAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                next();
                if (isPlaying) startAutoplay();
            });
        }

        // Indicator Clicks
        indicators.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const target = parseInt(btn.getAttribute('data-target-index'), 10);
                if (!isNaN(target)) {
                    updateSlide(target);
                    if (isPlaying) startAutoplay();
                }
            });
        });

        // Pause / Play Toggle
        if (togglePlayBtn) {
            togglePlayBtn.addEventListener('click', (e) => {
                e.preventDefault();
                isPlaying = !isPlaying;
                if (isPlaying) {
                    if (pauseIcon) pauseIcon.classList.remove('hidden');
                    if (playIcon) playIcon.classList.add('hidden');
                    startAutoplay();
                } else {
                    if (pauseIcon) pauseIcon.classList.add('hidden');
                    if (playIcon) playIcon.classList.remove('hidden');
                    stopAutoplay();
                }
            });
        }

        // Pause on Hover
        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', () => {
            if (isPlaying) startAutoplay();
        });

        // Touch Swipe Handling
        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoplay();
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) {
                    next();
                } else {
                    prev();
                }
            }
            if (isPlaying) startAutoplay();
        }, { passive: true });

        // Keyboard navigation when hovered/focused
        carousel.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prev();
                if (isPlaying) startAutoplay();
            } else if (e.key === 'ArrowRight') {
                next();
                if (isPlaying) startAutoplay();
            }
        });

        // Page visibility change to save resources
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else if (isPlaying) {
                startAutoplay();
            }
        });

        // Initial Start
        startAutoplay();
    })();
</script>

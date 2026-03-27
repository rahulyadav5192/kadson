<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>Kadsons - Blogs & Bespoke Metalcraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#3A6EA5',
                        'brand-heading': '#0F1E3A',
                        'brand-text': '#475569',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
            color: #475569;
        }

        .bg-hero-overlay {
            background: linear-gradient(rgba(15, 30, 58, 0.7), rgba(15, 30, 58, 0.7)), url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .footer-bg {
            background-color: #0a0a0a;
            color: white;
        }

        .btn-primary {
            background-color: #3A6EA5;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2e5a8a;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: #0F1E3A;
        }
    </style>
</head>

<body class="bg-white">

    @include('frontend.partials.site_header', ['activeNav' => 'blog'])


    <!-- MAIN CONTENT -->
    <main>

        <!-- BLOG LISTING PAGE -->
        <div id="listing-page">
            <!-- Hero Section -->
            <section
                class="relative h-[500px] flex items-center justify-center text-center text-white bg-hero-overlay px-4">
                <div class="max-w-3xl mt-12">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6 text-white">Blogs</h1>
                    <p class="text-lg md:text-xl text-gray-200 leading-relaxed font-light">
                        Artisan quality for corporate milestones. Discover our bespoke collection of luxury trophies and
                        executive gifts crafted with precision.
                    </p>
                </div>
            </section>

            <!-- Blog Sections -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div>
                    <h2 class="text-3xl font-bold mb-10 tracking-tight">Blogs</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-y-16 gap-x-10">
                        @forelse(($blogs ?? collect()) as $blog)
                            @php
                                $blogDetailSlug = !empty($blog->slug)
                                    ? $blog->slug
                                    : \Illuminate\Support\Str::slug($blog->blog_name ?: 'blog') . '-' . $blog->id;
                            @endphp
                            <a class="group cursor-pointer block" href="{{ route('blog.detail', ['slug' => $blogDetailSlug]) }}">
                                <div class="aspect-video bg-gray-100 mb-6 overflow-hidden rounded-sm">
                                    <img src="{{ !empty($blog->blog_image) ? asset('uploads/blogs/' . $blog->blog_image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                        alt="{{ $blog->blog_name }}"
                                        class="w-full h-full object-cover transition-transform group-hover:scale-105">
                                </div>
                                <div
                                    class="flex items-center text-[11px] font-bold text-brand-blue uppercase tracking-widest mb-3">
                                    <span>{{ !empty($blog->blog_date) ? \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') : 'LATEST' }}</span>
                                    <span class="mx-2 text-gray-300">•</span>
                                    <span>BLOG</span>
                                </div>
                                <h3 class="text-lg font-bold mb-3 uppercase leading-tight">{{ $blog->blog_name }}</h3>
                                <p class="text-brand-text text-sm leading-relaxed line-clamp-2">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $blog->short_description), 110) }}
                                </p>
                            </a>
                        @empty
                            <p class="text-brand-text col-span-full">No blogs available.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- BLOG DETAIL PAGE -->
        <div id="detail-page" class="hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-28">
                <button onclick="showPage('listing')"
                    class="bg-gray-100 hover:bg-gray-200 text-brand-heading px-5 py-2 rounded-full text-xs font-bold transition-all mb-10 flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i> Back to Blogs
                </button>

                <div class="mb-12">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight max-w-3xl">The Renaissance of <br><span
                            class="bg-blue-50 text-brand-blue px-2">Bespoke Metalcraft</span></h1>
                    <div
                        class="flex items-center space-x-6 text-[11px] font-bold text-brand-blue uppercase tracking-widest">
                        <span>Oct 24, 2023</span>
                        <span class="text-gray-300">•</span>
                        <span>8 Min read</span>
                        <span class="text-gray-300">•</span>
                        <span>1.2k views</span>
                    </div>
                </div>

                <div
                    class="w-full h-[600px] bg-brand-heading mb-16 flex items-center justify-center overflow-hidden rounded-sm">
                    <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&q=80&w=1200&h=600"
                        alt="Feature" class="w-full h-full object-cover opacity-90">
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                    <div class="lg:col-span-8">
                        <div
                            class="border-l-4 border-brand-blue pl-8 py-2 mb-12 italic text-brand-text leading-relaxed text-xl">
                            The shift from mass-produced trophies to artisan-led metalwork is redefining what it means
                            to be honored in the modern corporate landscape.
                        </div>
                        <div class="prose prose-lg max-w-none text-brand-text leading-relaxed space-y-10">
                            <div>
                                <h2 class="text-2xl font-bold mb-5">1. The Gravity of Brushed Brass</h2>
                                <p class="text-base">There is an undeniable psychological impact when an achiever holds
                                    a piece of solid brass. The weight signifies value and the vertical brush technique
                                    captures light in a way that feels architectural.</p>
                            </div>
                            <div class="bg-gray-50 p-10 border-l-4 border-brand-blue">
                                <span
                                    class="text-[10px] font-bold text-brand-blue uppercase tracking-widest block mb-3">TECHNICAL
                                    INSIGHT</span>
                                <p class="italic text-brand-heading text-lg">"The clarity of K9 optical crystal is
                                    measured by its refractive index. It interacts with its environment rather than just
                                    sitting on a desk."</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-4 space-y-12">
                        <div class="bg-gray-50 p-8 rounded-sm">
                            <h4 class="font-bold mb-4 text-brand-heading">Weekly Insights</h4>
                            <p class="text-sm text-brand-text mb-6">Get our latest trends in premium recognition
                                delivered to your inbox.</p>
                            <input type="email" placeholder="Email address"
                                class="w-full bg-white border border-gray-200 p-4 text-sm mb-4 outline-none focus:border-brand-blue transition-colors">
                            <button
                                class="w-full btn-primary p-4 text-xs font-bold uppercase tracking-widest rounded-full">Subscribe</button>
                        </div>

                        <div>
                            <h4 class="font-bold border-b border-gray-200 pb-3 mb-6 text-sm uppercase tracking-widest">
                                Categories</h4>
                            <ul class="space-y-4 text-sm font-medium">
                                <li
                                    class="flex justify-between items-center text-brand-text hover:text-brand-blue cursor-pointer transition-colors">
                                    <span>Material Science</span>
                                    <span class="text-xs font-bold">12</span>
                                </li>
                                <li class="flex justify-between items-center text-brand-blue font-bold cursor-pointer">
                                    <span>Design Trends</span>
                                    <span
                                        class="bg-brand-blue text-white w-5 h-5 flex items-center justify-center rounded-full text-[10px]">08</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA SECTION (SHARED) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center border-t border-gray-100 bg-cover bg-center rounded-2xl"
            style="background-image: linear-gradient(rgba(15, 30, 58, 0.75), rgba(15, 30, 58, 0.75)), url('{{ asset('Kadsons - Hero Images - Blog.webp') }}');">
            <h2 class="text-4xl font-bold mb-6 text-white uppercase tracking-tight">BEST FIT. BEST QUALITY. BEST
                MODEL SNEAKER</h2>
            <p class="max-w-2xl mx-auto text-gray-200 mb-12 leading-relaxed text-lg">
                We are the best choice for quality printing. Our dedicated staff works hard to provide excellent
                services and an exciting range of offers.
            </p>
            <div class="flex justify-center space-x-6">
                <a href="/products" class="btn-primary px-10 py-4 rounded-full text-sm font-bold uppercase tracking-widest inline-flex items-center justify-center">
                    Explore Products
                </a>
                <a href="{{ route('catalogues.list') }}"
                    class="bg-white border-2 border-brand-blue text-brand-blue px-10 py-4 rounded-full text-sm font-bold uppercase tracking-widest hover:bg-brand-blue hover:text-white transition-all inline-flex items-center justify-center">
                    View Catalog
                </a>
            </div>
        </section>

    </main>

    @include('frontend.partials.site_footer')

    <script>
        function showPage(pageId) {
            const listing = document.getElementById('listing-page');
            const detail = document.getElementById('detail-page');
            const nav = document.getElementById('main-nav');

            if (pageId === 'listing') {
                listing.classList.remove('hidden');
                detail.classList.add('hidden');
                nav.classList.add('text-white', 'absolute');
                nav.classList.remove('text-brand-heading', 'bg-white', 'relative', 'shadow-sm');
            } else {
                listing.classList.add('hidden');
                detail.classList.remove('hidden');
                nav.classList.add('text-brand-heading', 'bg-white', 'relative', 'shadow-sm');
                nav.classList.remove('text-white', 'absolute');
                // Ensure text elements in nav change color when nav background is white
                nav.querySelectorAll('h1, a:not(.btn-primary), i:not(.btn-primary i)').forEach(el => {
                    if (el.tagName === 'A' && !el.classList.contains('btn-primary')) {
                        el.classList.add('text-brand-text');
                    }
                });
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
            lucide.createIcons(); // Re-render icons if needed
        }

        window.onload = function () {
            lucide.createIcons();
        };
    </script>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const closeBtn = document.getElementById('close-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileBtn && closeBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                });

                closeBtn.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('flex');
                    document.body.style.overflow = '';
                });
            }
        });
    </script>

</body>

</html>
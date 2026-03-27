<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>Kadsons - Premium Product Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --brand-blue: #3A6EA5;
            --heading-dark: #0F1E3A;
            --text-small: #475569;
            --gold-accent: #D4AF37;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: var(--heading-dark);
        }

        .serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
        }

        .hero-overlay {
            background: linear-gradient(rgba(15, 30, 58, 0.9), rgba(15, 30, 58, 0.9)), url('{{ asset('Hero Images - Product Page.webp') }}');
            background-size: cover;
            background-position: center;
        }

        .product-card:hover .quick-view {
            opacity: 1;
        }

        .gold-accent {
            color: var(--gold-accent);
        }

        .footer-bg {
            background-color: #050a14;
            color: white;
        }

        .btn-primary {
            background-color: var(--brand-blue);
            color: white;
            transition: opacity 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .text-heading {
            color: var(--heading-dark);
        }

        .text-small {
            color: var(--text-small);
        }

        input[type="range"] {
            accent-color: var(--gold-accent);
        }

        .filter-section h3 {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--heading-dark);
        }

        .badge {
            font-size: 0.6rem;
            padding: 2px 8px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.05em;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="antialiased">
    @php
        $categoryMap = ($categories ?? collect())->keyBy('id');
        $subCategoryMap = ($subCategories ?? collect())->keyBy('id');
        $selectedCategories = collect($selectedCategories ?? [])->map(fn($id) => (int) $id)->all();
        $selectedSort = $selectedSort ?? 'recommended';
    @endphp

    @include('frontend.partials.site_header', ['activeNav' => 'products'])


    <!-- Hero Section -->
    <header class="hero-overlay h-[70vh] flex flex-col items-center justify-center text-center text-white px-4 pt-16 sm:pt-8">
        <h2 class="text-3xl sm:text-4xl md:text-7xl font-bold mb-4 sm:mb-6 max-w-4xl leading-tight">
            Our <span class="serif-italic font-normal">Premium</span> Product Collection
        </h2>
        <p class="text-sm sm:text-base md:text-xl opacity-80 max-w-2xl mb-8 sm:mb-10 font-light leading-relaxed px-2 sm:px-0">
            Artisan quality for corporate milestones. Discover our bespoke collection of luxury trophies and executive
            gifts crafted with precision.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <button type="button" onclick="document.getElementById('products-list').scrollIntoView({ behavior: 'smooth', block: 'start' });"
                class="bg-white text-[#0F1E3A] px-10 py-3 rounded-full font-bold hover:bg-opacity-90 transition-all inline-flex items-center justify-center">
                Explore Products
            </button>
            <a href="{{ route('catalogues.list') }}"
                class="border border-white/50 px-10 py-3 rounded-full font-bold hover:bg-white/10 transition-all inline-flex items-center justify-center">
                View Catalog
            </a>
        </div>
    </header>

    <!-- Mobile Filter Overlay -->
    <div id="filter-overlay"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[90] hidden lg:hidden transition-opacity duration-300 opacity-0">
    </div>

    <!-- Main Content Area -->
    <form id="products-filter-form" method="GET" action="/products">
    <main id="products-list" class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-4 gap-12">

        <!-- Sidebar Filters -->
        <aside id="filter-sidebar"
            class="fixed inset-y-0 left-0 z-[100] w-[280px] sm:w-80 bg-white p-6 shadow-2xl transform -translate-x-full transition-transform duration-300 overflow-y-auto no-scrollbar lg:relative lg:inset-0 lg:z-auto lg:w-auto lg:bg-transparent lg:p-0 lg:shadow-none lg:transform-none lg:overflow-visible block space-y-8 lg:space-y-10">
            <div class="flex justify-between items-center mb-6 lg:mb-0">
                <h2 class="text-2xl font-bold lg:mb-2 text-heading">Filters</h2>
                <button id="close-filters-btn"
                    class="lg:hidden text-gray-400 hover:text-[#0F1E3A] transition-colors focus:outline-none" type="button">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <p class="hidden lg:block text-xs text-small">Refine your premium search</p>

            <!-- Categories -->
            <div class="filter-section">
                <h3>
                    <i data-lucide="layout-grid" class="w-4 h-4 gold-accent"></i>
                    Categories
                </h3>
                <div class="space-y-3 text-sm text-small">
                    @foreach (($categories ?? collect()) as $category)
                    <label class="flex items-center gap-3 cursor-pointer hover:text-[#0F1E3A]">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                class="category-filter w-4 h-4 rounded border-gray-300" {{ in_array((int) $category->id, $selectedCategories, true) ? 'checked' : '' }}>
                            {{ $category->name }}
                    </label>
                    @endforeach
                </div>
            </div>

            {{--
            <!-- Price Range -->
            <div class="filter-section">
                <h3>
                    <span class="gold-accent">$</span>
                    Price Range
                </h3>
            </div>
            --}}

            {{--
            <!-- Customization -->
            <div class="filter-section">
                <h3>
                    <i data-lucide="layers" class="w-4 h-4 gold-accent"></i>
                    Customization
                </h3>
                <div class="space-y-3 text-sm text-small">
                    <label class="flex items-center gap-3 cursor-pointer hover:text-[#0F1E3A]">
                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300">
                        Laser Engraving
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer hover:text-[#0F1E3A]">
                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300">
                        3D Inner Etching
                    </label>
                </div>
            </div>
            --}}
        </aside>

        <!-- Product Grid Section -->
        <section class="lg:col-span-3">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10 text-[10px] text-small font-bold uppercase tracking-wider">
                <p>
                    Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                </p>
                <div class="flex items-center justify-between w-full sm:w-auto gap-4">
                    <button id="open-filters-btn"
                        class="lg:hidden flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-full hover:bg-gray-50 text-[#0F1E3A] transition-colors focus:outline-none"
                        type="button">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#3A6EA5]"></i>
                        Filters
                    </button>
                    <div class="flex items-center gap-2 ml-auto">
                        <span>Sort By:</span>
                        <select name="sort" id="sort-by" class="bg-transparent border-none focus:ring-0 cursor-pointer text-[#0F1E3A]">
                            <option value="recommended" {{ $selectedSort === 'recommended' ? 'selected' : '' }}>Recommended</option>
                            <option value="new_to_old" {{ $selectedSort === 'new_to_old' ? 'selected' : '' }}>New to Old</option>
                            <option value="old_to_new" {{ $selectedSort === 'old_to_new' ? 'selected' : '' }}>Old to New</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-y-12 gap-x-8">
                @forelse($products as $product)
                    @php
                        $productDetailUrl = route('product.detail', ['slug' => \Illuminate\Support\Str::slug($product->name ?: 'product') . '-' . $product->id]);
                    @endphp
                    <div class="product-card group cursor-pointer flex flex-col"
                        onclick="window.location.href='{{ $productDetailUrl }}'">
                        <div class="relative aspect-square w-full mb-6 overflow-hidden flex items-center justify-center bg-transparent">
                            <img src="{{ !empty($product->image) ? asset('uploads/product_items/' . $product->image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 mix-blend-multiply">
                        </div>
                        <div class="flex flex-col flex-grow">
                            <h3 class="font-bold text-[16px] tracking-wide mb-2 text-[#0F1E3A] uppercase">{{ $product->name ?: 'Product' }}</h3>
                            <p class="text-[14px] mb-2 leading-relaxed text-[#475569]">
                                {{ optional($categoryMap->get($product->category_id))->name }}
                                @if(!empty(optional($subCategoryMap->get($product->sub_category_id))->name))
                                    / {{ optional($subCategoryMap->get($product->sub_category_id))->name }}
                                @endif
                            </p>
                            <p class="text-[14px] mb-6 leading-relaxed line-clamp-2 text-[#475569] flex-grow">
                                {{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $product->description)), 110) }}
                            </p>
                            <div class="flex flex-row justify-between items-center mt-auto">
                                <a href="{{ $productDetailUrl }}"
                                    onclick="event.stopPropagation();"
                                    class="font-bold text-[14px] text-[#0F1E3A]">View Details</a>
                                <div class="w-10 h-10 rounded-full bg-[#fdf8e6] flex items-center justify-center text-[#3A6EA5] group-hover:bg-[#FDE68A] transition-colors">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-small col-span-full text-center">No products found.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->lastPage() > 1)
                @php
                    $current = $products->currentPage();
                    $last = $products->lastPage();
                    $start = max(1, $current - 1);
                    $end = min($last, $current + 1);
                    if (($end - $start) < 2) {
                        if ($start === 1) {
                            $end = min($last, $start + 2);
                        } elseif ($end === $last) {
                            $start = max(1, $end - 2);
                        }
                    }
                @endphp
            <div class="flex justify-center items-center gap-2 mt-20">
                    @if ($products->onFirstPage())
                        <span class="p-2 text-small opacity-40">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="p-2 text-small hover:text-[#0F1E3A] transition-colors">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </a>
                    @endif

                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page === $current)
                            <span class="w-8 h-8 rounded flex items-center justify-center bg-[#3A6EA5] text-white text-xs font-bold">{{ $page }}</span>
                        @else
                            <a href="{{ $products->url($page) }}"
                                class="w-8 h-8 rounded flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-small text-xs font-bold transition-all">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="p-2 text-small hover:text-[#0F1E3A] transition-colors">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    @else
                        <span class="p-2 text-small opacity-40">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </span>
                    @endif
            </div>
            @endif
        </section>
    </main>
    </form>

    @include('frontend.partials.site_footer')

    <script>
        lucide.createIcons();

        document.addEventListener('DOMContentLoaded', () => {
            const filterForm = document.getElementById('products-filter-form');
            const sortBy = document.getElementById('sort-by');
            const categoryFilters = document.querySelectorAll('.category-filter');
            const openFiltersBtn = document.getElementById('open-filters-btn');
            const closeFiltersBtn = document.getElementById('close-filters-btn');
            const filterSidebar = document.getElementById('filter-sidebar');
            const filterOverlay = document.getElementById('filter-overlay');

            function submitFilters() {
                if (filterForm) {
                    filterForm.submit();
                }
            }

            if (sortBy) {
                sortBy.addEventListener('change', submitFilters);
            }
            categoryFilters.forEach(el => el.addEventListener('change', submitFilters));

            function toggleFilters() {
                if (!filterSidebar || !filterOverlay) return;
                const isClosed = filterSidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    filterSidebar.classList.remove('-translate-x-full');
                    filterOverlay.classList.remove('hidden');
                    setTimeout(() => filterOverlay.classList.remove('opacity-0'), 10);
                    document.body.style.overflow = 'hidden';
                } else {
                    filterSidebar.classList.add('-translate-x-full');
                    filterOverlay.classList.add('opacity-0');
                    setTimeout(() => filterOverlay.classList.add('hidden'), 300);
                    document.body.style.overflow = '';
                }
            }

            if (openFiltersBtn && closeFiltersBtn && filterSidebar && filterOverlay) {
                openFiltersBtn.addEventListener('click', toggleFilters);
                closeFiltersBtn.addEventListener('click', toggleFilters);
                filterOverlay.addEventListener('click', toggleFilters);
            }
        });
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
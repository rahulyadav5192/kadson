@php
    $activeNav = $activeNav ?? '';
    $headerServices = $headerServices ?? collect();
    $theme = $theme ?? 'light';
    $withBackground = $withBackground ?? false;
    $enquiryCart = session('enquiry_cart', []);
    $cartCount = 0;
    foreach ($enquiryCart as $entry) {
        if (is_array($entry)) {
            $cartCount += max(1, (int) ($entry['quantity'] ?? 1));
        } else {
            $cartCount += max(1, (int) $entry);
        }
    }
    $cartBadge = $cartCount > 99 ? '99+' : (string) $cartCount;
    $isDark = $theme === 'dark';
    $navClass = $isDark
        ? 'relative w-full z-50 px-6 py-8 text-[#0F1E3A]'
        : 'absolute top-0 left-0 w-full z-50 px-6 py-8 text-white';
    if ($withBackground) {
        $navClass .= ' bg-[#0F1E3A] shadow-sm';
    }
    $linkInactive = $isDark
        ? 'text-[#475569] hover:text-[#0F1E3A] transition-colors'
        : 'text-gray-400 hover:text-white transition-colors';
    if ($withBackground) {
        $linkInactive = 'text-gray-300 hover:text-white transition-colors';
    }
    $linkActive = $isDark
        ? 'text-[#0F1E3A] border-b-2 border-[#3A6EA5] pb-1'
        : 'text-white border-b-2 border-white pb-1';
    if ($withBackground) {
        $linkActive = 'text-white border-b-2 border-white pb-1';
    }
    $serviceBtnInactive = $isDark
        ? 'text-[#475569] hover:text-[#0F1E3A] transition-colors pb-1'
        : 'text-gray-400 hover:text-white transition-colors pb-1';
    if ($withBackground) {
        $serviceBtnInactive = 'text-gray-300 hover:text-white transition-colors pb-1';
    }
    $serviceBtnActive = $isDark
        ? 'text-[#0F1E3A] border-b-2 border-[#3A6EA5] pb-1'
        : 'text-white border-b-2 border-white pb-1';
    if ($withBackground) {
        $serviceBtnActive = 'text-white border-b-2 border-white pb-1';
    }
    $cartIconClass = $isDark ? 'w-5 h-5 text-[#0F1E3A]' : 'w-5 h-5 text-white';
    if ($withBackground) {
        $cartIconClass = 'w-5 h-5 text-white';
    }
    $menuBtnClass = $isDark
        ? 'md:hidden text-[#0F1E3A] focus:outline-none flex items-center justify-center'
        : 'md:hidden text-white focus:outline-none flex items-center justify-center';
    if ($withBackground) {
        $menuBtnClass = 'md:hidden text-white focus:outline-none flex items-center justify-center';
    }

    // Build professional service-name anchors (e.g., /services#screen-printing)
    $serviceAnchors = [];
    $usedServiceAnchors = [];
    foreach ($headerServices as $service) {
        $rawLabel = trim((string) ($service->short_title ?: $service->main_title ?: 'service'));
        $baseAnchor = \Illuminate\Support\Str::slug($rawLabel);
        if ($baseAnchor === '') {
            $baseAnchor = 'service';
        }
        $anchor = $baseAnchor;
        $suffix = 2;
        while (in_array($anchor, $usedServiceAnchors, true)) {
            $anchor = $baseAnchor . '-' . $suffix;
            $suffix++;
        }
        $usedServiceAnchors[] = $anchor;
        $serviceAnchors[$service->id] = $anchor;
    }
@endphp

<nav class="{{ $navClass }}">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <a href="/" class="flex items-center gap-2 cursor-pointer hover:opacity-80 transition-opacity">
            <img src="{{ asset('assets/images/logo.png') }}" alt="KADSONS Logo" class="h-12 md:h-20">
        </a>

        <div class="hidden md:flex items-center gap-8 text-md font-medium">
            <a href="/" class="{{ $activeNav === 'home' ? $linkActive : $linkInactive }}">Home</a>
            <a href="/about" class="{{ $activeNav === 'about' ? $linkActive : $linkInactive }}">About Us</a>
            <a href="/products" class="{{ $activeNav === 'products' ? $linkActive : $linkInactive }}">Our Products</a>
            <div class="relative group">
                <button class="{{ $activeNav === 'services' ? $serviceBtnActive : $serviceBtnInactive }} flex items-center gap-1 group-hover:text-white">
                    Our Services <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </button>
                <div
                    class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden transform origin-top scale-95 group-hover:scale-100 border border-gray-100">
                    <div class="py-2">
                        <a href="/services"
                            class="block px-4 py-2 text-sm text-[#0F1E3A] hover:bg-slate-50 hover:text-[#3A6EA5] font-medium transition-colors">All
                            Services</a>
                        @foreach($headerServices as $service)
                            @php
                                $serviceLabel = $service->short_title ?: $service->main_title;
                                $serviceLabel = \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower((string) $serviceLabel));
                            @endphp
                            <a href="/services#{{ $serviceAnchors[$service->id] ?? 'service' }}"
                                class="block px-4 py-2 text-sm text-[#0F1E3A] hover:bg-slate-50 hover:text-[#3A6EA5] font-medium transition-colors">
                                {{ $serviceLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="/blog" class="{{ $activeNav === 'blog' ? $linkActive : $linkInactive }}">Blogs</a>
        </div>

        <div class="flex items-center gap-4 md:gap-6">
            <a href="/contact"
                class="bg-[#3A6EA5] px-6 py-2 rounded-full text-md font-semibold hidden md:inline-flex hover:bg-[#2d5582] transition-colors">Contact
                Us</a>
            <a href="/cart" class="relative cursor-pointer block hover:opacity-80 transition-opacity">
                <i data-lucide="shopping-cart" class="{{ $cartIconClass }}"></i>
                <span
                    class="absolute -top-1 -right-1 bg-white text-black text-[8px] rounded-full min-w-[12px] h-3 px-[2px] flex items-center justify-center font-bold">{{ $cartBadge }}</span>
            </a>

            <button id="mobile-menu-btn"
                class="{{ $menuBtnClass }}">
                <i data-lucide="menu" class="w-7 h-7"></i>
            </button>
        </div>
    </div>
</nav>

<div id="mobile-menu"
    class="fixed inset-0 bg-slate-900/95 backdrop-blur-md z-[100] hidden flex-col transition-all duration-300">
    <div class="flex items-center justify-between px-6 py-6 border-b border-white/10">
        <a href="/">
            <img src="{{ asset('assets/images/logo.png') }}" alt="KADSONS Logo" class="h-12">
        </a>
        <button id="close-menu-btn" class="text-white hover:text-gray-300">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
    </div>
    <div class="flex flex-col flex-grow p-6 overflow-y-auto gap-2">
        <a href="/"
            class="text-white text-xl font-medium py-3 border-b border-white/10 hover:text-brand-blue transition-colors">Home</a>
        <a href="/about"
            class="text-white text-xl font-medium py-3 border-b border-white/10 hover:text-brand-blue transition-colors">About
            Us</a>
        <a href="/products"
            class="text-white text-xl font-medium py-3 border-b border-white/10 hover:text-brand-blue transition-colors">Our
            Products</a>

        <div class="py-3 border-b border-white/10 flex flex-col gap-3">
            <span class="text-gray-400 text-sm uppercase tracking-wider font-bold">Our Services</span>
            <a href="/services" class="text-white text-lg hover:text-brand-blue transition-colors pl-4">All Services</a>
            @foreach($headerServices as $service)
                @php
                    $serviceLabel = $service->short_title ?: $service->main_title;
                    $serviceLabel = \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower((string) $serviceLabel));
                @endphp
                <a href="/services#{{ $serviceAnchors[$service->id] ?? 'service' }}"
                    class="text-white text-lg hover:text-brand-blue transition-colors pl-4">
                    {{ $serviceLabel }}
                </a>
            @endforeach
        </div>

            <a href="/blog"
            class="text-white text-xl font-medium py-3 border-b border-white/10 hover:text-brand-blue transition-colors">Blogs</a>

        <div class="mt-8 flex justify-center">
            <a href="/contact"
                class="bg-[#3A6EA5] text-white px-8 py-4 rounded-full flex items-center justify-center font-bold text-lg hover:bg-[#2d5582] transition-colors w-full text-center">Contact
                Us</a>
        </div>
    </div>
</div>

<script>
    // Ensure mobile menu open/close works on every page that includes this partial.
    document.addEventListener('DOMContentLoaded', () => {
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('close-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileBtn && closeBtn && mobileMenu) {
            if (!mobileBtn.dataset.boundMenu) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                });
                mobileBtn.dataset.boundMenu = '1';
            }

            if (!closeBtn.dataset.boundMenu) {
                closeBtn.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('flex');
                    document.body.style.overflow = '';
                });
                closeBtn.dataset.boundMenu = '1';
            }
        }
    });

    // Close mobile menu when any mobile link is clicked
    document.addEventListener('click', (event) => {
        const link = event.target.closest('#mobile-menu a');
        if (!link) return;

        const mobileMenu = document.getElementById('mobile-menu');
        if (!mobileMenu || mobileMenu.classList.contains('hidden')) return;

        mobileMenu.classList.add('hidden');
        mobileMenu.classList.remove('flex');
        document.body.style.overflow = '';
    });
</script>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>{{ isset($product) && !empty($product->name) ? $product->name : 'Product Details' }} - Kadsons</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #475569;
            /* Small text / Body color */
        }

        .text-headings {
            color: #0F1E3A;
        }

        .bg-brand-blue {
            background-color: #3A6EA5;
        }

        .text-brand-blue {
            color: #3A6EA5;
        }

        .border-brand-blue {
            border-color: #3A6EA5;
        }

        .btn-primary {
            background-color: #3A6EA5;
            color: white;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #2d5580;
        }

        .footer-bg {
            background-color: #0A0A0A;
            color: white;
        }

        /* Custom scrollbar for engraving details */
        textarea::-webkit-scrollbar {
            width: 6px;
        }

        textarea::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-white">
    @php
        $detailProduct = $product ?? null;
        $productName = $detailProduct && !empty($detailProduct->name) ? $detailProduct->name : 'Product Details';
        $productDescription = $detailProduct && !empty($detailProduct->description)
            ? trim(strip_tags((string) $detailProduct->description))
            : 'Explore premium custom products crafted for corporate milestones and special occasions.';
        $productBaseMaterial = $detailProduct->base_material ?? null;
        $productHeights = collect($detailProduct->heights ?? [])->filter()->values();
        $galleryImages = collect($galleryImages ?? [])->filter()->values();
        $relatedProducts = collect($relatedProducts ?? []);
    @endphp

    @include('frontend.partials.site_header', ['activeNav' => 'products', 'theme' => 'dark', 'withBackground' => true])


    <main class="max-w-7xl mx-auto px-4 py-12">
        <!-- Product Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-24">
            <!-- Left: Gallery -->
            <div class="space-y-6">
                <div
                    class="aspect-square bg-gray-50 border border-gray-100 rounded-2xl overflow-hidden flex items-center justify-center">
                    <img id="main-product-image"
                        src="{{ $galleryImages->first() }}"
                        alt="{{ $productName }}"
                        class="w-full h-full object-contain p-12 transition-opacity duration-300">
                </div>
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($galleryImages->take(4) as $idx => $imageUrl)
                        <div class="thumb-btn aspect-square bg-gray-50 rounded-lg cursor-pointer {{ $idx === 0 ? 'ring-2 ring-[#3A6EA5]' : 'hover:ring-2 hover:ring-gray-200' }} transition-all overflow-hidden"
                            onclick="updateImage({{ $idx }}, this)">
                            <img src="{{ $imageUrl }}" alt="{{ $productName }}" class="w-full h-full object-contain p-2">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right: Details -->
            <div class="flex flex-col">
                <h1 class="text-4xl font-bold text-[#0F1E3A] mb-3 leading-tight">{{ $productName }}</h1>

                {{-- <div class="flex items-center space-x-3 mb-6">
                    <div class="flex text-[#3A6EA5]">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current opacity-30"></i>
                    </div>
                    <span class="text-xs text-[#475569] font-medium">(458 Verified Reviews)</span>
                </div> --}}

                @if($detailProduct && !empty($detailProduct->price))
                    <div class="text-3xl font-bold mb-8 text-[#0F1E3A]">${{ number_format((float) $detailProduct->price, 2) }}</div>
                @endif

                <p class="text-[#475569] text-base leading-relaxed mb-10">
                    {{ $productDescription }}
                </p>

                <!-- Configuration -->
                <div class="space-y-8">
                    <div>
                        <label class="block text-[11px] uppercase font-bold text-[#0F1E3A] tracking-wider mb-3">Select
                            Size</label>
                        <div class="grid grid-cols-3 gap-3">
                            @forelse($productHeights as $height)
                                <button
                                    class="size-btn py-3.5 text-xs font-bold border rounded-lg transition-all {{ $loop->first ? 'border-[#3A6EA5] bg-[#3A6EA5] text-white shadow-sm' : 'border-gray-200 text-[#475569] hover:border-[#3A6EA5] hover:text-[#3A6EA5]' }}"
                                    onclick="selectSize(this)" type="button">{{ $height }}</button>
                            @empty
                                <button
                                    class="size-btn py-3.5 text-xs font-bold border border-[#3A6EA5] rounded-lg bg-[#3A6EA5] text-white shadow-sm transition-all"
                                    onclick="selectSize(this)" type="button">Standard</button>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] uppercase font-bold text-[#0F1E3A] tracking-wider mb-3">Base
                            Material</label>
                        <select
                            class="w-full py-4 px-4 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:border-[#3A6EA5] focus:ring-1 focus:ring-[#3A6EA5] appearance-none">
                            @php
                                $baseMaterialOptions = [
                                    'Standard Optical Crystal',
                                    'Premium Black Marble',
                                    'Rosewood Finish',
                                    'Other',
                                ];
                            @endphp
                            @foreach($baseMaterialOptions as $option)
                                <option {{ $productBaseMaterial === $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                            @if(!empty($productBaseMaterial) && !in_array($productBaseMaterial, $baseMaterialOptions, true))
                                <option selected>{{ $productBaseMaterial }}</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] uppercase font-bold text-[#0F1E3A] tracking-wider mb-3">Custom
                            Engraving Details</label>
                        <textarea name="engraving_details"
                            class="w-full py-4 px-4 bg-gray-50 border border-gray-200 rounded-xl text-sm text-[#0F1E3A] focus:outline-none focus:border-[#3A6EA5] focus:ring-1 focus:ring-[#3A6EA5] min-h-[120px] placeholder:text-gray-400"
                            placeholder="Enter your engraving message..."></textarea>
                        <div class="flex items-center gap-2 mt-3">
                            <i data-lucide="info" class="w-3 h-3 text-[#3A6EA5]"></i>
                            <p class="text-[11px] text-[#475569] italic">Our master engravers will optimize layout for
                                best visual impact.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $detailProduct->id ?? $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="engraving_details" id="engraving_details_input" value="">
                        <button type="submit"
                            class="btn-primary w-full py-5 rounded-full font-bold text-base shadow-lg shadow-blue-900/10">
                            Add to Enquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <div class="mb-24">
            <h2 class="text-3xl font-bold text-center text-[#0F1E3A] mb-12">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                @forelse($relatedProducts as $related)
                    <a href="{{ route('product.detail', ['slug' => \Illuminate\Support\Str::slug($related->name ?: 'product') . '-' . $related->id]) }}"
                        class="group relative bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-2xl transition-all duration-500 block">
                        <div
                            class="aspect-[3/4] mb-6 overflow-hidden flex items-center justify-center bg-gray-50 rounded-xl">
                            <img src="{{ !empty($related->image) ? asset('uploads/product_items/' . $related->image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                alt="{{ $related->name }}"
                                class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <h3 class="text-sm font-bold uppercase tracking-wide mb-2 text-[#0F1E3A]">{{ $related->name }}</h3>
                        <p class="text-[12px] text-[#475569] mb-6 line-clamp-2 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $related->description)), 90) }}
                        </p>
                        <div class="flex items-center justify-end">
                            <span
                                class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center hover:bg-[#3A6EA5] hover:text-white transition-all text-gray-400">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-[#475569]">No related products available.</p>
                @endforelse
            </div>
            <div class="flex justify-center">
                <a href="/products"
                    class="btn-primary px-14 py-4 rounded-full text-sm font-bold uppercase tracking-widest shadow-lg shadow-blue-900/10">View
                    All Products</a>
            </div>
        </div>

        <!-- CTA Section -->
        <div
            class="relative rounded-3xl overflow-hidden h-[500px] flex items-center justify-center text-white mb-24 shadow-2xl">
            <img src="assets/contact-bg.jpg" alt="Architecture" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0F1E3A]/60"></div>

            <div
                class="relative z-10 text-center max-w-2xl px-8 bg-white/10 backdrop-blur-lg border border-white/20 p-16 rounded-3xl">
                <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Designing for a Special Event?</h2>
                <p class="text-gray-100 text-sm md:text-base leading-relaxed mb-12">
                    Our bespoke design studio creates one-of-a-kind masterpieces tailored to your brand's heritage. From
                    custom molds to rare materials, we bring your vision to life.
                </p>
                <button
                    class="border-2 border-white hover:bg-white hover:text-[#0F1E3A] px-12 py-4 rounded-full font-bold text-xs tracking-[0.2em] transition-all uppercase">Speak
                    to Our Experts</button>
            </div>
        </div>
    </main>

    @include('frontend.partials.site_footer')

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        const galleryImages = @json($galleryImages->values());

        // Gallery logic
        function updateImage(index, el) {
            const mainImg = document.getElementById('main-product-image');
            const thumbs = document.querySelectorAll('.thumb-btn');

            // Highlight thumbnail
            thumbs.forEach(t => t.classList.remove('ring-2', 'ring-[#3A6EA5]'));
            el.classList.add('ring-2', 'ring-[#3A6EA5]');

            // Fade effect
            mainImg.style.opacity = '0';

            setTimeout(() => {
                mainImg.src = galleryImages[index] || galleryImages[0] || mainImg.src;
                mainImg.style.opacity = '1';
            }, 200);
        }

        // Size selector logic
        function selectSize(btn) {
            document.querySelectorAll('.size-btn').forEach(b => {
                b.classList.remove('bg-[#3A6EA5]', 'text-white', 'border-[#3A6EA5]', 'shadow-sm');
                b.classList.add('text-[#475569]', 'border-gray-200', 'hover:border-[#3A6EA5]', 'hover:text-[#3A6EA5]');
            });
            btn.classList.add('bg-[#3A6EA5]', 'text-white', 'border-[#3A6EA5]', 'shadow-sm');
            btn.classList.remove('text-[#475569]', 'border-gray-200', 'hover:border-[#3A6EA5]', 'hover:text-[#3A6EA5]');
        }

        // Copy textarea value into form hidden input before submit.
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form[action="{{ route('cart.add') }}"]');
            const textarea = document.querySelector('textarea[name="engraving_details"]');
            const hiddenInput = document.getElementById('engraving_details_input');
            if (!form || !textarea || !hiddenInput) return;

            form.addEventListener('submit', () => {
                hiddenInput.value = textarea.value || '';
            });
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
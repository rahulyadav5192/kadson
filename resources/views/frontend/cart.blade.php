<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>Kadsons - Request Your Quotation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-blue: #3A6EA5;
            --brand-heading: #0F1E3A;
            --brand-small-text: #475569;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--brand-heading);
            background-color: #fff;
        }

        /* Custom Utility Classes for Consistency */
        .text-brand-blue {
            color: var(--brand-blue);
        }

        .bg-brand-blue {
            background-color: var(--brand-blue);
        }

        .border-brand-blue {
            border-color: var(--brand-blue);
        }

        .text-brand-heading {
            color: var(--brand-heading);
        }

        .text-brand-small {
            color: var(--brand-small-text);
        }

        .btn-primary {
            background-color: var(--brand-blue);
            color: white;
            transition: opacity 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .input-field {
            border-bottom: 1px solid #D1D5DB;
            padding: 0.5rem 0;
            width: 100%;
            outline: none;
            background: transparent;
            color: var(--brand-heading);
        }

        .input-field:focus {
            border-bottom: 2px solid var(--brand-blue);
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #E5E7EB;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--brand-small-text);
        }

        .placeholder-img {
            background-color: #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brand-small-text);
            font-weight: 500;
        }

        .badge-blue {
            background-color: var(--brand-heading);
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
        }

        .footer-bg {
            background-color: #000;
            color: white;
        }

        /* Heading Overrides */
        h1,
        h2,
        h3,
        h4,
        .font-bold {
            color: var(--brand-heading);
        }

        /* Nav specific overrides */
        nav.text-white h1,
        nav.text-white i {
            color: white !important;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    @include('frontend.partials.site_header', ['activeNav' => 'products', 'withBackground' => true])


    <!-- MAIN CONTENT -->
    <main class="flex-grow bg-white pt-40 pb-12 px-6 md:px-12">
        <div class="max-w-7xl mx-auto">

            <!-- STEP 1: ENQUIRY ITEMS -->
            <div id="step1">
                <div class="flex flex-col md:flex-row gap-12">
                    <!-- Left Section: Items -->
                    <div class="flex-grow">
                        <div class="flex justify-between items-end mb-8 border-b pb-4 border-gray-100">
                            <h2 class="text-2xl font-bold uppercase tracking-tight text-brand-heading">
                                Enquiry Items ({{ ($cartItems ?? collect())->count() }})
                            </h2>
                            <form method="POST" action="{{ route('cart.clear') }}">
                                @csrf
                                <button type="submit"
                                    class="text-xs uppercase text-brand-small font-bold tracking-wider hover:text-brand-blue">
                                    Clear All Items
                                </button>
                            </form>
                        </div>

                        @if(session('success'))
                            <div class="mb-6 text-sm text-green-700 bg-green-50 border border-green-100 rounded-lg px-4 py-3">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mb-6 text-sm text-red-700 bg-red-50 border border-red-100 rounded-lg px-4 py-3">
                                {{ session('error') }}
                            </div>
                        @endif

                        @forelse(($cartItems ?? collect()) as $item)
                            <div class="flex items-start space-x-6 mb-12">
                                <div class="w-32 h-32 placeholder-img flex-shrink-0 overflow-hidden rounded">
                                    <img src="{{ !empty($item->image) ? asset('uploads/product_items/' . $item->image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                        alt="{{ $item->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-grow">
                                    <span
                                        class="text-[10px] font-bold text-brand-blue uppercase tracking-widest">{{ $item->category_name }}</span>
                                    <h3 class="text-xl font-bold uppercase mt-1 text-brand-heading">{{ $item->name }}</h3>
                                    <p class="text-sm text-brand-small mt-1">Ref: KD-{{ $item->id }} @if(!empty($item->base_material))
                                            • {{ $item->base_material }}
                                        @endif
                                    </p>
                                    @if(!empty($item->engraving_details))
                                        <p class="text-[11px] text-brand-small mt-2">
                                            <strong>Engraving:</strong> {{ $item->engraving_details }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex flex-col items-center gap-2">
                                    <form method="POST" action="{{ route('cart.update') }}"
                                        class="flex items-center space-x-3 border border-gray-200 rounded-full px-2 py-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->id }}">
                                        <button type="submit" name="quantity" value="{{ max(0, $item->quantity - 1) }}"
                                            class="qty-btn">-</button>
                                        <span class="font-bold w-6 text-center text-brand-heading">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                            class="qty-btn">+</button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.remove', ['productId' => $item->id]) }}">
                                        @csrf
                                        <button type="submit" class="text-[10px] uppercase text-red-500 font-bold tracking-widest">
                                            Remove
                                        </button>
                                    </form>
                                    <span class="text-[10px] uppercase text-brand-small font-bold tracking-widest">Units</span>
                                </div>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-8 border-gray-100">
                            @endif
                        @empty
                            <div class="text-center py-16 border border-dashed border-gray-200 rounded-xl">
                                <p class="text-brand-small mb-5">No enquiry items yet.</p>
                                <a href="/products"
                                    class="inline-block bg-brand-blue text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-widest">
                                    Browse Products
                                </a>
                            </div>
                        @endforelse

                        <a href="/products" class="mt-12 inline-flex items-center text-sm font-bold cursor-pointer text-brand-heading hover:text-brand-blue">
                            <span class="mr-2">←</span> BACK TO COLLECTIONS
                        </a>
                    </div>

                    <!-- Right Sidebar: Summary -->
                    <div class="w-full md:w-80">
                        <div class="bg-slate-50 p-8 rounded-xl border border-slate-100">
                            <h3 class="text-center font-bold text-lg mb-8 tracking-widest uppercase text-brand-heading">
                                Enquiry Summary</h3>

                            <div class="space-y-6 text-sm">
                                <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                                    <span class="text-brand-small font-bold tracking-widest uppercase text-[10px]">Total
                                        Items</span>
                                    <span class="font-bold text-lg text-brand-heading">{{ ($cartItems ?? collect())->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                                    <span class="text-brand-small font-bold tracking-widest uppercase text-[10px]">Total
                                        Units</span>
                                    <span class="font-bold text-lg text-brand-heading">{{ $totalUnits ?? 0 }}</span>
                                </div>
                            </div>

                            <div class="mt-12 space-y-6">
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="w-6 h-6 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center">
                                        <i data-lucide="check" class="w-4 h-4 text-brand-blue"></i>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-heading">
                                            Quality Guaranteed</p>
                                        <p class="text-[10px] text-brand-small leading-relaxed mt-1">Each item undergoes
                                            a 12-point inspection before delivery.</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="w-6 h-6 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center">
                                        <i data-lucide="truck" class="w-4 h-4 text-brand-blue"></i>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-heading">
                                            Global Logistics</p>
                                        <p class="text-[10px] text-brand-small leading-relaxed mt-1">Secure white-glove
                                            delivery available across the GCC.</p>
                                    </div>
                                </div>
                            </div>

                            <button onclick="goToStep(2)" @if(($cartItems ?? collect())->isEmpty()) disabled @endif
                                class="w-full btn-primary py-4 rounded-full mt-8 font-bold uppercase tracking-widest text-xs text-white">
                                Proceed to Enquiry Form
                            </button>
                            <p class="text-[10px] text-brand-small text-center mt-4 font-bold uppercase">No immediate
                                payment required</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: QUOTATION DETAILS -->
            <div id="step2" style="display: none;">
                <div class="flex flex-col md:flex-row gap-12">
                    <!-- Left Section: Form -->
                    <div class="flex-grow">
                        <h2 class="text-5xl font-bold tracking-tight mb-4 text-brand-heading">Request Your Quotation
                        </h2>
                        <p class="text-brand-small mb-12">Provide additional details to help us tailor our proposal for
                            your brand.</p>

                        <form method="POST" action="{{ route('cart.submitEnquiry') }}" class="space-y-16">
                            @csrf
                            <!-- Business Information -->
                            <section>
                                <h3
                                    class="text-[10px] font-bold text-brand-blue uppercase tracking-[0.2em] mb-8 border-b border-gray-100 pb-2">
                                    Business Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                                    <div class="space-y-2">
                                        <label
                                            class="text-[10px] font-bold text-brand-small uppercase tracking-widest">Full
                                            Name</label>
                                        <input type="text" name="name" value="{{ old('name') }}" required
                                            class="input-field text-sm font-medium">
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="text-[10px] font-bold text-brand-small uppercase tracking-widest">Email</label>
                                        <input type="email" name="email" value="{{ old('email') }}" required
                                            class="input-field text-sm font-medium">
                                    </div>
                                    <div class="space-y-2 relative">
                                        <label
                                            class="text-[10px] font-bold text-brand-small uppercase tracking-widest">Contact
                                            Number</label>
                                        <input type="text" name="contact_no" value="{{ old('contact_no') }}" required
                                            class="input-field text-sm font-medium">
                                    </div>
                                    <div class="space-y-2 relative">
                                        <label
                                            class="text-[10px] font-bold text-brand-small uppercase tracking-widest">Subject</label>
                                        <input type="text" name="subject" value="{{ old('subject', 'Product Enquiry') }}" required
                                            class="input-field text-sm font-medium">
                                    </div>
                                </div>
                            </section>

                            <!-- Logistics & Customization -->
                            <section>
                                <h3
                                    class="text-[10px] font-bold text-brand-blue uppercase tracking-[0.2em] mb-8 border-b border-gray-100 pb-2">
                                    Logistics & Customization</h3>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-bold text-brand-small uppercase tracking-widest">Special
                                        Instructions for Branding</label>
                                    <textarea rows="3" name="message" required
                                        class="input-field text-sm font-medium resize-none">{{ old('message') }}</textarea>
                                </div>
                            </section>

                            <!-- Form Actions -->
                            <div class="flex flex-col md:flex-row justify-between items-center gap-6 pt-4">
                                <div class="flex items-center text-sm font-bold cursor-pointer text-brand-heading hover:text-brand-blue"
                                    onclick="goToStep(1)">
                                    <span class="mr-2">←</span> BACK TO PRODUCTS
                                </div>
                                <button
                                    type="submit"
                                    class="btn-primary w-full md:w-auto px-12 py-4 rounded-full font-bold uppercase tracking-widest text-xs text-white"
                                    >
                                    Submit Enquiry
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right Sidebar: Selected Products -->
                    <div class="w-full md:w-80">
                        <div class="border border-gray-100 p-8 rounded-2xl shadow-sm bg-white">
                            <div class="flex justify-between items-center mb-10">
                                <h3 class="font-bold text-[10px] uppercase tracking-widest text-brand-heading">Selected
                                    Products</h3>
                                <span class="badge-blue bg-brand-blue">{{ ($cartItems ?? collect())->count() }} ITEMS</span>
                            </div>

                            <div class="space-y-10">
                                @forelse(($cartItems ?? collect()) as $item)
                                    <div class="flex space-x-4">
                                        <div class="w-16 h-16 bg-slate-900 flex-shrink-0 overflow-hidden">
                                            <img src="{{ !empty($item->image) ? asset('uploads/product_items/' . $item->image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                                alt="{{ $item->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-grow">
                                            <h4 class="text-xs font-bold uppercase text-brand-heading">{{ $item->name }}</h4>
                                            <p class="text-[10px] text-brand-small mt-1 uppercase font-medium">
                                                Qty: {{ $item->quantity }} Units
                                            </p>
                                            <p class="text-[10px] text-brand-blue font-bold mt-1 uppercase">
                                                {{ $item->category_name }}
                                            </p>
                                            @if(!empty($item->engraving_details))
                                                <p class="text-[10px] text-brand-small mt-1">
                                                    Engraving: {{ \Illuminate\Support\Str::limit($item->engraving_details, 80) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="border-gray-50">
                                    @endif
                                @empty
                                    <p class="text-[10px] text-brand-small">No selected products.</p>
                                @endforelse
                            </div>

                            <div class="mt-16 pt-6 border-t border-gray-100 flex justify-between items-center">
                                <span class="text-[10px] text-brand-small font-bold uppercase tracking-widest">Est.
                                    Processing</span>
                                <span class="text-xs font-bold uppercase text-brand-heading">7-10 Business Days</span>
                            </div>

                            <p class="text-[9px] text-slate-300 italic mt-6 leading-relaxed">* Final pricing subject to
                                design complexity and shipping destination.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('frontend.partials.site_footer')

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        const state = {
            item1: 25,
            item2: 50,
            item3: 100
        };

        function updateQty(id, change) {
            state[id] = Math.max(0, state[id] + change);
            document.getElementById(id + '-qty').innerText = state[id];
            updateTotal();
        }

        function updateTotal() {
            const total = state.item1 + state.item2 + state.item3;
            document.getElementById('summary-total-units').innerText = total;
        }

        function goToStep(step) {
            window.scrollTo(0, 0);
            if (step === 1) {
                document.getElementById('step1').style.display = 'block';
                document.getElementById('step2').style.display = 'none';
            } else {
                document.getElementById('step1').style.display = 'none';
                document.getElementById('step2').style.display = 'block';
            }
        }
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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>About Us - KADSONS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            color: #475569;
            /* Small text color default */
        }

        .hero-bg {
            background: linear-gradient(rgba(15, 30, 58, 0.85), rgba(15, 30, 58, 0.85)), url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
        }

        .text-heading {
            color: #0F1E3A;
        }

        .text-small {
            color: #475569;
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

        .testimonial-card {
            box-shadow: 0 4px 25px rgba(15, 30, 58, 0.06);
        }

        /* Custom blue accents for the hero image */
        .blue-accent-top {
            position: absolute;
            top: -15px;
            left: -15px;
            width: 140px;
            height: 40px;
            background-color: #3A6EA5;
            opacity: 0.9;
            border-radius: 4px;
        }

        .blue-accent-bottom {
            position: absolute;
            bottom: -15px;
            right: -15px;
            width: 140px;
            height: 40px;
            background-color: #3A6EA5;
            opacity: 0.9;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-white">

    <!-- Header / Navbar -->
    <header class="hero-bg text-white min-h-screen relative flex flex-col">
        @include('frontend.partials.site_header', ['activeNav' => 'about'])


        <!-- Hero Content / About Us Section -->
        <div class="flex-grow flex items-center justify-center py-32 md:py-40">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
                <div class="space-y-6" data-aos="fade-right" data-aos-duration="1000">
                    <h2 class="text-4xl font-bold text-white tracking-wide">About Us</h2>
                    <div class="text-[16px] leading-relaxed text-gray-200 space-y-4 max-w-lg">
                        <p>Kadsons is a trusted supplier of trophies, corporate gifts, and promotional items in Abu
                            Dhabi, offering a wide range of products including crystal awards, plaques, and customized
                            gifts for businesses and organizations. Our products are designed to help you recognize
                            achievements, celebrate milestones, and create memorable brand experiences.</p>

                        <p>We provide high-quality customization services such as embroidery, engraving, UV printing,
                            screen printing, and heat transfer printing to ensure every item reflects your brand
                            perfectly. With a focus on quality, reliability, and customer satisfaction, our team works
                            closely with clients to deliver products that meet both their needs and budget.</p>

                        <p>At Kadsons, we are committed to delivering premium products and exceptional service,
                            building long-term relationships with every client we work with.</p>
                        </p>
                    </div>
                </div>

                <!-- Trophy Image -->
                <div class="relative flex justify-end" data-aos="fade-left" data-aos-duration="1000"
                    data-aos-delay="200">
                    <!-- Image Container -->
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl ">
                        <img src="https://images.unsplash.com/photo-1697209868660-c5991488f7b1?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt="Silver Trophy" class="w-full max-w-[420px] aspect-[4/5] object-cover rounded-xl">
                    </div>
                    <!-- Background Accent -->
                    <div class="absolute -top-6 -right-6 w-3/4 h-3/4 bg-[#3A6EA5] rounded-2xl z-0"></div>
            </div>
          </div>
        </div>
    </header>

    <!-- Mid Section / Call to Action -->
    <section class="py-24 text-center px-6 bg-white border-b border-gray-100 overflow-hidden">
        <div class="max-w-4xl mx-auto space-y-6" data-aos="fade-up" data-aos-duration="800">
            <h2 class="text-3xl md:text-4xl font-bold text-[#0F1E3A] tracking-tight uppercase">
                BEST FIT. BEST QUALITY. BEST MODEL SNEAKER
            </h2>
            <p class="text-[#475569] text-sm md:text-base max-w-2xl mx-auto leading-relaxed pt-2">
                We are the best choice for quality printing. Our dedicated staff works hard to
                provide excellent services, and we have an exciting range of offers that will
                suit your needs!
            </p>
            <div class="flex flex-wrap justify-center gap-4 pt-6" data-aos="fade-up" data-aos-delay="200"
                data-aos-duration="800">
                <a href="/products"
                    class="bg-[#3A6EA5] text-white px-8 py-3 rounded-full font-bold text-sm hover:brightness-110 transition shadow-md inline-flex items-center justify-center">
                    Explore Products
                </a>
                <a href="{{ route('catalogues.list') }}"
                    class="border border-[#475569]/30 text-[#0F1E3A] px-8 py-3 rounded-full font-bold text-sm hover:bg-gray-50 transition inline-flex items-center justify-center">
                    View Catalog
                </a>
            </div>
          </div>
    </section>
    <!-- Testimonials Section -->
    <section class="py-24 bg-[#F8F9FA] overflow-hidden" data-aos="fade-in" data-aos-duration="1000">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-[#4B3B2F] mb-4">Trusted By Industry Leaders</h2>
                <p class="text-[#475569] mt-2 max-w-2xl mx-auto">
                    <span class="font-bold text-[#0F1E3A]">Kadsons</span> has worked with a few of the biggest industry
                    leaders.<br>
                    Hear from the clients who grow with us.
              </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse(($testimonials ?? collect()) as $testimonial)
                    @php
                        $name = trim((string) ($testimonial->person_name ?? ''));
                        $parts = preg_split('/\s+/', $name) ?: [];
                        $initials = '';
                        if (!empty($parts[0])) {
                            $initials .= strtoupper(substr($parts[0], 0, 1));
                        }
                        if (!empty($parts[1])) {
                            $initials .= strtoupper(substr($parts[1], 0, 1));
                        }
                        $initials = $initials !== '' ? $initials : 'KD';
                    @endphp
                    <div
                        class="bg-white p-8 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col h-full">
                        <div class="flex text-[#D97706] mb-6 gap-1">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-[#475569] text-sm italic mb-8 flex-grow">
                            "{{ $testimonial->quotes }}"
                        </p>
                        <div class="flex items-center gap-4 mt-auto">
                            <div
                                class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">
                                {{ $initials }}
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-[#0F1E3A]">{{ $testimonial->person_name }}</h5>
                                <p class="text-[10px] text-gray-400">{{ $testimonial->designation }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-[#475569]">No testimonials available.</div>
                @endforelse
            </div>
        </div>
    </section>
    @include('frontend.partials.site_footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Initialize AOS animations
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 100
        });
    </script>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const closeBtn = document.getElementById('close-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if(mobileBtn && closeBtn && mobileMenu) {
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
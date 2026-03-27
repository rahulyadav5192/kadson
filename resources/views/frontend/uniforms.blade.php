<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>Our Services - Kadsons Printing & Embroidery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #475569;
            /* Small text / Body color */
        }

        h1,
        h2,
        h3,
        h4,
        .heading-color {
            color: #0F1E3A;
            /* Headings color */
        }

        .hero-bg {
            background: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.85)),
                url('https://images.pexels.com/photos/2675061/pexels-photo-2675061.jpeg');
            background-size: cover;
            background-position: center;
        }

        .text-accent {
            color: #3A6EA5;
        }

        .bg-accent {
            background-color: #3A6EA5;
        }

        .placeholder-blue {
            background-color: #3A6EA5;
        }

        .placeholder-black {
            background-color: #000000;
        }

        .footer-bg {
            background-color: #000000;
        }

        .btn-primary {
            background-color: #3A6EA5;
            color: white;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #2d5582;
        }

        /* Overriding some tailwind defaults for consistency */
        .text-small-custom {
            color: #475569;
        }

        .text-heading-custom {
            color: #0F1E3A;
        }
    </style>
</head>

<body class="bg-white overflow-x-hidden">

    <!-- Header & Hero Section -->
    <header class="hero-bg text-white min-h-[80vh] flex flex-col relative">
        @include('frontend.partials.site_header', ['activeNav' => 'services'])


        <!-- Hero Content -->
        <div
            class="flex-grow container mx-auto px-6 flex flex-col items-center justify-center text-center max-w-5xl py-20 mt-16">
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-8 text-white">
                Top Uniform Suppliers <br class="hidden md:block"> in Abu Dhabi
            </h1>
            <p class="text-lg md:text-xl text-slate-300 leading-relaxed max-w-4xl">
                It’s that time of year again in the United Arab Emirates when sports enthusiasts are gearing up for the
                season. Many are on the lookout for top-notch sports uniform manufacturers and suppliers throughout the
                UAE. Look no further than Kadsons – we stand as a leading uniform supplier based in Abu Dhabi,
                specializing in a wide range of sports uniforms in Dubai, team sports attire, and customizable
                sportswear, all available at highly competitive prices.
            </p>
        </div>
    </header>

    <!-- Main Content Sections -->
    <main class="py-20 space-y-32">

        <!-- Section 1 -->
        <section class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="flex-1 space-y-6">
                    <span class="text-accent text-xs font-bold uppercase tracking-widest">Custom Uniforms</span>
                    <h2 class="text-3xl font-bold text-heading-custom">Custom Uniforms for Every Need</h2>
                    <p class="text-small-custom leading-relaxed text-sm">
                        Looking for the best uniform to represent your brand or team? Kadsons specializes in designing
                        and manufacturing custom uniforms tailored to meet your specific requirements. Whether you’re in
                        the sports industry, healthcare, or hospitality, we’ve got you covered.
                    </p>
                    <p class="text-small-custom leading-relaxed text-sm">
                        With a team of professionals dedicated to perfection, we ensure that each uniform we produce
                        meets the highest standards of quality. Our uniform manufacturing process includes strict
                        quality control to eliminate any manufacturing defects.
                    </p>
                </div>
                <div class="flex-1 w-full">
                    <div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="assets/Custom-Uniforms-2.webp" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2 -->
        <section class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row-reverse items-center gap-12">
                <div class="flex-1 space-y-6">
                    <span class="text-accent text-xs font-bold uppercase tracking-widest">Team Sports Uniform Supplier
                        in UAE</span>
                    <h2 class="text-3xl font-bold text-heading-custom">Team Sports Uniforms</h2>
                    <p class="text-small-custom leading-relaxed text-sm">
                        Our team sports uniforms are designed to foster team unity and enhance athletic performance. We
                        understand that each team has its unique identity, and that’s why we offer customization
                        options.
                    </p>
                    <p class="text-small-custom leading-relaxed text-sm">
                        From selecting your team colors to adding logos and player names, our custom sports uniforms in
                        Dubai allow you to create a distinctive look that represents your team’s spirit. Choose Kadsons
                        for sports uniforms in Dubai that are a cut above the rest. Let’s gear up for success together!
                    </p>
                </div>
                <div class="flex-1 w-full">
                    <div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="assets/Customized-Brand-Uniforms.webp" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3 -->
        <section class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="flex-1 space-y-6">
                    <span class="text-accent text-xs font-bold uppercase tracking-widest">School Uniforms</span>
                    <h2 class="text-3xl font-bold text-heading-custom">Enhance Kids Learning</h2>
                    <p class="text-small-custom leading-relaxed text-sm">
                        We understand the importance of a well-equipped school environment. That’s why we offer
                        high-quality school uniforms so your child can stand out amongst his/her class. We also provide
                        school uniforms that can be custom tailored to perfection for your child.
                    </p>
                    <p class="text-small-custom leading-relaxed text-sm">
                        Our commitment to education goes hand in hand with our dedication to providing top-notch
                        uniforms for students. You can also reach out to us to tailor your child’s school uniform as
                        back to school season is now upon us!
                    </p>
                </div>
                <div class="flex-1 w-full">
                    <div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="assets/school-uniform-1024x683.webp" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4 -->
        <section class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row-reverse items-center gap-12">
                <div class="flex-1 space-y-6">
                    <span class="text-accent text-xs font-bold uppercase tracking-widest">Customized Brand
                        Uniforms</span>
                    <h2 class="text-3xl font-bold text-heading-custom">Reflect Your Identity</h2>
                    <p class="text-small-custom leading-relaxed text-sm">
                        Your brand’s identity is unique, and your uniforms should reflect that uniqueness. At Kadsons,
                        we specialize in creating customized brand uniforms that align perfectly with your company’s
                        image and values.
                    </p>
                    <p class="text-small-custom leading-relaxed text-sm">
                        Whether you’re in need of corporate attire or specialized work uniforms, we’ve got you covered.
                        Ready to take your team’s appearance and performance to the next level? Contact Kadsons today to
                        discuss your custom sports uniform needs. Our team of professionals is here to assist you in
                        designing the perfect uniforms that reflect your team’s identity and up your game.
                    </p>
                </div>
                <div class="flex-1 w-full">
                    <div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="assets/Team-Sports-Uniform.webp" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>

    </main>

    @include('frontend.partials.site_footer')

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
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
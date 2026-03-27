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
                url('https://images.pexels.com/photos/1509308/pexels-photo-1509308.jpeg');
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
                Embroidery, Screen, UV <br class="hidden md:block"> & Digital Printing Services
            </h1>
            <p class="text-lg md:text-xl text-slate-300 leading-relaxed max-w-4xl">
                We are the best Screen printing, digital printing and UV Printing company in Abu Dhabi, UAE.
                we deliver our customers a quality product no matter what they need to be Printed, how quickly they need
                it to be done,
                where ever they want it to be delivered or whatever the size of their printing job. We can rest assure
                that you will
                receive the best printing services in Abu Dhabi, along with the greatest level of customer service.
            </p>
        </div>
    </header>

    <!-- Main Content Sections -->
    @php
        $servicesList = $headerServices ?? collect();
        $serviceAnchors = [];
        $usedServiceAnchors = [];
        foreach ($servicesList as $service) {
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
    <main class="py-20 space-y-32">
        @forelse($servicesList as $service)
            <section id="{{ $serviceAnchors[$service->id] ?? 'service' }}" style="scroll-margin-top: 120px;" class="container mx-auto px-6 {{ $loop->last ? 'mb-32' : '' }}">
                <div class="flex flex-col {{ $loop->odd ? 'md:flex-row' : 'md:flex-row-reverse' }} items-center gap-12">
                    <div class="flex-1 space-y-6">
                        <span class="text-accent text-xs font-bold uppercase tracking-widest">
                            {{ $service->short_title }}
                        </span>
                        <h2 class="text-3xl font-bold text-heading-custom">{{ $service->main_title }}</h2>
                        <p class="text-small-custom leading-relaxed text-sm">
                            {!! nl2br(e((string) $service->description)) !!}
                        </p>
                    </div>
                    <div class="flex-1 w-full">
                        <div class="w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg">
                            <img src="{{ !empty($service->image) ? asset('uploads/service_pages/' . $service->image) : asset('assets/images/backgrounds/hero-bg.jpg') }}"
                                class="w-full h-full object-cover" alt="{{ $service->main_title }}">
                        </div>
                    </div>
                </div>
            </section>
        @empty
            <section class="container mx-auto px-6 mb-32">
                <div class="text-center text-heading-custom text-lg font-semibold">
                    No services available yet.
                </div>
            </section>
        @endforelse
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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <title>Kadsons - Catalogues</title>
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
    </style>
</head>

<body class="antialiased">
    @include('frontend.partials.site_header', ['activeNav' => 'products'])

    <header class="hero-overlay h-[70vh] flex flex-col items-center justify-center text-center text-white px-4 pt-16 sm:pt-8">
        <h2 class="text-3xl sm:text-4xl md:text-7xl font-bold mb-4 sm:mb-6 max-w-4xl leading-tight">
            Our <span class="serif-italic font-normal">Latest</span> Catalogues
        </h2>
        <p class="text-sm sm:text-base md:text-xl opacity-80 max-w-2xl mb-8 sm:mb-10 font-light leading-relaxed px-2 sm:px-0">
            Browse all available catalogues and open any document directly.
        </p>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-16">
        <div class="flex justify-between items-center mb-10 text-[10px] text-[#475569] font-bold uppercase tracking-wider">
            <p>Showing {{ $catalogues->firstItem() ?? 0 }}-{{ $catalogues->lastItem() ?? 0 }} of {{ $catalogues->total() }} catalogues</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-y-12 gap-x-8">
            @forelse($catalogues as $catalogue)
                @php
                    $docUrl = !empty($catalogue->document) ? asset('uploads/catalogues/documents/' . $catalogue->document) : '#';
                    $thumbUrl = !empty($catalogue->thumbnail)
                        ? asset('uploads/catalogues/thumbnails/' . $catalogue->thumbnail)
                        : asset('assets/images/backgrounds/hero-bg.jpg');
                @endphp
                <a href="{{ $docUrl }}" target="_blank" rel="noopener noreferrer" class="group block">
                    <div class="relative aspect-[4/3] w-full mb-6 overflow-hidden flex items-center justify-center bg-transparent rounded-lg">
                        <img src="{{ $thumbUrl }}" alt="{{ $catalogue->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="flex flex-col flex-grow">
                        <h3 class="font-bold text-[16px] tracking-wide mb-2 text-[#0F1E3A] uppercase">{{ $catalogue->name }}</h3>
                        <p class="text-[14px] mb-6 leading-relaxed text-[#475569]">
                            Click to open catalogue document
                        </p>
                        <div class="flex flex-row justify-between items-center mt-auto">
                            <span class="font-bold text-[14px] text-[#0F1E3A]">View Catalogue</span>
                            <div class="w-10 h-10 rounded-full bg-[#fdf8e6] flex items-center justify-center text-[#3A6EA5] group-hover:bg-[#FDE68A] transition-colors">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-[#475569] col-span-full text-center">No catalogues found.</p>
            @endforelse
        </div>

        @if ($catalogues->lastPage() > 1)
            @php
                $current = $catalogues->currentPage();
                $last = $catalogues->lastPage();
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
                @if ($catalogues->onFirstPage())
                    <span class="p-2 text-[#475569] opacity-40">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    </span>
                @else
                    <a href="{{ $catalogues->previousPageUrl() }}" class="p-2 text-[#475569] hover:text-[#0F1E3A] transition-colors">
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    </a>
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page === $current)
                        <span class="w-8 h-8 rounded flex items-center justify-center bg-[#3A6EA5] text-white text-xs font-bold">{{ $page }}</span>
                    @else
                        <a href="{{ $catalogues->url($page) }}"
                            class="w-8 h-8 rounded flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-[#475569] text-xs font-bold transition-all">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                @if ($catalogues->hasMorePages())
                    <a href="{{ $catalogues->nextPageUrl() }}" class="p-2 text-[#475569] hover:text-[#0F1E3A] transition-colors">
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                @else
                    <span class="p-2 text-[#475569] opacity-40">
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </span>
                @endif
            </div>
        @endif
    </main>

    @include('frontend.partials.site_footer')

    <script>
        lucide.createIcons();
    </script>
</body>

</html>


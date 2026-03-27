<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <title>Privacy Policy - Kadsons</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #475569;
        }
    </style>
</head>

<body class="bg-white">
    @include('frontend.partials.site_header', ['activeNav' => '', 'withBackground' => true])

    <main class="pt-40 pb-20">
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold text-[#0F1E3A]">Privacy Policy</h1>
            </div>

            <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6 md:p-10 prose prose-lg max-w-none text-[#475569]">
                @php
                    $policyContent = (string) ($company_profile->description ?? '');
                    $hasHtml = $policyContent !== strip_tags($policyContent);
                @endphp

                @if(trim($policyContent) === '')
                    <p>No content available.</p>
                @elseif($hasHtml)
                    {!! $policyContent !!}
                @else
                    <div class="whitespace-pre-line">{!! nl2br(e($policyContent)) !!}</div>
                @endif
            </div>
        </section>
    </main>

    @include('frontend.partials.site_footer')

    <script>
        lucide.createIcons();
    </script>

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

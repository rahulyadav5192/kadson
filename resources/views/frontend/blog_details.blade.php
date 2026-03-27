<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <title>{{ !empty($blog->blog_name) ? $blog->blog_name : 'Blog Details' }} - Kadsons</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #475569; }
        .bg-hero-overlay {
            background: linear-gradient(rgba(15, 30, 58, 0.75), rgba(15, 30, 58, 0.75)),
                url('{{ asset('Kadsons - Hero Images - Blog.webp') }}');
            background-size: cover;
            background-position: center;
        }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .btn-primary { background-color: #3A6EA5; color: #fff; transition: all .3s ease; }
        .btn-primary:hover { background-color: #2e5a8a; }
    </style>
</head>

<body class="bg-white">
    @include('frontend.partials.site_header', ['activeNav' => 'blog'])

    <main>
        <section class="relative h-[420px] flex items-center justify-center text-center text-white bg-hero-overlay px-4">
            <div class="max-w-4xl mt-12">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white">{{ $blog->blog_name ?? 'Blog Details' }}</h1>
                <div class="text-sm md:text-base text-gray-200">
                    {{ !empty($blog->blog_date) ? \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') : '' }}
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="mb-8">
                <a href="/blog"
                    class="bg-gray-100 hover:bg-gray-200 text-[#0F1E3A] px-5 py-2 rounded-full text-xs font-bold transition-all inline-flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i> Back to Blogs
                </a>
            </div>

            @if(!empty($blog->blog_image))
                <div class="w-full h-[460px] mb-14 overflow-hidden rounded-sm bg-[#0F1E3A]">
                    <img src="{{ asset('uploads/blogs/' . $blog->blog_image) }}" alt="{{ $blog->blog_name }}"
                        class="w-full h-full object-cover opacity-90">
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                <div class="lg:col-span-8">
                    @if(!empty($blog->short_description))
                        <div class="border-l-4 border-[#3A6EA5] pl-8 py-2 mb-12 italic text-[#475569] leading-relaxed text-xl">
                            {!! $blog->short_description !!}
                        </div>
                    @endif

                    <div class="prose prose-lg max-w-none text-[#475569] leading-relaxed space-y-10">
                        @forelse($blog_sections ?? [] as $section)
                            <div>
                                @if(!empty($section->title))
                                    <h2 class="text-2xl font-bold mb-5 text-[#0F1E3A]">{{ $section->title }}</h2>
                                @endif
                                @if(!empty($section->section_image))
                                    <div class="mb-6">
                                        <img src="{{ asset('uploads/blogs/' . $section->section_image) }}" alt="{{ $section->title }}"
                                            class="w-full rounded-sm">
                                    </div>
                                @endif
                                <p class="text-base">{!! $section->description !!}</p>
                            </div>
                        @empty
                            <div>
                                <p class="text-base">{!! $blog->short_description ?? 'No content available.' !!}</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-12">
                    <div class="bg-gray-50 p-8 rounded-sm">
                        <h4 class="font-bold mb-4 text-[#0F1E3A]">Recent Blogs</h4>
                        <div class="space-y-5">
                            @forelse(collect($blogs ?? [])->take(5) as $recent)
                                @php
                                    $recentSlug = !empty($recent->slug)
                                        ? $recent->slug
                                        : \Illuminate\Support\Str::slug($recent->blog_name ?: 'blog') . '-' . $recent->id;
                                @endphp
                                <a href="{{ route('blog.detail', ['slug' => $recentSlug]) }}" class="block group">
                                    <p class="text-sm font-semibold text-[#0F1E3A] group-hover:text-[#3A6EA5] transition-colors line-clamp-2">
                                        {{ $recent->blog_name }}
                                    </p>
                                    <p class="text-xs text-[#64748B] mt-1">
                                        {{ !empty($recent->blog_date) ? \Carbon\Carbon::parse($recent->blog_date)->format('M d, Y') : '' }}
                                    </p>
                                </a>
                            @empty
                                <p class="text-sm text-[#64748B]">No recent blogs available.</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold border-b border-gray-200 pb-3 mb-6 text-sm uppercase tracking-widest text-[#0F1E3A]">
                            Categories
                        </h4>
                        <ul class="space-y-4 text-sm font-medium">
                            @forelse($blog_categories ?? [] as $category)
                                @php
                                    $count = isset($arrCategoryWise[$category->id]) ? count($arrCategoryWise[$category->id]) : 0;
                                    $catSlug = !empty($category->slug)
                                        ? $category->slug
                                        : \Illuminate\Support\Str::slug(($category->category_name ?? $category->name ?? 'category')) . '-' . $category->id;
                                @endphp
                                <li class="flex justify-between items-center text-[#475569] hover:text-[#3A6EA5] transition-colors">
                                    <a href="{{ route('blog.list', ['category' => $catSlug]) }}">{{ $category->category_name ?? $category->name ?? 'Category' }}</a>
                                    <span class="text-xs font-bold">{{ $count }}</span>
                                </li>
                            @empty
                                <li class="text-[#64748B]">No categories available.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('frontend.partials.site_footer')

    <script>lucide.createIcons();</script>
</body>

</html>

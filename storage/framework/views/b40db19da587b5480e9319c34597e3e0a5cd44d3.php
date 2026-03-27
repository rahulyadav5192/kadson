<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo e(asset('common/icon.ico')); ?>" type="image/x-icon">
    
    <title>KADSONS | Premium Awards & Trophies Since 1990</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#3A6EA5',
                            heading: '#0F1E3A',
                            text: '#475569',
                            light: '#F1F5F9'
                        }
                    },
                    animation: {
                        marquee: 'marquee 25s linear infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(0%)' },
                            '100%': { transform: 'translateX(-50%)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #475569;
            /* Small text color */
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: #0F1E3A;
            /* Heading color */
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }

        .hero-bg {
            background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('<?php echo e(asset('assets/images/backgrounds/hero-bg.jpg')); ?>');
            background-size: cover;
            background-position: center;
        }

        .contact-bg {
            background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)), url('<?php echo e(asset('assets/images/backgrounds/contact-bg.jpg')); ?>');
            background-size: cover;
            background-position: center;
        }

        .footer-bg {
            background-color: #020617;
            color: white;
        }

        .btn-primary {
            background-color: #3A6EA5;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .tab-active {
            background-color: #3A6EA5;
            color: white;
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

<body class="bg-gray-50">
    <?php
    $heroBanner = isset($banners) && $banners->count() ? $banners->first() : null;
    $heroBannerImage = ($heroBanner && !empty($heroBanner->image))
        ? asset('uploads/banners/' . $heroBanner->image)
        : asset('assets/images/backgrounds/hero-bg.jpg');
    $heroBannerTitle = ($heroBanner && !empty($heroBanner->title))
        ? $heroBanner->title
        : 'Celebrating Excellence With Premium Awards';
    $heroBannerDescription = ($heroBanner && !empty($heroBanner->description))
        ? $heroBanner->description
        : 'Crafted with precision for corporate milestones. Discover our bespoke collection of luxury trophies and customized gifts.';
    ?>
    

    <?php echo $__env->make('frontend.partials.site_header', ['activeNav' => 'home'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    <!-- Hero Section -->
    <header class="hero-bg relative text-white min-h-screen flex items-center justify-center" style="background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('<?php echo e($heroBannerImage); ?>'); background-size: cover; background-position: center;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 w-full mb-12">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 text-white" data-aos="fade-down" data-aos-duration="1000">
                <?php echo e($heroBannerTitle); ?>

            </h1>
            <p class="text-gray-300 max-w-2xl mx-auto mb-10 text-lg" data-aos="fade-up" data-aos-duration="1000"
                data-aos-delay="200">
                <?php echo e($heroBannerDescription); ?>

            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4" data-aos="fade-up" data-aos-duration="1000"
                data-aos-delay="400">
                <a href="/products"
                    class="bg-brand-blue px-8 py-3.5 rounded-full font-semibold inline-flex items-center justify-center">
                    Browse Products
                </a>
                <a href="<?php echo e(route('catalogues.list')); ?>"
                    class="border border-white/30 hover:bg-white/10 px-8 py-3.5 rounded-full font-semibold transition-all inline-flex items-center justify-center">
                    Free Catalogue
                </a>
            </div>
        </div>
    </header>

    <!-- About / Milestones -->
    <section class="py-20 md:py-32 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-start">
                <div class="fade-up">
                    <span
                        class="text-[10px] sm:text-xs tracking-[0.2em] text-primary font-bold uppercase mb-4 block">Our
                        Story</span>
                    <h2
                        class="text-3xl md:text-4xl lg:text-5xl font-sans font-bold mt-2 mb-8 tracking-tight text-navy leading-tight">
                        A Journey of Quality and Trust</h2>
                    <div class="space-y-6 text-[#64748B] text-base md:text-lg font-light leading-relaxed">
                        <p>
                            Born in the heart of Abu Dhabi in 1990, Al Shumookh Sports &amp; Gifts has evolved into
                            a regional powerhouse for corporate gifts and recognition awards.
                        </p>
                        <p>
                            From those early beginnings, we have expanded from a local medal maker to a premier
                            regional partner for bespoke gifts, premium engraving, and breathtaking recognition
                            awards.
                        </p>
                        <p>
                            Over three decades, we have built a distinct reputation based on trust, quality
                            craftsmanship, and commitment to delivering the best for our clients. Our dedicated team
                            is the cornerstone of our company's sustainable and long-term success.
                        </p>
                    </div>
                </div>

                <div class="relative timeline-line space-y-10 mt-8 lg:mt-0 pl-1">
                    <!-- Milestone 1 -->
                    <div class="flex gap-6 items-start fade-up relative z-10" data-delay="0.0">
                        <div
                            class="flex-shrink-0 w-8 h-8 rounded-full bg-[#EBF3FC] flex items-center justify-center mt-1 outline outline-8 outline-white">
                            <i data-lucide="check" class="h-4 w-4 text-primary stroke-[3]"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-primary mb-1 block">1990</span>
                            <h4 class="font-bold font-sans text-lg text-navy mb-1">Founded in Abu Dhabi</h4>
                            <p class="text-sm text-[#64748B] font-light leading-relaxed">Established as the region's
                                premier trophy supplier in the heart of the UAE.</p>
                        </div>
                    </div>
                    <!-- Milestone 2 -->
                    <div class="flex gap-6 items-start fade-up relative z-10" data-delay="0.1">
                        <div
                            class="flex-shrink-0 w-8 h-8 rounded-full bg-[#EBF3FC] flex items-center justify-center mt-1 outline outline-8 outline-white">
                            <i data-lucide="check" class="h-4 w-4 text-primary stroke-[3]"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-primary mb-1 block">2005</span>
                            <h4 class="font-bold font-sans text-lg text-navy mb-1">Expanded Operations</h4>
                            <p class="text-sm text-[#64748B] font-light leading-relaxed">Serving international
                                clients with bespoke corporate gifts and custom awards.</p>
                        </div>
                    </div>
                    <!-- Milestone 3 -->
                    <div class="flex gap-6 items-start fade-up relative z-10" data-delay="0.2">
                        <div
                            class="flex-shrink-0 w-8 h-8 rounded-full bg-[#EBF3FC] flex items-center justify-center mt-1 outline outline-8 outline-white">
                            <i data-lucide="check" class="h-4 w-4 text-primary stroke-[3]"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-primary mb-1 block">2015</span>
                            <h4 class="font-bold font-sans text-lg text-navy mb-1">Major Corporate Partnerships</h4>
                            <p class="text-sm text-[#64748B] font-light leading-relaxed">Official supplier to
                                GCC-level government entities and large-scale corporate events.</p>
                        </div>
                    </div>
                    <!-- Milestone 4 -->
                    <div class="flex gap-6 items-start fade-up relative z-10" data-delay="0.3">
                        <div
                            class="flex-shrink-0 w-8 h-8 rounded-full bg-[#EBF3FC] flex items-center justify-center mt-1 outline outline-8 outline-white">
                            <i data-lucide="check" class="h-4 w-4 text-primary stroke-[3]"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-primary mb-1 block">2024</span>
                            <h4 class="font-bold font-sans text-lg text-navy mb-1">34 Years of Excellence</h4>
                            <p class="text-sm text-[#64748B] font-light leading-relaxed">Continuing our legacy of
                                quality craftsmanship and trust in every piece we create.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Brand Ticker -->
    <div class="py-12 border-y border-gray-100 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4">
            <p class="text-center text-xs font-bold text-brand-text opacity-60 uppercase tracking-widest mb-8">Trusted
                by Global Leaders</p>
            <div class="relative flex overflow-hidden group">
                <div
                    class="flex items-center gap-12 opacity-100  px-4 animate-marquee group-hover:[animation-play-state:paused] w-max">
                    <?php $__currentLoopData = array_merge(range(1, 10), range(1, 10)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e(asset('assets/images/logos/client' . $i . '.webp')); ?>" alt="Logo" class="h-20 flex-shrink-0">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Categories Section -->
    <?php
        $homeCategories = $homeCategories ?? collect();
        $categoryProducts = $categoryProducts ?? [];
        $productCategoriesData = $homeCategories->map(function ($category) use ($categoryProducts) {
            $products = collect($categoryProducts[$category->id] ?? [])->map(function ($product) {
                return [
                    'id' => (int) $product->id,
                    'name' => $product->name ?: 'Product',
                    'slug' => \Illuminate\Support\Str::slug($product->name ?: 'product') . '-' . $product->id,
                    'desc' => \Illuminate\Support\Str::limit(trim(strip_tags((string) $product->description)), 90),
                    'image' => !empty($product->image)
                        ? asset('uploads/product_items/' . $product->image)
                        : asset('assets/images/backgrounds/hero-bg.jpg'),
                ];
            })->values();

            return [
                'id' => (string) $category->id,
                'name' => $category->name,
                'products' => $products,
            ];
        })->values();
    ?>
    <section class="py-20 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-down">
                <h2 class="text-3xl font-bold text-brand-heading">Product Categories</h2>
                <div class="flex flex-wrap justify-center gap-2 mt-8">
                    <?php $__empty_1 = true; $__currentLoopData = $homeCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <button onclick="filterProducts('<?php echo e($category->id); ?>', event)"
                            class="tab-btn <?php echo e($loop->first ? 'tab-active bg-brand-blue text-white border border-brand-blue' : 'text-brand-text border border-gray-300 hover:border-brand-blue hover:bg-gray-100'); ?> px-6 py-2 rounded-full text-sm font-medium transition-all">
                            <?php echo e($category->name); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span class="text-sm text-brand-text">No categories available</span>
                    <?php endif; ?>
                </div>
            </div>

            <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-y-12 gap-x-8">
                <!-- Products will be generated here by JavaScript -->
            </div>

            <div class="mt-12 text-center">
                <a href="/products"
                    class="inline-block bg-brand-blue text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition-all">
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-brand-heading mb-4">Our Specialized Services</h2>
                <p class="text-brand-text max-w-3xl mx-auto text-[15px] leading-relaxed">
                    <span class="font-bold text-brand-heading">Kadsons</span> provides end-to-end printing and
                    customization services — from UV printing
                    and embroidery to engraving and heat transfer — delivering high-quality solutions for
                    businesses of all sizes.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div
                    class="bg-[#f8fafc] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                    <img src="https://images.pexels.com/photos/1509308/pexels-photo-1509308.jpeg"
                        class="w-full h-48 object-cover grayscale">
                    <div class="p-8 text-center border-t border-gray-100">
                        <h4 class="text-[17px] font-bold text-brand-heading mb-3">Screen Printing</h4>
                        <p class="text-[13px] text-brand-text leading-relaxed">State-of-the-art screen printing for
                            high-volume orders, ensuring durability and vibrant finishes.</p>
                    </div>
                </div>
                <div
                    class="bg-[#f8fafc] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                    <img src="https://images.pexels.com/photos/4378636/pexels-photo-4378636.jpeg"
                        class="w-full h-48 object-cover grayscale">
                    <div class="p-8 text-center border-t border-gray-100">
                        <h4 class="text-[17px] font-bold text-brand-heading mb-3">UV Printing</h4>
                        <p class="text-[13px] text-brand-text leading-relaxed">Direct-to-substrate printing technology
                            for crystal, acrylic, and wood with photo-realistic quality.</p>
                    </div>
                </div>
                <div
                    class="bg-[#f8fafc] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                    <img src="https://images.pexels.com/photos/14006558/pexels-photo-14006558.jpeg"
                        class="w-full h-48 object-cover grayscale">
                    <div class="p-8 text-center border-t border-gray-100">
                        <h4 class="text-[17px] font-bold text-brand-heading mb-3">Embroidery</h4>
                        <p class="text-[13px] text-brand-text leading-relaxed">Premium thread work for corporate
                            uniforms, caps, and promotional apparel in Sharjah and all over UAE.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <div
                    class="bg-[#f8fafc] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                    <img src="https://images.pexels.com/photos/7254428/pexels-photo-7254428.jpeg"
                        class="w-full h-48 object-cover grayscale">
                    <div class="p-8 text-center border-t border-gray-100">
                        <h4 class="text-[17px] font-bold text-brand-heading mb-3">Engraving</h4>
                        <p class="text-[13px] text-brand-text leading-relaxed">Laser engraving on metal, glass, and wood
                            for personalized touches on premium gifts.</p>
                    </div>
                </div>
                <div
                    class="bg-[#f8fafc] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                    <img src="https://images.pexels.com/photos/193057/pexels-photo-193057.jpeg"
                        class="w-full h-48 object-cover grayscale">
                    <div class="p-8 text-center border-t border-gray-100">
                        <h4 class="text-[17px] font-bold text-brand-heading mb-3">Heat Transfer Print</h4>
                        <p class="text-[13px] text-brand-text leading-relaxed">Custom logos or designs printed onto
                            transfer paper and then inked thermally to fabrics.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-white" data-aos="fade-in" data-aos-duration="1000">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-brand-heading">Trusted By Industry Leaders</h2>
                <p class="text-brand-text max-w-2xl mx-auto text-lg">Hear from those who have chosen excellence with us.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__empty_1 = true; $__currentLoopData = ($testimonials ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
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
                    ?>
                    <div class="bg-slate-50 p-8 rounded-2xl">
                        <div class="flex text-yellow-400 mb-4">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-brand-text text-sm italic mb-6">"<?php echo e($testimonial->quotes); ?>"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center">
                                <span class="text-[11px] font-bold text-brand-heading"><?php echo e($initials); ?></span>
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-brand-heading"><?php echo e($testimonial->person_name); ?></h5>
                                <p class="text-[10px] text-brand-text uppercase tracking-wide"><?php echo e($testimonial->designation); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-brand-text col-span-full text-center">No testimonials available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Blogs Section -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-brand-heading">Blogs</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__empty_1 = true; $__currentLoopData = ($blogs ?? collect())->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $blogDetailSlug = !empty($blog->slug)
                            ? $blog->slug
                            : \Illuminate\Support\Str::slug($blog->blog_name ?: 'blog') . '-' . $blog->id;
                    ?>
                    <a href="<?php echo e(route('blog.detail', ['slug' => $blogDetailSlug])); ?>" class="bg-white rounded-2xl overflow-hidden shadow-sm group block">
                        <div class="h-56 overflow-hidden">
                            <img src="<?php echo e(!empty($blog->blog_image) ? asset('uploads/blogs/' . $blog->blog_image) : asset('assets/images/backgrounds/hero-bg.jpg')); ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                alt="<?php echo e($blog->blog_name); ?>">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-2 text-[10px] font-bold text-brand-blue uppercase mb-3">
                                <span>Blog</span>
                                <span class="text-gray-300">•</span>
                                <span><?php echo e(!empty($blog->blog_date) ? \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') : ''); ?></span>
                            </div>
                            <h4 class="font-bold text-brand-heading mb-3 group-hover:text-brand-blue transition-colors">
                                <?php echo e($blog->blog_name); ?>

                            </h4>
                            <p class="text-xs text-brand-text line-clamp-2">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags((string) $blog->short_description), 110)); ?>

                            </p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-brand-text col-span-full text-center">No blogs available.</p>
                <?php endif; ?>
            </div>

            <div class="mt-12 text-center">
                <a href="/blog"
                    class="inline-block bg-brand-blue text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition-all">
                    View All Blogs
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-bg py-20 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-900/60 backdrop-blur-md p-10 rounded-3xl border border-white/10">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold mb-4 uppercase tracking-wider text-white">Submit Your Enquiry</h2>
                    <p class="text-gray-300 text-sm">Fill out the form below and our team will get back to you within 24
                        hours.</p>
                </div>

                <form id="contactForm" method="POST" action="<?php echo e(route('contact.submit')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php echo csrf_field(); ?>
                    <div class="col-span-full md:col-span-1">
                        <input type="text" name="name" required placeholder="Your Name"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder:text-gray-400 focus:outline-none focus:border-brand-blue">
                    </div>
                    <div class="col-span-full md:col-span-1">
                        <input type="email" name="email" required placeholder="Email Address"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder:text-gray-400 focus:outline-none focus:border-brand-blue">
                    </div>
                    <div class="col-span-full md:col-span-2">
                        <input type="text" name="contact_no" required placeholder="Phone Number"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder:text-gray-400 focus:outline-none focus:border-brand-blue">
                    </div>
                    <div class="col-span-full md:col-span-2">
                        <input type="text" name="subject" required placeholder="Subject / Category"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder:text-gray-400 focus:outline-none focus:border-brand-blue">
                    </div>
                    <div class="col-span-full md:col-span-2">
                        <textarea rows="4" name="message" required placeholder="How can we help you?"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder:text-gray-400 focus:outline-none focus:border-brand-blue"></textarea>
                    </div>
                    <div class="col-span-full md:col-span-2">
                        <p id="contactFormFeedback" class="text-sm text-center text-white/90 hidden"></p>
                    </div>
                    <div class="col-span-full md:col-span-2">
                        <button type="submit"
                            class="w-full bg-brand-blue hover:opacity-90 py-4 rounded-lg font-bold transition-all shadow-lg shadow-black/20">
                            Submit Your Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php echo $__env->make('frontend.partials.site_footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script>
        lucide.createIcons();

        const categoriesData = <?php echo json_encode($productCategoriesData, 15, 512) ?>;

        const grid = document.getElementById('product-grid');
        let currentCategory = categoriesData.length ? categoriesData[0].id : null;

        function renderProducts() {
            grid.innerHTML = '';
            if (!currentCategory) {
                grid.innerHTML = '<p class="text-brand-text col-span-full text-center">No products found.</p>';
                return;
            }

            const selectedCategory = categoriesData.find((c) => String(c.id) === String(currentCategory));
            const products = selectedCategory ? selectedCategory.products : [];

            if (!products.length) {
                grid.innerHTML = '<p class="text-brand-text col-span-full text-center">No products in this category.</p>';
                return;
            }

            products.forEach((p, i) => {
                const card = document.createElement('div');
                card.className = 'product-card group cursor-pointer bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col overflow-hidden';
                card.setAttribute('data-aos', 'fade-up');
                card.setAttribute('data-aos-delay', (i * 100).toString());
                card.innerHTML = `
                    <div class="relative aspect-[4/3] w-full overflow-hidden flex items-center justify-center bg-gray-50 border-b border-gray-100">
                        <img src="${p.image}" alt="${p.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 mix-blend-multiply">
                    </div>
                    <div class="p-6 flex flex-col flex-grow bg-white">
                        <h3 class="font-bold text-[16px] tracking-wide mb-2 text-[#0F1E3A]">${p.name}</h3>
                        <p class="text-[13px] mb-6 leading-relaxed line-clamp-2 text-[#475569] flex-grow">${p.desc}</p>
                        <div class="flex flex-row justify-between items-center mt-auto">
                            <a href="/product/${p.slug}" class="font-bold text-[14px] text-[#0F1E3A]">View Details</a>
                            <a href="/product/${p.slug}" class="w-8 h-8 rounded-full border border-[#3A6EA5]/50 inline-flex items-center justify-center text-[#3A6EA5] group-hover:bg-[#3A6EA5] group-hover:text-white transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
            lucide.createIcons();
        }

        function filterProducts(category, e) {
            currentCategory = category;
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('tab-active', 'bg-brand-blue', 'text-white'));
            buttons.forEach(btn => btn.classList.add('text-brand-text'));
            if (e && e.currentTarget) {
                e.currentTarget.classList.remove('text-brand-text', 'hover:bg-gray-100');
                e.currentTarget.classList.add('tab-active', 'bg-brand-blue', 'text-white');
            }

            grid.style.opacity = '0';
            setTimeout(() => {
                renderProducts();
                grid.style.opacity = '1';
                grid.style.transition = 'opacity 0.3s ease-in-out';
            }, 100);
        }

        // Initial render
        renderProducts();

        document.getElementById('contactForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = this;
            const btn = form.querySelector('button[type="submit"]');
            const feedback = document.getElementById('contactFormFeedback');
            const originalText = btn.innerText;

            btn.innerText = 'Sending...';
            btn.disabled = true;
            feedback.classList.add('hidden');
            feedback.textContent = '';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    form.reset();
                    btn.innerText = 'Message Sent Successfully!';
                    btn.classList.add('bg-green-600');
                    btn.classList.remove('bg-brand-blue');
                    feedback.textContent = result.message || 'Thank you! Your inquiry has been submitted.';
                    feedback.classList.remove('hidden');
                } else {
                    throw new Error(result.message || 'Unable to submit form');
                }
            } catch (error) {
                feedback.textContent = error.message || 'Something went wrong. Please try again.';
                feedback.classList.remove('hidden');
            } finally {
                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.classList.remove('bg-green-600');
                    btn.classList.add('bg-brand-blue');
                    btn.disabled = false;
                }, 2500);
            }
        });

        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 100
        });

        window.addEventListener('scroll', function () {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('bg-slate-900/95', 'backdrop-blur-md', 'shadow-lg');
                nav.classList.remove('absolute');
                nav.classList.add('fixed');
            } else {
                nav.classList.remove('bg-slate-900/95', 'backdrop-blur-md', 'shadow-lg', 'fixed');
                nav.classList.add('absolute');
            }
        });
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Keep this init here after loading the library if the library is deferred, but AOS handles it well -->
    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 50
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

</html><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/kadson/resources/views/frontend/index.blade.php ENDPATH**/ ?>
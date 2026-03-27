@php
    $footerContact = $contact_details ?? \App\Models\ContactDetails::find(1);
@endphp

<footer class="bg-white border-t border-[#3A6EA5]/20 pt-20 pb-10 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-20">
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <a href="/" aria-label="Go to homepage">
                        <img src="{{ asset('assets/images/logo-footer.png') }}" alt="KADSONS Logo" class="h-24">
                    </a>
                </div>
                <div class="flex gap-4 pt-4">
                    @if(!empty($footerContact?->facebook))
                        <a href="{{ $footerContact->facebook }}" target="_blank" rel="noopener noreferrer" class="text-brand-blue hover:text-[#3A6EA5] transition-colors">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                    @endif
                    @if(!empty($footerContact?->instagram))
                        <a href="{{ $footerContact->instagram }}" target="_blank" rel="noopener noreferrer" class="text-brand-blue hover:text-[#3A6EA5] transition-colors">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                    @endif
                    @if(!empty($footerContact?->twitter))
                        <a href="{{ $footerContact->twitter }}" target="_blank" rel="noopener noreferrer" class="text-brand-blue hover:text-[#3A6EA5] transition-colors">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h4 class="font-bold mb-6 text-[#3A6EA5]">Quick Links</h4>
                <ul class="space-y-4 text-sm text-[#3A6EA5]">
                    <li><a href="/" class="hover:text-[#3A6EA5] transition-colors">Home</a></li>
                    <li><a href="/about" class="hover:text-[#3A6EA5] transition-colors">About Us</a></li>
                    <li><a href="/products" class="hover:text-[#3A6EA5] transition-colors">Our Products</a></li>
                    <li><a href="/blog" class="hover:text-[#3A6EA5] transition-colors">Blogs</a></li>
                    <li><a href="/contact" class="hover:text-[#3A6EA5] transition-colors">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-6 text-[#3A6EA5]">Explore More</h4>
                <ul class="space-y-4 text-sm text-[#3A6EA5]">
                    <li><a href="/products" class="hover:text-[#3A6EA5] transition-colors">Shop</a></li>
                    <li><a href="/services" class="hover:text-[#3A6EA5] transition-colors">Services</a></li>
                    <li><a href="/privacy-policy" class="hover:text-[#3A6EA5] transition-colors">Privacy Policy</a></li>
                    <li><a href="/products" class="hover:text-[#3A6EA5] transition-colors">Gift Collection</a></li>
                </ul>
            </div>

            <div class="space-y-4">
                <h4 class="font-bold mb-6 text-[#3A6EA5]">Contact</h4>
                <div class="text-[11px] font-bold text-[#3A6EA5] leading-relaxed uppercase">
                    AL SHUMOOKH SPORTS & GIFTS SHOP
                </div>
                <p class="text-xs text-[#3A6EA5]">{{ $footerContact?->address }}</p>
                <p class="text-xs text-[#3A6EA5]">Phone:
                    <a href="tel:{{ preg_replace('/\s+/', '', (string) ($footerContact?->mobile ?? '')) }}" class="hover:underline">
                        {{ $footerContact?->mobile }}
                    </a>
                </p>
                @if(!empty($footerContact?->mobile_2))
                    <p class="text-xs text-[#3A6EA5]">Phone:
                        <a href="tel:{{ preg_replace('/\s+/', '', (string) $footerContact->mobile_2) }}" class="hover:underline">
                            {{ $footerContact->mobile_2 }}
                        </a>
                    </p>
                @endif
                <p class="text-xs text-[#3A6EA5]">
                    <a href="mailto:{{ $footerContact?->email }}" class="hover:underline">{{ $footerContact?->email }}</a>
                </p>
            </div>
        </div>

        <div class="border-t border-[#3A6EA5]/20 pt-8 text-center">
            <p class="text-[10px] text-[#3A6EA5] tracking-wider">Copyright &copy; {{ date('Y') }} Kadsons. All Rights Reserved.</p>
        </div>
    </div>
</footer>

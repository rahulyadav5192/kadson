<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('common/icon.ico') }}" type="image/x-icon">
    <base href="{{ asset('templates') }}/">
    <title>Contact Us - KADSONS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap');

        :root {
            --primary-blue: #3A6EA5;
            --heading-dark: #0F1E3A;
            --text-small: #475569;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--text-small);
        }

        .serif-font {
            font-family: 'Playfair Display', serif;
            color: var(--heading-dark);
        }

        .text-heading {
            color: var(--heading-dark);
        }

        .text-small {
            color: var(--text-small);
        }

        .bg-hero {
            background: linear-gradient(rgba(15, 30, 58, 0.85), rgba(15, 30, 58, 0.85)),
                url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 80vh;
        }

        .content-card {
            background-color: #ffffff;
            border: 1px solid rgba(15, 30, 58, 0.08);
            box-shadow: 0 10px 25px -5px rgba(15, 30, 58, 0.1);
        }

        .input-field {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: var(--heading-dark);
        }

        .btn-primary {
            background-color: var(--primary-blue);
            transition: all 0.3s ease;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2d5684;
            transform: translateY(-1px);
        }

        .footer-bg {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .icon-box {
            background-color: rgba(58, 110, 165, 0.1);
            color: var(--primary-blue);
        }

        /* Bootstrap-style validation states */
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
        }

        .invalid-feedback {
            display: none;
            color: #dc3545;
            font-size: 0.75rem;
            margin-top: 0.35rem;
        }

        .is-invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>

<body>
    @php
        $pageContact = $contact_details ?? \App\Models\ContactDetails::find(1);
    @endphp

    @include('frontend.partials.site_header', ['activeNav' => 'contact'])


    <!-- Main Content -->
    <section class="bg-hero flex flex-col items-center justify-center px-4 pt-40 pb-20">
        <div class="max-w-7xl w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

            <!-- Contact Form Card -->
            <div class="lg:col-span-7 content-card p-8 md:p-12 rounded-3xl">
                <h2 class="serif-font text-4xl mb-6">Contact Us</h2>
                <p class="text-small mb-10 leading-relaxed text-sm md:text-base">
                    Partner with us for corporate programs or government events. Our consultants provide professional
                    assistance from concept to delivery.
                </p>

                <form id="contactForm" class="space-y-6 needs-validation" method="POST" action="{{ route('contact.submit') }}" novalidate>
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-heading">Full Name</label>
                            <input type="text" name="name" placeholder="John Doe" required minlength="2"
                                class="w-full input-field px-4 py-3 rounded-lg outline-none focus:ring-2 focus:ring-[#3A6EA5]/20">
                            <div class="invalid-feedback">Please enter your full name.</div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-wider font-bold text-heading">Entity /
                                Company</label>
                            <input type="text" name="subject" placeholder="Organization Name" required minlength="2"
                                class="w-full input-field px-4 py-3 rounded-lg outline-none focus:ring-2 focus:ring-[#3A6EA5]/20">
                            <div class="invalid-feedback">Please enter your company name.</div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-wider font-bold text-heading">Phone Number</label>
                        <input type="text" name="contact_no" placeholder="+971 00 000 0000" required minlength="6"
                            class="w-full input-field px-4 py-3 rounded-lg outline-none focus:ring-2 focus:ring-[#3A6EA5]/20">
                        <div class="invalid-feedback">Please enter a valid phone number.</div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-wider font-bold text-heading">Email Address</label>
                        <input type="email" name="email" placeholder="office@organization.com" required
                            class="w-full input-field px-4 py-3 rounded-lg outline-none focus:ring-2 focus:ring-[#3A6EA5]/20">
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-wider font-bold text-heading">Project
                            Details</label>
                        <textarea rows="5" name="project_details" required minlength="10"
                            class="w-full input-field px-4 py-3 rounded-lg outline-none focus:ring-2 focus:ring-[#3A6EA5]/20 resize-none"></textarea>
                        <div class="invalid-feedback">Please share project details (minimum 10 characters).</div>
                    </div>

                    <input type="hidden" name="message" id="contact_message">

                    <button type="submit"
                        class="w-full btn-primary py-4 rounded-full font-bold text-sm tracking-wide mt-4 shadow-lg shadow-blue-500/10">
                        Submit
                    </button>
                    <p id="contactFormFeedback" class="text-sm text-center text-heading hidden"></p>
                </form>
            </div>

            <!-- Global Office Card -->
            <div class="lg:col-span-5 content-card p-8 md:p-12 rounded-3xl flex flex-col">
                <h2 class="serif-font text-4xl mb-6">Global Office</h2>
                <p class="text-small mb-10 leading-relaxed text-sm">
                    If you're interested in learning more about our products or services, please don't hesitate to
                    contact us. We look forward to hearing from you!
                </p>

                <div class="space-y-6 mb-12">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 icon-box rounded-lg flex-shrink-0 flex items-center justify-center">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <p class="text-heading text-sm font-medium">AL SHUMOOKH SPORTS & GIFTS SHOP <br><span
                                class="text-small font-normal">{{ $pageContact?->address }}</span></p>
                    </div>

                    <div class="flex gap-4 items-center">
                        <div class="w-10 h-10 icon-box rounded-lg flex-shrink-0 flex items-center justify-center">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <p class="text-heading text-sm font-medium">Phone:
                            <span class="text-small font-normal">
                                <a href="tel:{{ preg_replace('/\s+/', '', (string) ($pageContact?->mobile ?? '')) }}" class="hover:underline">
                                    {{ $pageContact?->mobile }}
                                </a>
                            </span>
                        </p>
                    </div>

                    @if(!empty($pageContact?->mobile_2))
                        <div class="flex gap-4 items-center">
                            <div class="w-10 h-10 icon-box rounded-lg flex-shrink-0 flex items-center justify-center">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <p class="text-heading text-sm font-medium">Phone:
                                <span class="text-small font-normal">
                                    <a href="tel:{{ preg_replace('/\s+/', '', (string) $pageContact->mobile_2) }}" class="hover:underline">
                                        {{ $pageContact->mobile_2 }}
                                    </a>
                                </span>
                            </p>
                        </div>
                    @endif

                    <div class="flex gap-4 items-center">
                        <div class="w-10 h-10 icon-box rounded-lg flex-shrink-0 flex items-center justify-center">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <p class="text-heading text-sm font-medium">Email: <span
                                class="text-small font-normal"><a href="mailto:{{ $pageContact?->email }}" class="hover:underline">{{ $pageContact?->email }}</a></span></p>
                    </div>
                </div>

                <div class="mt-auto pt-8 border-t border-slate-100">
                    <h3 class="serif-font text-xl mb-3">Timing:</h3>
                    <div class="text-small text-xs space-y-1">
                        <p class="font-medium text-heading">Monday to Saturday</p>
                        <p>9:00 AM – 1:30 PM & 4:00 PM – 9:00 PM</p>
                        <p class="pt-2 font-medium text-red-500">Sunday : OFF</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('frontend.partials.site_footer')

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Bootstrap-style client-side validation
        const contactForm = document.getElementById('contactForm');
        const contactInputs = contactForm
            ? contactForm.querySelectorAll('input[required], textarea[required]')
            : [];

        function updateFieldValidationState(field) {
            if (field.checkValidity()) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }

        contactInputs.forEach((field) => {
            field.addEventListener('input', () => updateFieldValidationState(field));
            field.addEventListener('blur', () => updateFieldValidationState(field));
        });

        // Real submit to backend (stores in contact_us and appears in admin enquiry list)
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();

            let hasError = false;
            contactInputs.forEach((field) => {
                updateFieldValidationState(field);
                if (!field.checkValidity()) {
                    hasError = true;
                }
            });

            if (hasError) {
                const firstInvalid = contactForm.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            const projectDetailsField = contactForm.querySelector('textarea[name="project_details"]');
            const messageField = document.getElementById('contact_message');
            const feedback = document.getElementById('contactFormFeedback');
            if (messageField && projectDetailsField) {
                messageField.value = projectDetailsField.value;
            }

            const btn = e.target.querySelector('button');
            const originalText = btn.innerText;
            btn.innerText = 'Sending Inquiry...';
            btn.disabled = true;
            if (feedback) {
                feedback.classList.add('hidden');
                feedback.textContent = '';
            }

            fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(contactForm)
            })
                .then(async (response) => {
                    const result = await response.json().catch(() => ({}));
                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Unable to submit enquiry.');
                    }

                    btn.innerText = 'Inquiry Sent!';
                    btn.style.backgroundColor = '#10b981';
                    if (feedback) {
                        feedback.textContent = result.message || 'Thank you! Your enquiry has been submitted.';
                        feedback.classList.remove('hidden');
                    }
                    contactForm.reset();
                    contactInputs.forEach((field) => field.classList.remove('is-invalid'));
                })
                .catch((error) => {
                    if (feedback) {
                        feedback.textContent = error.message || 'Something went wrong. Please try again.';
                        feedback.classList.remove('hidden');
                    }
                })
                .finally(() => {
                    setTimeout(() => {
                        btn.innerText = originalText;
                        btn.disabled = false;
                        btn.style.backgroundColor = '#3A6EA5';
                    }, 1500);
                });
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
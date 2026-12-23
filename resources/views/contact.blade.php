@extends('layouts.app')

@section('title', 'Contact Us | Lumbini Health Care Center')
@section('meta_description', 'Contact Lumbini Health Care Center in Bhairahawa for appointments, medical information, and clinic support.')

@section('content')
    @php
        $defaultGoogleMapEmbedUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d703.985477664591!2d83.4360163872834!3d27.516452088903485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39969b64e056b617%3A0xf9872f84742ecfd0!2sLumbini%20Health%20Care%20Center!5e1!3m2!1sen!2snp!4v1796289976325!5m2!1sen!2snp';
        $googleMapEmbedUrl = $siteSetting?->google_map_embed_url ?: $defaultGoogleMapEmbedUrl;
    @endphp
    <section class="relative isolate overflow-hidden bg-[#013220] py-16 text-white sm:py-20">
        <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#013220]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">// Contact the clinic</p>
            <h1 class="mt-3 font-['Prata',serif] text-4xl sm:text-5xl">Get In Touch</h1>
        </div>
    </section>
    <section class="bg-[#eceff1] py-12 sm:py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-[.82fr_1.18fr] overflow-hidden shadow-xl shadow-slate-300/40">
                <aside class="border-b border-slate-200 bg-white px-7 py-10 text-[#013220] sm:px-10 sm:py-14 lg:border-b-0 lg:border-r">
                    <p class="mb-4 text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">// Contact the clinic</p>
                    <h1 class="font-['Prata',serif] text-3xl sm:text-4xl leading-tight">Care and support are only a message away.</h1>
                    <p class="mt-5 text-sm sm:text-base leading-7 text-[#527163]">For appointments, clinical enquiries, or help finding the right service, contact our reception team.</p>

                    <div class="my-8 border-t border-slate-200"></div>
                    <div class="space-y-5">
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center border border-[#C9A227] text-xl text-[#C9A227]"><i class="fa-solid fa-location-dot"></i></span>
                            <div><p class="font-bold text-base">{{ $siteSetting?->location ?? 'Mayadevi-8, Motkolwa, Lumbini Road, Bhairahawa' }}</p><p class="text-sm text-[#527163]">Visit our clinic reception</p></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center border border-[#C9A227] text-xl text-[#C9A227]"><i class="fa-solid fa-envelope"></i></span>
                            <div><a href="mailto:{{ $siteSetting?->email ?? 'info@lumbinihealthcare.com' }}" class="font-bold text-base hover:text-[#0A6438] hover:underline">{{ $siteSetting?->email ?? 'info@lumbinihealthcare.com' }}</a><p class="text-sm text-[#527163]">We will respond as soon as possible</p></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center border border-[#C9A227] text-xl text-[#C9A227]"><i class="fa-solid fa-phone"></i></span>
                            <div><a href="tel:{{ preg_replace('/\s+/', '', $siteSetting?->phone ?? '+977-071-591486') }}" class="font-bold text-base hover:text-[#0A6438] hover:underline">{{ $siteSetting?->phone ?? '+977-071-591486' }}</a><p class="text-sm text-[#527163]">Call our reception team</p></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center border border-[#C9A227] text-xl text-[#C9A227]"><i class="fa-solid fa-clock"></i></span>
                            <div><p class="font-bold text-base">Sunday – Friday, 7:00 AM – 7:00 PM</p><p class="text-sm text-[#527163]">Emergency support available 24/7</p></div>
                        </div>
                    </div>
                    <div class="mt-8 flex items-center gap-3 border-t border-slate-200 pt-7 text-sm">
                        @foreach (['facebook' => 'facebook-f', 'instagram' => 'instagram', 'youtube' => 'youtube', 'linkedin' => 'linkedin-in'] as $network => $icon)
                            @if ($siteSetting?->{"{$network}_url"})
                                <a href="{{ $siteSetting->{"{$network}_url"} }}" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full border border-[#C9A227] text-[#C9A227] transition hover:bg-[#013220] hover:text-white"><i class="fa-brands fa-{{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </aside>

                <div class="bg-[#F8FAFC] px-7 py-10 sm:px-10 sm:py-14 lg:px-14">
                    <p class="text-xs font-bold tracking-[.18em] uppercase text-[#C9A227]">// What we do</p>
                    <h2 class="mt-3 font-['Prata',serif] text-3xl sm:text-4xl text-[#013220]">Get In Touch</h2>
                    <p class="mt-4 max-w-2xl text-sm sm:text-base leading-7 text-[#527163]">Send us your enquiry and our medical reception will guide you to the appropriate care, appointment, or clinic service.</p>

                    @if (session('success'))
                        <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="contact-form mt-7">
                        @csrf
                        <div class="grid grid-cols-1 gap-x-8 sm:grid-cols-2">
                            <div><label class="group block border-b border-slate-300 py-4">
                                <span class="sr-only">Your name</span><i class="fa-regular fa-user mr-3 text-[#C9A227]"></i>
                                <input name="name" value="{{ old('name') }}" required placeholder="Your name" class="w-[calc(100%-2rem)] appearance-none bg-transparent border-0 p-0 text-sm text-[#013220] placeholder:text-slate-500 outline-none ring-0 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0">
                            </label>@error('name')<p class="text-xs text-red-600 py-1">{{ $message }}</p>@enderror</div>
                            <div><label class="group block border-b border-slate-300 py-4">
                                <span class="sr-only">Cell phone</span><i class="fa-solid fa-mobile-screen-button mr-3 text-[#C9A227]"></i>
                                <input name="phone" value="{{ old('phone') }}" placeholder="Cell phone" class="w-[calc(100%-2rem)] appearance-none bg-transparent border-0 p-0 text-sm text-[#013220] placeholder:text-slate-500 outline-none ring-0 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0">
                            </label>@error('phone')<p class="text-xs text-red-600 py-1">{{ $message }}</p>@enderror</div>
                            <div><label class="group block border-b border-slate-300 py-4">
                                <span class="sr-only">Email</span><i class="fa-regular fa-envelope mr-3 text-[#C9A227]"></i>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-[calc(100%-2rem)] appearance-none bg-transparent border-0 p-0 text-sm text-[#013220] placeholder:text-slate-500 outline-none ring-0 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0">
                            </label>@error('email')<p class="text-xs text-red-600 py-1">{{ $message }}</p>@enderror</div>
                            <div><label class="group block border-b border-slate-300 py-4">
                                <span class="sr-only">Subject</span><i class="fa-regular fa-pen-to-square mr-3 text-[#C9A227]"></i>
                                <input name="subject" value="{{ old('subject') }}" placeholder="Subject" class="w-[calc(100%-2rem)] appearance-none bg-transparent border-0 p-0 text-sm text-[#013220] placeholder:text-slate-500 outline-none ring-0 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0">
                            </label>@error('subject')<p class="text-xs text-red-600 py-1">{{ $message }}</p>@enderror</div>
                        </div>
                        <label class="group block border-b border-slate-300 py-4">
                            <span class="sr-only">Message</span><i class="fa-regular fa-message align-top mr-3 text-[#C9A227]"></i>
                            <textarea name="message" required rows="5" placeholder="Message" class="w-[calc(100%-2rem)] resize-y appearance-none bg-transparent border-0 p-0 text-sm text-[#013220] placeholder:text-slate-500 outline-none ring-0 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0">{{ old('message') }}</textarea>
                        </label>@error('message')<p class="text-xs text-red-600 py-1">{{ $message }}</p>@enderror
                        <button type="submit" class="mt-7 inline-flex rounded-full bg-[#0A6438] px-7 py-3.5 text-sm font-bold text-white shadow-md hover:bg-[#013220] active:scale-95 transition">Send message <i class="fa-solid fa-arrow-right ml-2"></i></button>
                    </form>
                </div>
            </div>

            <section class="mt-10 overflow-hidden bg-white shadow-lg shadow-slate-300/30" aria-labelledby="clinic-location-title">
                <div class="flex flex-col gap-2 border-b border-slate-200 px-7 py-6 sm:px-10 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">// Find us</p>
                        <h2 id="clinic-location-title" class="mt-2 font-['Prata',serif] text-2xl text-[#013220]">Visit Lumbini Health Care Center</h2>
                    </div>
                    <p class="text-sm text-[#527163]">{{ $siteSetting?->location ?? 'Mayadevi-8, Motkolwa, Lumbini Road, Bhairahawa' }}</p>
                </div>
                <iframe
                    src="{{ $googleMapEmbedUrl }}"
                    class="block h-[340px] w-full border-0 sm:h-[420px]"
                    title="Lumbini Health Care Center location"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </section>
        </div>
    </section>
@endsection

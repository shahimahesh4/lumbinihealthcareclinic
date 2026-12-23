@extends('layouts.app')

@section('title', 'Book an Appointment | Lumbini Health Care Center')
@section('meta_description', 'Request an appointment with Lumbini Health Care Center in Bhairahawa. Select a service, preferred doctor, date, and time.')

@section('content')
    <section class="relative isolate overflow-hidden bg-[#013220] py-16 text-white sm:py-20">
        <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#013220]/85"></div>
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">// Appointment request</p>
            <h1 class="mt-3 max-w-3xl font-['Prata',serif] text-4xl leading-tight sm:text-5xl">Book Your Visit With Confidence</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-white/80 sm:text-lg">Tell us your preferred doctor, service, and schedule. Our reception team will confirm your appointment by phone.</p>
        </div>
    </section>

    <section class="bg-[#f5f8f6] py-12 sm:py-16 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[1.4fr_.6fr] lg:px-8">
            <aside class="rounded-2xl bg-[#013220] p-7 text-white shadow-xl sm:p-10 lg:order-2">
                <p class="text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">Simple and secure</p>
                <h2 class="mt-3 font-['Prata',serif] text-3xl leading-tight sm:text-4xl">We make clinic visits easier.</h2>
                <p class="mt-5 text-sm leading-7 text-white/75 sm:text-base">Submit your preferred schedule and our reception team will help arrange the right consultation for your needs.</p>

                <div class="mt-9 space-y-5 border-t border-white/15 pt-7">
                    <div class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-[#C9A227]"><i class="fa-solid fa-phone"></i></span>
                        <div>
                            <p class="font-bold">Reception support</p>
                            <a class="mt-1 inline-block text-sm text-white/75 hover:text-white hover:underline" href="tel:{{ preg_replace('/\s+/', '', $siteSetting?->phone ?? '+977-071-591486') }}">{{ $siteSetting?->phone ?? '+977-071-591486' }}</a>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-[#C9A227]"><i class="fa-solid fa-clock"></i></span>
                        <div>
                            <p class="font-bold">Clinic hours</p>
                            <p class="mt-1 text-sm text-white/75">Sunday – Friday, 7:00 AM – 7:00 PM</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-[#C9A227]"><i class="fa-solid fa-shield-heart"></i></span>
                        <div>
                            <p class="font-bold">Your privacy matters</p>
                            <p class="mt-1 text-sm text-white/75">Your details are shared only with our clinic team to arrange your visit.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-300/30 sm:p-10 lg:order-1">
                <div class="mb-7 border-b border-slate-100 pb-6">
                    <p class="text-xs font-bold uppercase tracking-[.18em] text-[#C9A227]">Request a consultation</p>
                    <h2 class="mt-2 font-['Prata',serif] text-3xl text-[#013220]">Appointment details</h2>
                    <p class="mt-3 text-sm leading-6 text-[#527163]">Fields marked with an asterisk are required. We will contact you to confirm availability.</p>
                </div>

                <div class="appointment-page-form">
                    <livewire:appointment-booking />
                </div>
            </div>
        </div>
    </section>
@endsection

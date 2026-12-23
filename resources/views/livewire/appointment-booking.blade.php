<div>
    @if ($successMessage)
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-7 text-emerald-800 shadow-sm animate-fade-in">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xl sm:text-2xl text-emerald-900 font-['Prata',serif]">Appointment Request Received</h4>
                    <p class="text-sm sm:text-base text-emerald-700 mt-2 leading-relaxed">{{ $successMessage }}</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-emerald-200/60 flex items-center justify-between">
                <button type="button" wire:click="$set('successMessage', null)" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-800 hover:text-emerald-950 uppercase tracking-wider underline">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Book Another Appointment</span>
                </button>
                <span class="text-sm font-semibold text-emerald-700">Ref: LHC-{{ rand(1000, 9999) }}</span>
            </div>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            <p class="rounded-xl border border-amber-100 bg-amber-50 px-4 py-3 text-sm font-medium leading-6 text-[#527163]">
                Fields marked with <span class="font-bold text-[#C9A227]">*</span> are required. We will confirm your appointment by phone.
            </p>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        Your Full Name <span class="text-[#C9A227]">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-user text-xs"></i>
                        </span>
                        <input type="text" wire:model="patient_name" autocomplete="name"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50 py-3 pl-9 pr-4 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition" />
                    </div>
                    @error('patient_name') <span class="text-xs text-[#C9A227] mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        Phone Number for Confirmation <span class="text-[#C9A227]">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-phone text-xs"></i>
                        </span>
                        <input type="tel" wire:model="patient_phone" autocomplete="tel" inputmode="tel"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50 py-3 pl-9 pr-4 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition" />
                    </div>
                    @error('patient_phone') <span class="text-xs text-[#C9A227] mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        Email Address (Optional)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-envelope text-xs"></i>
                        </span>
                        <input type="email" wire:model="patient_email" autocomplete="email"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50 py-3 pl-9 pr-4 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition" />
                    </div>
                    @error('patient_email') <span class="text-xs text-[#C9A227] mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        Clinical Department / Service
                    </label>
                    @if ($lockService)
                        @php($selectedService = $services->firstWhere('id', $service_id))
                        <div class="flex min-h-[48px] items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 text-sm font-semibold text-emerald-900" aria-label="Selected clinical service">
                            <i class="fa-solid fa-lock text-xs text-emerald-600"></i>
                            <span>{{ $selectedService?->title ?? 'Specialist consultation' }}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#527163]">Automatically selected for this specialist.</p>
                    @else
                    <select wire:model="service_id"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition">
                        <option value="">Select a medical service (optional)</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->title }}</option>
                        @endforeach
                    </select>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        {{ $lockDoctor ? 'Selected Doctor' : 'Preferred Doctor (Optional)' }}
                    </label>
                    @if ($lockDoctor)
                        @php($selectedDoctor = $doctors->firstWhere('id', $doctor_id))
                        <div class="flex min-h-[48px] items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 text-sm font-semibold text-emerald-900" aria-label="Selected doctor">
                            <i class="fa-solid fa-lock text-xs text-emerald-600"></i>
                            <span>{{ $selectedDoctor?->name ?? 'Selected specialist' }}@if ($selectedDoctor?->specialty) — {{ $selectedDoctor->specialty }}@endif</span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#527163]">This appointment is with the doctor whose profile you are viewing.</p>
                    @else
                    <select wire:model="doctor_id"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition">
                        <option value="">No preference — any available specialist</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialty }})</option>
                        @endforeach
                    </select>
                    @endif
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                        Appointment Date <span class="text-[#C9A227]">*</span>
                    </label>
                    <input type="date" wire:model="appointment_date" min="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition" />
                    <p class="mt-1.5 text-xs text-[#527163]">Choose a preferred future date for your visit.</p>
                    @error('appointment_date') <span class="text-xs text-[#C9A227] mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Time slot quick selection buttons -->
            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                    Preferred Time Slot <span class="text-[#C9A227]">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach(['09:00 AM', '11:00 AM', '02:30 PM', '05:00 PM'] as $slot)
                        <button type="button" wire:click="$set('appointment_time', '{{ $slot }}')"
                                class="rounded-xl border px-3 py-2.5 text-xs font-bold text-center transition {{ $appointment_time === $slot ? 'bg-[#0A6438] text-white border-[#C9A227] shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-300 hover:border-[#0A6438]' }}">
                            {{ $slot }}
                        </button>
                    @endforeach
                </div>
                <div class="mt-3">
                    <label class="mb-1.5 block text-xs font-semibold text-[#527163]">Other preferred time (optional)</label>
                    <input type="text" wire:model="appointment_time"
                           class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition" />
                </div>
                @error('appointment_time') <span class="text-xs text-[#C9A227] mt-1 block font-semibold">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-[#013220]">
                    Chief Complaint / Short Note
                </label>
                <textarea wire:model="message" rows="3"
                          class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-transparent focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0A6438] transition"></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" wire:loading.attr="disabled"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#0A6438] px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-[#0A6438]/25 transition-all duration-300 hover:bg-[#013220] active:scale-95 disabled:opacity-75">
                    <span wire:loading.remove class="flex items-center gap-2">
                        <span>Send Appointment Request</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </span>
                    <span wire:loading class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Processing Slot Request...
                    </span>
                </button>
            </div>

            <p class="pt-1 text-center text-xs text-[#527163]">
                &bull; Confidential &bull; Reception confirms by phone &bull; Call: <strong class="text-[#013220]">+977-071-591486</strong>
            </p>
        </form>
    @endif
</div>

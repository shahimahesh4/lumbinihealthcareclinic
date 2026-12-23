<div class="hidden items-center gap-2 lg:flex">
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-[#0A6438] px-3 py-2 text-sm font-bold text-white transition hover:bg-[#013220]" title="Visit public website">
        <x-filament::icon icon="heroicon-o-globe-alt" class="h-4 w-4" />
        Visit website
    </a>
    <div
        x-data="{
            dateTime: '',
            updateDateTime() {
                this.dateTime = new Intl.DateTimeFormat([], {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                }).format(new Date())
            },
        }"
        x-init="updateDateTime(); setInterval(() => updateDateTime(), 1000)"
        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-[#F8FAFC] px-3 py-2 text-sm font-semibold text-[#013220]"
        aria-label="Current date and time"
    >
        <x-filament::icon icon="heroicon-o-clock" class="h-4 w-4 text-[#C9A227]" />
        <span x-text="dateTime"></span>
    </div>
</div>

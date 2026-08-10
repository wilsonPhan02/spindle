{{--
    Date / time picker flatpickr bergaya Spindle (tema kalendernya sudah diatur di app.css),
    dipakai untuk field character detail bertipe Date & Time.
--}}
@props([
    'wireProperty',
    'value' => null,
    'mode' => 'date',
    'placeholder' => null,
])

@php
    $placeholder = $placeholder ?: ($mode === 'time' ? __('Select time') : __('Select date'));
@endphp

<div
    wire:ignore
    x-data="{
        val: @js((string) ($value ?? '')),
        instance: null,
        clear() {
            if (this.instance) this.instance.clear();
            this.val = '';
            $wire.set(@js($wireProperty), '');
        },
    }"
    x-init="
        instance = flatpickr($refs.input, {
            @if($mode === 'time')
                enableTime: true,
                noCalendar: true,
                dateFormat: 'H:i',
                time_24hr: true,
            @else
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd F Y',
            @endif
            static: true,
            position: 'below right',
            altInputClass: $refs.input.className,
            defaultDate: val || null,
            onChange: (dates, dateStr) => {
                val = dateStr;
                $wire.set(@js($wireProperty), dateStr);
            },
        });
    "
    class="w-full relative [&_.flatpickr-wrapper]:w-full"
>
    <input
        x-ref="input"
        type="text"
        readonly
        placeholder="{{ $placeholder }}"
        class="w-full px-4 py-2 pr-10 bg-bg-main border border-secondary-100 rounded-lg outline-none transition-colors hover:border-secondary-250 focus:border-secondary-250 text-subtext-100 text-app-body-medium placeholder:text-subtext-80 cursor-pointer"
    >

    {{-- Tombol bersihkan, muncul hanya kalau field-nya sudah terisi --}}
    <button
        type="button"
        x-show="val !== ''"
        x-cloak
        @click.stop="clear()"
        title="{{ __('Clear') }}"
        class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-5 h-5 rounded-full flex items-center justify-center text-subtext-90 hover:bg-black/10 hover:text-danger-100 transition-colors"
    >
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <div x-show="val === ''" class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-subtext-90">
        @if($mode === 'time')
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
        @else
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
        @endif
    </div>
</div>

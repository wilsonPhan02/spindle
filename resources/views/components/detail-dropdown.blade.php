{{--
    Dropdown bergaya Spindle (bukan <select> bawaan browser), dipakai untuk field
    character detail bertipe Dropdown / Yes-No dan untuk pemilih jenis input di popup.

    Dua cara pakai:
      1. Terhubung ke properti Livewire  -> <x-detail-dropdown wire-property="detailValues.xxx" :options="[...]" :value="..." />
      2. Terhubung ke state Alpine induk -> <x-detail-dropdown x-model="fieldEditor.type" :options="[...]" />
--}}
@props([
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'wireProperty' => null,
    'allowClear' => true,
])

@php
    $placeholder = $placeholder ?: __('Select...');
    $options = collect($options)->mapWithKeys(fn ($label, $key) => [(string) $key => (string) $label])->all();
@endphp

<div
    x-data="{
        open: false,
        selected: @js((string) ($value ?? '')),
        options: @js($options),
        placeholder: @js($placeholder),
        get selectedLabel() {
            return this.selected !== '' && this.options[this.selected] !== undefined
                ? this.options[this.selected]
                : this.placeholder;
        },
        pick(value) {
            this.selected = value;
            this.open = false;
            @if($wireProperty)
                $wire.set(@js($wireProperty), value);
            @endif
        },
    }"
    x-modelable="selected"
    @keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'relative w-full']) }}
>
    <button
        type="button"
        @click="open = !open"
        @click.away="open = false"
        class="w-full px-4 py-2 bg-bg-main border border-secondary-100 rounded-lg outline-none transition-colors text-app-body-medium flex items-center justify-between gap-2 cursor-pointer"
        :class="open ? 'border-secondary-250' : 'hover:border-secondary-250'"
    >
        <span class="truncate text-left" :class="selected !== '' ? 'text-subtext-100' : 'text-subtext-80'" x-text="selectedLabel"></span>
        <svg class="w-4 h-4 shrink-0 text-subtext-90 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
        style="display: none;"
        class="absolute z-50 w-full mt-1 origin-top overflow-hidden rounded-lg border border-secondary-50 bg-brand-10 shadow-xl"
    >
        <div class="max-h-56 overflow-y-auto custom-scrollbar py-1">
            @if($allowClear)
                <div
                    x-show="selected !== ''"
                    @click="pick('')"
                    class="px-4 py-2 cursor-pointer text-subtext-80 text-app-body-medium hover:bg-brand-100 hover:text-text-90 transition-colors"
                >
                    {{ $placeholder }}
                </div>
            @endif

            <template x-for="(label, value) in options" :key="value">
                <div
                    @click="pick(value)"
                    class="px-4 py-2 cursor-pointer text-text-80 text-app-body-medium transition-colors flex items-center justify-between gap-2 hover:bg-brand-100 hover:text-text-100"
                    :class="selected === value ? 'bg-brand-100/50 text-text-100 font-medium' : ''"
                >
                    <span class="truncate" x-text="label"></span>
                    <template x-if="selected === value">
                        <svg class="w-4 h-4 shrink-0 text-secondary-200" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                        </svg>
                    </template>
                </div>
            </template>
        </div>
    </div>
</div>

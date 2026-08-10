            <div class="border-t border-brand-150 pt-6 flex flex-col gap-6">
                <h3 class="text-app-feature text-secondary-200 tracking-wide flex items-center gap-2">
                    {{ __('DETAILS') }}
                    <button type="button" @click="window.dispatchEvent(new CustomEvent('open-edit-characters'))" class="text-text-80 hover:text-secondary-200 transition-colors">
                        <x-icons.rename class="w-3 h-3" />
                    </button>
                </h3>

                @forelse($detailGroups as $group)
                    <div wire:key="group-{{ $group['id'] }}" class="flex flex-col gap-3 {{ $loop->first ? '' : 'border-t border-brand-150 pt-6' }}">
                        <h4 class="text-app-heading-2 text-secondary-80 mb-2">{{ $group['name'] }}</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @forelse($group['fields'] as $field)
                                @php
                                    $inputClass = 'w-full px-4 py-2 bg-bg-main border border-secondary-100 rounded-lg outline-none transition-colors hover:border-secondary-250 focus:border-secondary-250 text-subtext-100 text-app-body-medium placeholder:text-subtext-80';
                                    $type = $field['type'] ?? 'text';
                                    $currentValue = $detailValues[$field['id']] ?? '';
                                    $property = 'detailValues.'.$field['id'];
                                @endphp
                                {{-- Type ikut masuk ke wire:key supaya subtree-nya benar-benar dibangun ulang
                                     saat jenis input diganti (penting untuk elemen ber-wire:ignore seperti flatpickr). --}}
                                <div wire:key="field-{{ $field['id'] }}-{{ $type }}" class="flex flex-col gap-1 text-left {{ $type === 'textarea' ? 'sm:col-span-2' : '' }}">
                                    <label class="text-app-feature text-text-70 truncate">{{ $field['name'] }}</label>

                                    @if($type === 'textarea')
                                        <textarea wire:model.live.debounce.500ms="{{ $property }}"
                                            @blur="$wire.$commit()"
                                            @keydown.escape="$event.target.blur()"
                                            rows="2" placeholder="{{ __('Enter value') }}"
                                            class="{{ $inputClass }} resize-none [field-sizing:content]">{{ $currentValue }}</textarea>

                                    @elseif($type === 'number')
                                        <input type="number" step="any" wire:model.live.debounce.500ms="{{ $property }}"
                                            @blur="$wire.$commit()"
                                            @keydown.enter="$event.target.blur()"
                                            @keydown.escape="$event.target.blur()"
                                            value="{{ $currentValue }}" placeholder="{{ __('Enter number') }}"
                                            class="{{ $inputClass }} [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">

                                    @elseif($type === 'date' || $type === 'time')
                                        <x-detail-datepicker :mode="$type" :wire-property="$property" :value="$currentValue" />

                                    @elseif($type === 'select')
                                        <x-detail-dropdown
                                            :wire-property="$property"
                                            :value="$currentValue"
                                            :options="collect($field['options'] ?? [])->mapWithKeys(fn ($option) => [$option => \App\Helpers\TextHelper::localizeDefaultName($option)])->all()"
                                        />

                                    @elseif($type === 'boolean')
                                        <x-detail-dropdown
                                            :wire-property="$property"
                                            :value="$currentValue"
                                            :options="['1' => __('Yes'), '0' => __('No')]"
                                        />

                                    @else
                                        <input type="text" wire:model.live.debounce.500ms="{{ $property }}"
                                            @blur="$wire.$commit()"
                                            @keydown.enter="$event.target.blur()"
                                            @keydown.escape="$event.target.blur()"
                                            value="{{ $currentValue }}" placeholder="{{ __('Enter value') }}"
                                            class="{{ $inputClass }}">
                                    @endif
                                </div>
                                 @empty
                                    <p class="text-subtext-90 font-medium text-app-feature">{{ __('No field in this group yet.') }}</p>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <p class="text-subtext-90 font-medium text-app-feature">{{ __('No detail groups yet.') }}</p>
                @endforelse
            </div>

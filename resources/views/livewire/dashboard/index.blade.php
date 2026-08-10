<?php

use Livewire\Volt\Component;
use App\Models\Section;
use App\Helpers\TextHelper;

new class extends Component {
    public $sections = [];

    public function mount() {
        $this->loadSections();
    }

    public function loadSections() {
        // Load section beserta project-nya, diurutkan project terbaru di atas
        // Hanya load section yang belum di-archive
        $this->sections = auth()->user()->sections()
            ->whereNull('archived_at')
            ->with(['projects' => function ($query) {
                $query->whereNull('archived_at')->orderBy('created_at', 'desc');
            }])
            ->orderByDesc('created_at')
            ->get();
    }

    public function addSection() {
        $sectionTitle = TextHelper::uniqueName(
            'Untitled Section',
            fn () => auth()->user()->sections()->pluck('title')
        );

        $section = auth()->user()->sections()->create([
            'title' => $sectionTitle
        ]);

        // Otomatis buat 1 project kosong saat section dibuat
        $projectTitle = TextHelper::uniqueName(
            'Untitled Project',
            fn () => auth()->user()->projects()->pluck('title')
        );

        $section->projects()->create([
            'user_id' => auth()->id(),
            'title' => $projectTitle
        ]);

        $this->loadSections();
        $this->dispatch('project-updated');
        $this->dispatch('show-toast', message: __('Saved'));
    }

    public function renameSection($sectionId, $newTitle) {
        $section = auth()->user()->sections()->find($sectionId);
        if ($section && trim($newTitle) !== '') {
            $section->update(['title' => trim($newTitle)]);
            $this->dispatch('show-toast', message: __('Saved'));
        }
        $this->loadSections();
    }

    public function addProject($sectionId) {
        $section = auth()->user()->sections()->find($sectionId);
        if ($section) {
            $projectTitle = TextHelper::uniqueName(
                'Untitled Project',
                fn () => auth()->user()->projects()->pluck('title')
            );

            $section->projects()->create([
                'user_id' => auth()->id(),
                'title' => $projectTitle
            ]);
            $this->loadSections();
            $this->dispatch('project-updated');
            $this->dispatch('show-toast', message: __('Saved'));
        }
    }

    public function archiveSection($sectionId) {
        $section = auth()->user()->sections()->find($sectionId);
        if ($section) {
            $section->update(['archived_at' => now()]);
            $this->loadSections();
            $this->dispatch('project-updated');
            $this->dispatch('show-toast', message: __('Archived'));
        }
    }
}; ?>

<div class="p-10 max-w-7xl mx-auto" x-data x-init="$nextTick(() => { 
    if (window.location.hash) {
        setTimeout(() => {
            const el = document.getElementById(window.location.hash.substring(1));
            if (el) el.scrollIntoView({behavior: 'smooth'});
        }, 50);
    }
})">
    <x-breadcrumb :items="[
        ['label' => __('Dashboard')]
    ]" />

    @php
        $displayName = Auth::user()->profile?->username ?? __('User');
        $nameLen = strlen($displayName);
        $titleSize = 'text-3xl lg:text-4xl';
        if ($nameLen >= 20) {
            $titleSize = 'text-xl lg:text-2xl';
        } elseif ($nameLen >= 12) {
            $titleSize = 'text-2xl lg:text-3xl';
        }
    @endphp

    <div class="bg-secondary-5 rounded-xl overflow-hidden mb-8 shadow-sm h-[200px] flex justify-between items-end">
        <div class="w-36 md:w-44 lg:w-48 mb-10 shrink-0 pointer-events-none">
            <x-left-dashboard class="w-full h-auto block" />
        </div>
        <div class="flex-1 self-center px-4 md:px-8 z-10 min-w-0 flex flex-col items-center"
             x-data="{
                 overflows: false,
                 distance: 0,
                 duration: 10,
                 checkOverflow() {
                     // Check after fonts render
                     setTimeout(() => {
                         if (!this.$refs.container || !this.$refs.text) return;
                         const container = this.$refs.container.clientWidth;
                         const text = this.$refs.text.scrollWidth;
                         if (text > container) {
                             this.overflows = true;
                             this.distance = (text + 48) - container + 24; // 48 for px-6, 24 for buffer
                             this.duration = Math.max(5, this.distance / 15); // slower speed
                         } else {
                             this.overflows = false;
                         }
                     }, 150);
                 }
             }"
             x-init="
                 const resizeObserver = new ResizeObserver(() => {
                     // Add a tiny delay to allow transitions (like sidebar toggle) to settle
                     setTimeout(() => checkOverflow(), 50);
                 });
                 resizeObserver.observe($refs.container);
             "
        >

            
            <div x-ref="container" class="w-full overflow-hidden flex" :class="overflows ? 'justify-start mask-image-fade' : 'justify-center'">
                <div x-ref="text" 
                     class="whitespace-nowrap"
                     :class="overflows ? 'welcome-marquee text-left px-6' : 'text-center'"
                     :style="overflows ? `--distance: -${distance}px; --duration: ${duration}s;` : ''"
                >
                    <h1 class="{{ $titleSize }} font-merriweather text-text-100 mb-2">
                        {{ __('Welcome') }} <span class="font-bold">{{ $displayName }}!</span>
                    </h1>
                </div>
            </div>
            
            <p class="text-app-body-large text-text-80 truncate w-full text-center">{!! __('Are u ready to spin the :yarn?', ['yarn' => '<span class="italic">'.__('yarn').'</span>']) !!}</p>
        </div>
        <div class="w-36 md:w-44 lg:w-48 mb-8 shrink-0 pointer-events-none flex justify-end">
            <x-right-dashboard class="w-full h-auto block" />
        </div>
    </div>

    @php
        $profile = Auth::user()->profile;
        $isProfileIncomplete = !$profile || !$profile->occupation || !$profile->gender || !$profile->birthdate || !$profile->avatar_url;
    @endphp

    @if($isProfileIncomplete)
        <div x-data="{ show: !localStorage.getItem('hide_profile_banner_v1_{{ auth()->id() }}') }" 
             x-show="show" 
             x-transition.opacity.duration.300ms
             class="mb-8 flex flex-col sm:flex-row items-center justify-between p-5 bg-card-bg border border-brand-150 rounded-xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] relative overflow-hidden group">
            
            <!-- decorative background elements -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-secondary-100/10 rounded-full blur-3xl pointer-events-none transition-all duration-700 group-hover:bg-secondary-100/20"></div>
            
            <div class="flex items-center gap-4 z-10 w-full sm:w-auto mb-4 sm:mb-0">
                <div>
                    <h3 class="text-[16px] font-merriweather text-text-100 font-semibold mb-0.5">{{ __('Complete Your Profile') }}</h3>
                    <p class="text-[13px] font-inter text-text-80">{{ __('Personalize your creative space and let your true writer persona shine.') }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 z-10 shrink-0 self-end sm:self-center">
                <a href="{{ route('settings', ['edit_profile' => 1]) }}" wire:navigate class="text-brand-10 text-[13px] font-inter px-5 py-2.5 bg-secondary-200 rounded-lg hover:bg-secondary-250 transition-colors shadow-sm font-medium flex items-center gap-2">
                    {{ __('Let\'s Go!') }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <button @click="show = false; localStorage.setItem('hide_profile_banner_v1_{{ auth()->id() }}', 'true')" class="p-2 text-subtext-90 hover:text-text-100 hover:bg-brand-100/50 rounded-md transition-colors" title="{{ __('Dismiss') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    @endif

    @if(count($sections) === 0)
        <div class="flex flex-col items-center justify-center mt-12">
            <x-empty-dashboard class="w-48 h-48 mb-6 opacity-80" />
            <h2 class="text-app-heading-1 text-subtext-80 mb-2">{{ __('Looks like it\'s a bit quiet in here...') }}</h2>
            <p class="text-app-body-large text-subtext-70">{{ __('Ready to create a new one?') }}</p>
        </div>
    @else
        <div class="space-y-12 mb-8">
            @foreach($sections as $section)
                <div id="section-{{ $section->section_id }}" x-data="{ editing: false, newName: {{ json_encode($section->title) }}, menuOpen: false }" class="relative scroll-mt-8">

                    <div class="flex justify-between items-center border-b border-brand-150 pb-2 mb-6">
                        <div class="w-full">
                            <h2
                                x-show="!editing"
                                @dblclick="editing = true; setTimeout(() => $refs.nameInput.focus(), 50)"
                                class="inline-block max-w-full text-2xl font-merriweather text-text-100 cursor-pointer select-none hover:text-secondary-200 transition-colors truncate align-middle"
                                title="{{ $section->title }}"
                            >
                                {{ \Illuminate\Support\Str::limit($section->title, 30) }}
                            </h2>

                            <div x-show="editing" class="flex items-center gap-3 w-1/2">
                                <input
                                    x-model="newName"
                                    x-ref="nameInput"
                                    maxlength="50"
                                    @keydown.enter="$wire.renameSection('{{ $section->section_id }}', newName); editing = false"
                                    @keydown.escape="editing = false; newName = {{ json_encode($section->title) }}"
                                    @click.away="$wire.renameSection('{{ $section->section_id }}', newName); editing = false"
                                    class="text-2xl font-merriweather text-text-100 bg-transparent border-b border-secondary-200 outline-none w-full focus:ring-0 px-0 py-0"
                                >
                                <span class="text-[12px] text-text-80 font-medium whitespace-nowrap shrink-0" x-text="newName.length + '/50'"></span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button wire:click="addProject('{{ $section->section_id }}')" class="p-2 text-text-80 hover:text-secondary-200 hover:bg-brand-150 rounded-md transition-colors cursor-pointer group relative">
                                <x-icons.add class="w-5 h-5" />
                                <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-text-100 text-brand-10 text-[11px] font-medium px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-50">{{ __('Add Project') }}</span>
                            </button>
                            <button @click="editing = true; setTimeout(() => $refs.nameInput.focus(), 50)" class="p-2 text-text-80 hover:text-secondary-200 hover:bg-brand-150 rounded-md transition-colors cursor-pointer group relative">
                                <x-icons.rename class="w-5 h-5" />
                                <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-text-100 text-brand-10 text-[11px] font-medium px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-50">{{ __('Rename') }}</span>
                            </button>
                            <button @click="$dispatch('open-archive-section-dialog', { id: '{{ $section->section_id }}' })" class="p-2 text-text-80 hover:text-warning-100 hover:bg-warning-100/10 rounded-md transition-colors cursor-pointer group relative">
                                <x-icons.archive class="w-5 h-5" />
                                <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-text-100 text-brand-10 text-[11px] font-medium px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-50">{{ __('Archive') }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex gap-6 overflow-x-auto pb-4 custom-scrollbar"
                         x-data="{ 
                             isDown: false, 
                             isDragging: false,
                             canScroll: false,
                             startX: 0, 
                             scrollLeft: 0,
                             checkScrollable() {
                                 this.canScroll = this.$el.scrollWidth > this.$el.clientWidth;
                                 return this.canScroll;
                             },
                             handleWheel(e) {
                                 if (this.checkScrollable() && e.deltaY !== 0) {
                                     const atLeft = this.$el.scrollLeft <= 0 && e.deltaY < 0;
                                     const atRight = Math.ceil(this.$el.scrollLeft + this.$el.clientWidth) >= this.$el.scrollWidth && e.deltaY > 0;
                                     
                                     if (!atLeft && !atRight) {
                                         e.preventDefault();
                                         this.$el.scrollBy({ left: e.deltaY * 1.5, behavior: 'smooth' });
                                     }
                                 }
                             },
                             startDrag(e) {
                                 if (!this.checkScrollable()) return;
                                 this.isDown = true;
                                 this.isDragging = false;
                                 this.startX = e.pageX - this.$el.offsetLeft;
                                 this.scrollLeft = this.$el.scrollLeft;
                             },
                             stopDrag() {
                                 this.isDown = false;
                                 setTimeout(() => this.isDragging = false, 200);
                             },
                             doDrag(e) {
                                 if (!this.isDown) return;
                                 const x = e.pageX - this.$el.offsetLeft;
                                 const walk = (x - this.startX) * 1.5;
                                 if (Math.abs(walk) > 5) {
                                     this.isDragging = true;
                                     e.preventDefault();
                                 }
                                 this.$el.scrollLeft = this.scrollLeft - walk;
                             }
                         }"
                         :class="{ 
                             'cursor-grab active:cursor-grabbing': canScroll, 
                             '[&_a]:pointer-events-none [&_button]:pointer-events-none': isDragging 
                         }"
                         x-init="checkScrollable()"
                         @mouseenter="checkScrollable()"
                         @wheel="handleWheel($event)"
                         @mousedown="startDrag($event)"
                         @mouseleave="stopDrag()"
                         @mouseup="stopDrag()"
                         @mousemove="doDrag($event)"
                         @click.capture="if(isDragging) { $event.preventDefault(); $event.stopPropagation(); }"
                    >

                        @foreach($section->projects as $project)
                            <a href="{{ route('projects.show', $project->project_id) }}" draggable="false" @dragstart.prevent wire:navigate class="w-44 shrink-0 group cursor-pointer block select-none">
                                <div class="w-full aspect-[1/1.6] relative mb-3">
                                    @if($project->cover_image_path)
                                        <div class="absolute inset-y-0 left-0 right-3 w-[calc(100%-12px)] h-full z-20 rounded-l-sm rounded-r-md overflow-hidden shadow-md bg-gradient-to-br from-secondary-50 to-secondary-150 p-[8px] border-r border-black/10 transition-shadow duration-300 group-hover:shadow-xl">
                                            <div class="w-full h-full overflow-hidden rounded-sm bg-brand-100">
                                                <img src="{{ Storage::url($project->cover_image_path) }}" class="w-full h-full object-cover" />
                                            </div>
                                        </div>
                                        <div class="absolute top-2 bottom-2 right-1.5 w-3 bg-gradient-to-r from-[#e9e1da] to-[#d9c5a4] border-y border-r border-[#c6b395] rounded-r-[2px] z-10 shadow-inner"></div>
                                        <div class="absolute inset-y-0 right-0 w-6 bg-[#8a6144] rounded-r-md z-0 shadow-sm border-l border-black/20 transition-shadow duration-300 group-hover:shadow-lg"></div>
                                    @else
                                        <x-default-project class="absolute inset-y-0 left-0 right-3 w-[calc(100%-12px)] h-full text-secondary-100 rounded-l-sm rounded-r-md shadow-md z-20 border-r border-black/10 transition-shadow duration-300 group-hover:shadow-xl" />
                                        <div class="absolute top-2 bottom-2 right-1.5 w-3 bg-gradient-to-r from-[#e9e1da] to-[#d9c5a4] border-y border-r border-[#c6b395] rounded-r-[2px] z-10 shadow-inner"></div>
                                        <div class="absolute inset-y-0 right-0 w-6 bg-[#8a6144] rounded-r-md z-0 shadow-sm border-l border-black/20 transition-shadow duration-300 group-hover:shadow-lg"></div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 mb-1">
                                    @if($project->icon_type === 'emoji')
                                        <span class="text-[16px] leading-none shrink-0">{{ $project->icon }}</span>
                                    @elseif($project->icon_type === 'image' && $project->icon)
                                        <img src="{{ Storage::url($project->icon) }}" alt="" class="w-4 h-4 object-cover rounded shrink-0">
                                    @else
                                        <x-icons.sidebar-book class="w-4 h-4 text-secondary-100 shrink-0 group-hover:text-secondary-200 transition-colors" />
                                    @endif
                                    <h3 class="text-app-body-medium text-text-100 truncate group-hover:text-secondary-200 transition-colors">{{ $project->title }}</h3>
                                </div>
                                <p class="text-[11px] font-medium text-subtext-90">{{ $project->created_at->translatedFormat('d F Y') }}</p>
                            </a>
                        @endforeach



                    </div>

                </div>
            @endforeach
        </div>

    @endif

    <!-- Floating Action Button for Add Section -->
    <button wire:click="addSection" class="group fixed bottom-10 right-10 flex flex-row-reverse items-center bg-secondary-200 text-brand-10 rounded-full h-14 transition-all duration-300 ease-out shadow-xl hover:bg-secondary-250 z-50 focus:outline-none cursor-pointer">
        <div class="flex items-center justify-center shrink-0 w-14 h-14 rounded-full">
            <svg class="w-6 h-6 transition-transform duration-300 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <span class="whitespace-nowrap font-medium text-[15px] max-w-0 opacity-0 group-hover:max-w-[300px] group-hover:opacity-100 overflow-hidden transition-all duration-300 group-hover:pl-6 group-hover:pr-2">
            {{ __('Add Section') }}
        </span>
    </button>

    <x-confirm-dialog
        eventName="open-archive-section-dialog"
        title="{{ __('Archive this Section?') }}"
        description="{{ __('Are you sure you want to archive this section? You can restore it from the Archive page.') }}"
        confirmText="{{ __('Yes, Archive') }}"
        cancelText="{{ __('Cancel') }}"
        submitAction="archiveSection"
        iconColor="text-warning-100"
        iconBg="bg-warning-100/10"
        btnColor="bg-warning-100 hover:bg-warning-100/90 text-white"
    >
        <x-slot:icon>
            <x-icons.archive class="w-12 h-12" />
        </x-slot:icon>
    </x-confirm-dialog>
</div>

<nav class="flex flex-col space-y-6">
    <!-- Main Navigation -->
    <div class="space-y-1">
        @if(isset($dynamicMenus) && $dynamicMenus->count() > 0)
            @foreach($dynamicMenus as $menu)
                @if($menu->is_parent)
                    {{-- Parent Menu (Group Header with children) --}}
                    <div x-data="{ open: {{ $loop->index < 2 ? 'true' : 'false' }} }" class="pt-4">
                        <button @click="open = !open"
                            class="flex items-center justify-between w-full px-3 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg">
                            <div class="flex items-center">
                                <h2 class="text-xs font-semibold uppercase tracking-wider">{{ $menu->name }}</h2>
                            </div>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        @if($menu->children && $menu->children->count() > 0)
                            <div x-show="open" class="mt-2 space-y-1">
                                @foreach($menu->children as $child)
                                    <a href="{{ $child->url }}"
                                        class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-white {{ request()->is(ltrim($child->url, '/') . '*') ? 'bg-white/20' : 'hover:bg-white/10' }}">
                                        @if($child->icon)
                                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                {!! $child->icon !!}
                                            </svg>
                                        @endif
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    {{-- Single Menu (Dashboard, etc) --}}
                    <a href="{{ $menu->url }}"
                        class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-white {{ request()->is(ltrim($menu->url, '/') . '*') ? 'bg-white/20' : 'hover:bg-white/10' }}">
                        @if($menu->icon)
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $menu->icon !!}
                            </svg>
                        @endif
                        {{ $menu->name }}
                    </a>
                @endif
            @endforeach
        @else
            {{-- Fallback jika tidak ada menu atau belum di-assign --}}
            <div class="px-3 py-2 text-sm text-white/70">
                <p>Tidak ada menu yang tersedia untuk role Anda.</p>
                <p class="text-xs mt-1">Silakan hubungi administrator.</p>
            </div>
        @endif
    </div>
</nav>

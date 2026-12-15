@php
    /**
     * Mapping URL menu ke URL-URL lain yang dianggap "aktif" untuk menu yang sama.
     * Key = URL menu (tanpa leading slash), Value = array pola request()->is()
     */
    $menuActiveAliases = [
        'pendaftaran'   => ['pendaftaran', 'pendaftaran/*', 'newpendaftaran', 'newpendaftaran/*'],
        'listpengujian' => ['listpengujian', 'pengujian/*'],
        'listrekom'     => ['listrekom', 'rekom/*'],
        'listcetakulang'=> ['listcetakulang', 'cetakulang/*'],
    ];

    /**
     * Cek apakah URL menu cocok dengan request saat ini.
     * - Jika URL punya query string: cocokkan path + query string secara exact.
     * - Jika tidak: cocokkan path (atau sub-path) saja, menggunakan alias jika ada.
     */
    $isMenuUrlActive = function (string $url) use ($menuActiveAliases) {
        $urlPath = ltrim(parse_url($url, PHP_URL_PATH) ?? '', '/');
        $urlQuery = parse_url($url, PHP_URL_QUERY);
        if ($urlQuery !== null) {
            return request()->is($urlPath) && request()->getQueryString() === $urlQuery;
        }
        // Gunakan alias patterns jika didefinisikan, fallback ke default
        $patterns = $menuActiveAliases[$urlPath] ?? [$urlPath, $urlPath . '/*'];
        return request()->is(...$patterns);
    };
@endphp
<nav class="flex flex-col space-y-6">
    <!-- Main Navigation -->
    <div class="space-y-1">
        @if(isset($dynamicMenus) && $dynamicMenus->count() > 0)
            @foreach($dynamicMenus as $menu)
                @if($menu->is_parent)
                    {{-- Parent Menu (Group Header with children) --}}
                    @php
                        $hasActiveChild = $menu->children && $menu->children->filter(function($c) use ($isMenuUrlActive) {
                            return $isMenuUrlActive($c->url ?? '');
                        })->count() > 0;
                    @endphp
                    <div x-data="{ open: {{ $hasActiveChild ? 'true' : 'false' }} }" class="pt-4">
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
                                        class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-white {{ $isMenuUrlActive($child->url ?? '') ? 'bg-white/20' : 'hover:bg-white/10' }}">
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
                        class="flex items-center px-3 py-2 text-sm font-medium rounded-lg text-white {{ $isMenuUrlActive($menu->url ?? '') ? 'bg-white/20' : 'hover:bg-white/10' }}">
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
            <div class="px-3 py-4 text-center">
                <div class="bg-white/10 rounded-lg p-4 border border-white/20">
                    <svg class="mx-auto h-12 w-12 text-white/50 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <p class="text-white font-medium mb-1">Tidak ada menu tersedia</p>
                    <p class="text-white/70 text-xs">Role Anda belum memiliki akses menu.<br>Silakan hubungi administrator.</p>
                </div>
            </div>
        @endif
    </div>
</nav>

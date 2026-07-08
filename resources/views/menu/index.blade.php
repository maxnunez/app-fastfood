<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $negocio?->nombre ?? 'Menú del Día' }}</title>
    @if ($negocio?->favicon)
        <link rel="icon" href="{{ asset('storage/' . $negocio->favicon) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '{{ $negocio?->color_primario ?? "#059669" }}',
                        secondary: '{{ $negocio?->color_secundario ?? "#d97706" }}',
                    }
                }
            }
        }
    </script>
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-[#1a1a1a] text-white min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">

        {{-- Header --}}
        <div class="text-center mb-10">
            @if ($negocio?->logo)
                <img src="{{ asset('storage/' . $negocio->logo) }}" alt="Logo" class="h-20 mx-auto mb-4">
            @endif
            <h1 class="text-4xl font-bold text-white">{{ $negocio?->nombre ?? 'Restaurante' }}</h1>
            @if ($negocio?->descripcion)
                <p class="text-gray-400 mt-2">{{ $negocio->descripcion }}</p>
            @endif
            @if ($negocio?->horario)
                <p class="text-sm text-gray-500 mt-1">{{ $negocio->horario }}</p>
            @endif
            <a href="{{ route('ordenar') }}"
                class="mt-4 inline-block px-8 py-4 text-lg font-bold rounded-xl text-white transition-all shadow-lg hover:scale-105 active:scale-95"
                style="background-color: {{ $negocio?->color_secundario ?? '#d97706' }}; box-shadow: 0 4px 14px {{ ($negocio?->color_secundario ?? '#d97706') }}40;">
                🍽️ Ordenar Ahora
            </a>
        </div>

        {{-- Categories & Products --}}
        @forelse($menu as $categoria => $items)
            <div class="mb-10">
                <h2 class="text-2xl font-bold pb-2 mb-4 text-white border-b-2 uppercase" style="border-color: {{ $negocio?->color_secundario ?? '#d97706' }}">
                    {{ $categoria }}
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($items as $item)
                        <div class="bg-[#2a2a2a] rounded-xl overflow-hidden hover:shadow-lg hover:scale-[1.02] transition-all duration-200">
                            @if ($item->producto->imagen)
                                <img src="{{ asset('storage/' . $item->producto->imagen) }}"
                                    alt="{{ $item->producto->nombre }}"
                                    class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-[#3a3a3a] flex items-center justify-center">
                                    <span class="text-5xl">🍽️</span>
                                </div>
                            @endif
                            <div class="p-4">
                                <h3 class="font-semibold text-white text-lg leading-tight">{{ $item->producto->nombre }}</h3>
                                @if ($item->producto->descripcion)
                                    <p class="text-gray-400 text-sm mt-1 line-clamp-2">{{ $item->producto->descripcion }}</p>
                                @endif
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-xl font-bold" style="color: {{ $negocio?->color_secundario ?? '#d97706' }}">
                                        Bs. {{ number_format($item->producto->precio, 2) }}
                                    </span>
                                    @if ($item->disponible > 0)
                                        <span class="text-xs text-gray-500">Stock: {{ $item->disponible }}</span>
                                    @elseif($item->cantidad_inicial > 0 && $item->disponible <= 0)
                                        <span class="text-xs text-red-500 font-medium">Agotado</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🍽️</div>
                <h2 class="text-2xl font-semibold text-gray-400">Menú no disponible</h2>
                <p class="text-gray-500 mt-2">El menú de hoy aún no ha sido publicado.</p>
            </div>
        @endforelse

        {{-- Footer --}}
        <footer class="text-center text-gray-500 text-sm mt-12 border-t border-gray-800 pt-6">
            @if ($negocio?->direccion)
                <p>{{ $negocio->direccion }}</p>
            @endif
            @if ($negocio?->telefono)
                <p class="mt-1">{{ $negocio->telefono }}</p>
            @endif
            @if ($negocio?->whatsapp)
                <p class="mt-2">
                    <a href="https://wa.me/{{ $negocio->whatsapp }}" target="_blank" class="inline-flex items-center gap-1 text-green-400 hover:text-green-300 font-medium">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                </p>
            @endif
            @php
                $socials = [
                    'facebook_url' => ['label' => 'Facebook', 'icon' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
                    'instagram_url' => ['label' => 'Instagram', 'icon' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z'],
                    'tiktok_url' => ['label' => 'TikTok', 'icon' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'],
                    'twitter_url' => ['label' => 'Twitter / X', 'icon' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
                    'youtube_url' => ['label' => 'YouTube', 'icon' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'],
                    'telegram_url' => ['label' => 'Telegram', 'icon' => 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z'],
                ];
            @endphp
            <div class="flex justify-center gap-4 mt-3 flex-wrap">
                @foreach ($socials as $field => $social)
                    @if ($negocio?->$field)
                        <a href="{{ $negocio->$field }}" target="_blank" class="inline-flex items-center gap-1.5 text-gray-500 hover:text-gray-300 text-sm font-medium transition-colors" title="{{ $social['label'] }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $social['icon'] }}"/></svg>
                            <span class="hidden sm:inline">{{ $social['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
            <p class="mt-6">&copy; {{ date('Y') }} {{ $negocio?->nombre ?? 'Restaurante' }}</p>
        </footer>
    </div>
</body>

</html>
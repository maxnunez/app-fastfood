<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $negocio?->nombre ?? 'Restaurante' }} - Ordenar</title>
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
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .overflow-y-auto::-webkit-scrollbar { width: 4px; }
        .overflow-y-auto::-webkit-scrollbar-track { background: #1a1a1a; border-radius: 2px; }
        .overflow-y-auto::-webkit-scrollbar-thumb { background: #4a4a4a; border-radius: 2px; }
        .overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #5a5a5a; }
    </style>
</head>

<body class="bg-[#1a1a1a] text-white min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">

        {{-- Header --}}
        <div class="text-center mb-8">
            @if ($negocio?->logo)
                <img src="{{ asset('storage/' . $negocio->logo) }}" alt="Logo" class="h-16 mx-auto mb-3">
            @endif
            <h1 class="text-3xl font-bold text-white">{{ $negocio?->nombre ?? 'Restaurante' }}</h1>
            <p class="text-gray-400 mt-1">Haz tu pedido y paga en caja</p>
            <a href="{{ url('/') }}" class="text-sm text-gray-400 hover:text-white transition-colors">&larr; Volver al menú</a>
        </div>

        @if($menu->isEmpty())
        <div class="text-center py-16">
            <div class="text-6xl mb-4">😕</div>
            <h2 class="text-xl font-semibold text-gray-300">Menú no disponible hoy</h2>
            <p class="text-gray-500 mt-2 mb-6">Hoy no hay productos disponibles. Vuelva más tarde.</p>
            <a href="{{ url('/') }}" class="inline-block px-6 py-3 rounded-xl bg-primary-600 text-white font-bold hover:bg-primary-700 transition-colors">
                Volver al inicio
            </a>
        </div>
        @else
        @if (session('success'))
        <div class="bg-green-900/50 border border-green-600 text-green-300 rounded-xl p-6 mb-6 text-center">
            <div class="text-4xl mb-2">✅</div>
            <p class="text-lg font-semibold">{{ session('success') }}</p>
        </div>
        @endif

        @if ($errors->any())
        <div class="bg-red-900/50 border border-red-600 text-red-300 rounded-xl p-4 mb-6">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('ordenar.guardar') }}" id="orderForm" onsubmit="return prepararFormulario()">
            @csrf

            @forelse($menu as $categoria => $items)
            <div class="mb-8">
                <h2 class="text-xl font-bold pb-2 mb-3 text-white border-b-2 uppercase" style="border-color: {{ $negocio?->color_secundario ?? '#d97706' }}">
                    {{ $categoria }}
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($items as $item)
                    <div class="bg-[#2a2a2a] rounded-xl overflow-hidden hover:shadow-lg transition-all duration-200">
                        @if ($item->producto->imagen)
                            <img src="{{ asset('storage/' . $item->producto->imagen) }}"
                                alt="{{ $item->producto->nombre }}"
                                class="w-full h-32 object-cover">
                        @else
                            <div class="w-full h-32 bg-[#3a3a3a] flex items-center justify-center">
                                <span class="text-4xl">🍽️</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-white leading-tight">{{ $item->producto->nombre }}</h3>
                                    @if ($item->producto->descripcion)
                                        <p class="text-gray-400 text-xs mt-1 line-clamp-2">{{ $item->producto->descripcion }}</p>
                                    @endif
                                    <span class="text-lg font-bold mt-2 block" style="color: {{ $negocio?->color_secundario ?? '#d97706' }}">
                                        Bs. {{ number_format($item->producto->precio, 2) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Quantity Controls --}}
                            <div class="mt-3 flex items-center justify-center gap-3 bg-[#1a1a1a] rounded-lg py-2">
                                <button type="button"
                                    onclick="dec({{ $item->id_menu_diario }})"
                                    class="w-10 h-10 rounded-full bg-gray-700 hover:bg-gray-600 active:bg-gray-500 font-bold text-xl text-white flex items-center justify-center transition-colors">−</button>
                                <input type="number"
                                    name="items[{{ $item->id_menu_diario }}]"
                                    id="qty_{{ $item->id_menu_diario }}"
                                    value="0"
                                    min="0"
                                    max="{{ $item->disponible }}"
                                    class="w-14 text-center bg-transparent border-none text-white text-xl font-bold focus:outline-none"
                                    readonly>
                                <button type="button"
                                    onclick="inc({{ $item->id_menu_diario }}, {{ $item->disponible }})"
                                    class="w-10 h-10 rounded-full font-bold text-xl text-white flex items-center justify-center transition-all duration-150 shadow-md active:scale-95"
                                    style="background-color: {{ $negocio?->color_primario ?? '#059669' }}"
                                    id="incbtn_{{ $item->id_menu_diario }}">+</button>
                            </div>

                            @php $subopciones = $item->producto->subopciones; @endphp
                            @if($subopciones->isNotEmpty())
                            <div class="mt-3" id="subop_{{ $item->id_menu_diario }}" style="display:none">
                                <p class="text-xs font-medium text-gray-400 mb-2">Seleccione guarnición:</p>
                                <div id="subop_{{ $item->id_menu_diario }}_units" class="max-h-32 overflow-y-auto space-y-2 pr-1"></div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🍽️</div>
                <h2 class="text-xl font-semibold text-gray-400">Menú no disponible</h2>
                <p class="text-gray-500 mt-2">El menú de hoy aún no ha sido publicado.</p>
            </div>
            @endforelse

            @if($menu->isNotEmpty())
            <div class="bg-[#2a2a2a] rounded-xl p-6 mb-6">
                <h3 class="font-bold text-lg text-white mb-4">Tus Datos</h3>
                <div class="space-y-4">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-300 mb-1">Nombre *</label>
                        <input type="text" name="nombre" id="nombre" required
                            class="w-full text-white py-3 px-4 bg-[#1a1a1a] border border-gray-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent placeholder-gray-500"
                            placeholder="Tu nombre">
                    </div>
                    <div>
                        <label for="telefono" class="block text-sm font-medium text-gray-300 mb-1">Teléfono (opcional)</label>
                        <input type="text" name="telefono" id="telefono"
                            class="w-full py-2 px-4 bg-[#1a1a1a] border border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-white placeholder-gray-500"
                            placeholder="Número de contacto">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Tipo de servicio</label>
                        <div class="flex gap-3" id="serviceTypeGroup">
                            <label class="service-label flex-1 flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-700 cursor-pointer hover:border-gray-500 transition-all" data-value="reserva">
                                <input type="radio" name="tipo_servicio" value="reserva" checked class="sr-only" onchange="toggleMesaSelector(); updateServiceStyles()">
                                <span class="text-lg">📅</span>
                                <span class="font-bold text-sm">Reserva</span>
                            </label>
                            <label class="service-label flex-1 flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-700 cursor-pointer hover:border-gray-500 transition-all" data-value="para_llevar">
                                <input type="radio" name="tipo_servicio" value="para_llevar" class="sr-only" onchange="toggleMesaSelector(); updateServiceStyles()">
                                <span class="text-lg">🛍️</span>
                                <span class="font-bold text-sm">Para llevar</span>
                            </label>
                            <label class="service-label flex-1 flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-700 cursor-pointer hover:border-gray-500 transition-all" data-value="para_mesa">
                                <input type="radio" name="tipo_servicio" value="para_mesa" class="sr-only" onchange="toggleMesaSelector(); updateServiceStyles()">
                                <span class="text-lg">🍽️</span>
                                <span class="font-bold text-sm">Para mesa</span>
                            </label>
                        </div>
                    </div>

                    {{-- Mesa selector --}}
                    <div id="mesaSelector" class="hidden mt-4">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Seleccioná una mesa</label>
                        <select name="id_mesa"
                            class="w-full py-3 px-4 bg-[#1a1a1a] border border-gray-700 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent text-white">
                            <option value="">Elegir mesa...</option>
                            @foreach($mesasDisponibles as $mesa)
                            <option value="{{ $mesa->id_mesa }}">Mesa {{ $mesa->numero }} ({{ $mesa->capacidad }} pers.)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-[#2a2a2a] rounded-xl p-6 sticky bottom-4 border border-gray-700">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-semibold text-gray-300">Total</span>
                    <span class="text-3xl font-bold" style="color: {{ $negocio?->color_secundario ?? '#d97706' }}" id="totalDisplay">Bs. 0.00</span>
                </div>
                <button type="submit" id="submitBtn"
                    class="w-full py-4 text-xl font-bold rounded-xl text-white transition-all duration-150 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed active:scale-[0.98]"
                    style="background-color: {{ $negocio?->color_primario ?? '#059669' }}"
                    disabled>
                    ✅ Enviar Pedido
                </button>
            </div>
            @endif
        </form>
        @endif

        {{-- Footer --}}
        <footer class="text-center text-gray-500 text-sm mt-12 border-t border-gray-800 pt-6">
            @if ($negocio?->direccion)
                <p>{{ $negocio->direccion }}</p>
            @endif
            @if ($negocio?->telefono)
                <p class="mt-1">{{ $negocio->telefono }}</p>
            @endif
            @if ($negocio?->horario)
                <p class="mt-1">{{ $negocio->horario }}</p>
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

    <script>
        const precios = {
            @foreach($menu as $items)
                @foreach($items as $item)
                    {{ $item->id_menu_diario }}: { nombre: '{{ $item->producto->nombre }}', precio: {{ $item->producto->precio }}, subprecio: 0 },
                @endforeach
            @endforeach
        };

        const subopciones = {
            @foreach($menu as $items)
                @foreach($items as $item)
                    @if($item->producto->subopciones->isNotEmpty())
                    {{ $item->id_menu_diario }}: [
                        @foreach($item->producto->subopciones as $sub)
                        { id: {{ $sub->id_subproducto }}, nombre: '{{ $sub->subproducto->nombre }}', precio: {{ $sub->subproducto->precio ?? 0 }} },
                        @endforeach
                    ],
                    @endif
                @endforeach
            @endforeach
        };

        function actualizar() {
            let total = 0;
            let count = 0;

            for (const id in precios) {
                const input = document.getElementById('qty_' + id);
                if (!input) continue;
                const val = parseInt(input.value) || 0;
                if (val > 0) {
                    total += val * precios[id].precio;
                    total += precios[id].subprecio;
                    count += val;
                }
            }

            document.getElementById('totalDisplay').textContent = 'Bs. ' + total.toFixed(2);
            document.getElementById('submitBtn').disabled = count === 0;
        }

        function renderUnits(id) {
            try {
                const container = document.getElementById('subop_' + id + '_units');
                const qty = parseInt(document.getElementById('qty_' + id).value) || 0;
                if (!container) return;

                if (qty === 0 || !subopciones[id]) {
                    container.innerHTML = '';
                    return;
                }

                let html = '';
                for (let i = 0; i < qty; i++) {
                    html += '<div class="p-2 bg-[#1a1a1a] rounded-lg border border-gray-700">';
                    html += '<p class="text-xs font-bold text-gray-400 mb-1">U' + (i + 1) + '</p>';
                    html += '<div class="space-y-0.5">';
                    const opts = subopciones[id] || [];
                    for (let j = 0; j < opts.length; j++) {
                        html += '<label class="flex items-center gap-1.5 text-xs cursor-pointer hover:text-primary-400">';
                        html += '<input type="radio" name="subopcion[' + id + '][' + i + ']" value="' + opts[j].id + '" data-precio="' + opts[j].precio + '" onchange="updateSubopcionTotal(' + id + ')" class="w-3 h-3 text-primary-600 focus:ring-primary-500 bg-gray-800 border-gray-600"' + (j === 0 ? ' checked' : '') + '>';
                        html += '<span class="text-gray-300 truncate">' + (opts[j].nombre || '') + '</span>';
                        html += '<span class="text-primary-400 font-medium ml-auto whitespace-nowrap">+Bs.' + Number(opts[j].precio).toFixed(0) + '</span>';
                        html += '</label>';
                    }
                    html += '</div></div>';
                }
                container.innerHTML = html;
                updateSubopcionTotal(id);
            } catch(e) {}
        }

        function updateSubopcionTotal(id) {
            const qty = parseInt(document.getElementById('qty_' + id).value) || 0;
            let totalSubprecio = 0;
            for (let i = 0; i < qty; i++) {
                const checked = document.querySelector('input[name="subopcion[' + id + '][' + i + ']"]:checked');
                if (checked) {
                    totalSubprecio += parseFloat(checked.dataset.precio) || 0;
                }
            }
            precios[id].subprecio = totalSubprecio;
            actualizar();
        }

        function subopEl(id) {
            return document.getElementById('subop_' + id);
        }

        function inc(id, max) {
            try {
                const input = document.getElementById('qty_' + id);
                const val = parseInt(input.value) || 0;
                if (val < max) {
                    input.value = val + 1;
                    const sub = subopEl(id);
                    if (sub && subopciones[id]) {
                        sub.style.display = '';
                        renderUnits(id);
                    }
                }
            } catch(e) {}
            actualizar();
        }

        function dec(id) {
            try {
                const input = document.getElementById('qty_' + id);
                const val = parseInt(input.value) || 0;
                if (val > 0) {
                    const next = val - 1;
                    input.value = next;
                    if (next === 0) {
                        precios[id].subprecio = 0;
                        const sub = subopEl(id);
                        if (sub) sub.style.display = 'none';
                    }
                    if (subopciones[id]) {
                        renderUnits(id);
                    }
                }
            } catch(e) {}
            actualizar();
        }

        function toggleMesaSelector() {
            const sel = document.getElementById('mesaSelector');
            if (!sel) return;
            const checked = document.querySelector('input[name="tipo_servicio"]:checked');
            sel.classList.toggle('hidden', !checked || checked.value !== 'para_mesa');
        }

        function updateServiceStyles() {
            const primaryColor = '{{ $negocio?->color_primario ?? "#059669" }}';
            const labels = document.querySelectorAll('.service-label');
            labels.forEach(label => {
                const radio = label.querySelector('input[type="radio"]');
                if (radio.checked) {
                    label.style.borderColor = primaryColor;
                    label.style.backgroundColor = primaryColor + '20';
                    label.style.color = primaryColor;
                    label.classList.add('shadow-lg');
                } else {
                    label.style.borderColor = '';
                    label.style.backgroundColor = '';
                    label.style.color = '';
                    label.classList.remove('shadow-lg');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', updateServiceStyles);

        function prepararFormulario() {
            document.querySelectorAll('input[name^="items"]').forEach(function(el) {
                if (parseInt(el.value) === 0) {
                    el.disabled = true;
                }
            });
            for (const id in subopciones) {
                const qty = parseInt(document.getElementById('qty_' + id)?.value) || 0;
                if (qty > 0) {
                    for (let i = 0; i < qty; i++) {
                        const checked = document.querySelector('input[name="subopcion[' + id + '][' + i + ']"]:checked');
                        if (!checked) {
                            alert('Seleccione guarnición para la Unidad ' + (i + 1) + ' de "' + precios[id].nombre + '"');
                            return false;
                        }
                    }
                }
            }
            return true;
        }
    </script>
</body>

</html>
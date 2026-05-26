{{-- 
    Vista: Inscritos (directorio público de proyectos)
    Identidad visual alineada con welcome.blade.php
    
    PALETA DE ESTADOS (semántica controlada):
    ────────────────────────────────────────────────
    Inscrito / En Revisión              → cream/50  (proceso, pulsante)
    Debe subsanar                       → gold      (acción requerida)
    En revisión de subsanación          → gold/70   (proceso pulsante)
    Pasa a etapa 2                      → sage-lt   (avance positivo)
    Etapa 2 - En Revisión               → sage      (avance en proceso)
    Pasa a etapa 3 - Revisión Jurados   → velvet    (fase de prestigio)
    Seleccionado                        → gold-lt + ✦ (destacado dramático)
    No seleccionado                     → cream/30  (cerrado sin ruido)
    Eliminado                           → red       (negativo discreto)
--}}

<div class="min-h-screen bg-ink text-white antialiased overflow-x-hidden">

    {{-- ══════════════════════════════════════════════════
         NAV
         ══════════════════════════════════════════════════ --}}
    <nav class="fixed top-0 inset-x-0 z-[2000] border-b border-white/5 bg-ink/95 backdrop-blur-md">
        <div class="max-w-[1440px] mx-auto px-6 md:px-10 py-5 flex items-center justify-between">
            <a href="{{ url('/') }}" class="group flex items-center gap-4">
                <img src="{{ asset('resources/imagenes/logo.png') }}" alt="Actores S.C.G."
                    class="h-10 md:h-12 w-auto transition-all duration-500 group-hover:brightness-125">
                <div class="hidden sm:block h-8 w-px bg-gradient-to-b from-transparent via-gold/30 to-transparent"></div>
                <span class="hidden sm:block font-display italic text-gold-lt text-sm tracking-wide">
                    Incentivos Teatrales 2026
                </span>
            </a>

            <div class="flex items-center gap-6 md:gap-10">
                <a href="{{ url('/') }}"
                    class="font-sans text-[11px] uppercase tracking-[0.3em] font-medium text-white/60 hover:text-gold transition-all">
                    Inicio
                </a>
                <a href="{{ route('validar-socio') }}"
                    class="hidden sm:inline-block px-6 py-3 border border-gold/30 text-gold font-display italic text-sm hover:bg-gold hover:text-black transition-all duration-500 rounded-[2px]">
                    Portal de postulantes
                </a>
            </div>
        </div>
    </nav>

    {{-- ══════════════════════════════════════════════════
         CABECERA + BUSCADOR
         ══════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-ink to-night pt-36 md:pt-44 pb-16">
        <div class="absolute -right-[300px] top-1/2 -translate-y-1/2 opacity-[0.04] pointer-events-none z-0">
            <img src="{{ asset('resources/imagenes/h.svg') }}" alt="" class="w-[1000px] max-w-none">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 relative z-10">

            {{-- Encabezado --}}
            <div class="text-center mb-16">
                <span class="inline-block font-mono text-[10px] tracking-[0.4em] uppercase text-gold/70 mb-6">
                    Directorio de proyectos
                </span>
                <h1 class="font-display font-black text-[clamp(2.8rem,5.5vw,4.5rem)] leading-[1.02] text-white mb-6">
                    Proyectos <em class="italic text-gold-lt">inscritos</em>
                </h1>
                <p class="text-lg italic font-light text-cream/55 leading-[1.8] mx-auto max-w-[640px]">
                    Consulta el listado oficial de propuestas escénicas postuladas a la convocatoria
                    <span class="text-cream/80">{{ $nombreConvocatoria }}</span>.
                </p>
            </div>

            {{-- Buscador --}}
            <div class="relative w-full max-w-4xl mx-auto group">
                <div class="absolute -top-2.5 left-7 z-10 bg-night px-3">
                    <span class="font-mono text-[10px] tracking-[0.3em] uppercase text-gold/70">
                        Filtrar directorio
                    </span>
                </div>

                <div class="relative">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Escribe el nombre del proyecto o número de radicado…"
                        class="w-full bg-white/[0.025] border border-white/[0.08] px-8 md:px-10 py-7 md:py-9 pr-20 text-lg md:text-2xl font-serif italic tracking-wide outline-none transition-all duration-500 placeholder:text-cream/20 placeholder:italic text-cream rounded focus:bg-white/[0.04] focus:border-gold/40 group-hover:border-white/15">

                    <div class="absolute right-7 top-1/2 -translate-y-1/2 flex items-center gap-4">
                        <div wire:loading wire:target="search" class="text-gold">
                            <svg class="animate-spin w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-dasharray="60" stroke-dashoffset="20"></circle>
                            </svg>
                        </div>
                        <div class="h-8 w-px bg-white/10"></div>
                        <svg class="w-6 h-6 text-cream/30 group-focus-within:text-gold transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>

                <div class="mt-4 flex justify-between items-center px-2">
                    <p class="font-mono text-[10px] tracking-[0.2em] uppercase text-white/30">
                        Resultados en tiempo real <span class="text-gold">_</span>
                    </p>
                    <p class="font-mono text-[10px] tracking-[0.2em] uppercase text-white/15 hidden md:block">
                        ESC para limpiar
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         LISTADO DE PROYECTOS
         ══════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-night to-[#1a0f25]">
        <div class="absolute -left-[300px] top-1/3 opacity-[0.04] pointer-events-none z-0">
            <img src="{{ asset('resources/imagenes/g.svg') }}" alt="" class="w-[1100px] max-w-none rotate-[5deg]">
        </div>

        <div class="max-w-[1200px] mx-auto px-8 py-16 relative z-10">

            @forelse($proyectos as $proyecto)
                @php
                    /*
                     | Helper inline para mapear estado → estilos.
                     | Devuelve: [bg, border, text, dot, esDestacado, leyenda?]
                     */
                    $nombreEstado = strtoupper(trim($proyecto->estado_final ?? ''));

                    $estadoConfig = match(true) {
                        !$proyecto->publicado => [
                            'bg' => 'bg-white/[0.04]',
                            'border' => 'border-white/10',
                            'text' => 'text-cream/55',
                            'dot' => 'bg-cream/40',
                            'pulse' => true,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'SELECCIONADO') && !str_contains($nombreEstado, 'NO ') => [
                            'bg' => 'bg-gold/10',
                            'border' => 'border-gold/40',
                            'text' => 'text-gold',
                            'dot' => 'bg-gold',
                            'pulse' => false,
                            'destacado' => true,
                            'leyenda' => '✦ proyecto destacado',
                        ],
                        str_contains($nombreEstado, 'ELIMINADO') => [
                            'bg' => 'bg-red/10',
                            'border' => 'border-red/30',
                            'text' => 'text-red',
                            'dot' => 'bg-red',
                            'pulse' => false,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'NO SELECCIONADO') => [
                            'bg' => 'bg-white/[0.02]',
                            'border' => 'border-white/[0.08]',
                            'text' => 'text-cream/35',
                            'dot' => 'bg-cream/30',
                            'pulse' => false,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'DEBE SUBSANAR') => [
                            'bg' => 'bg-gold/[0.08]',
                            'border' => 'border-gold/35',
                            'text' => 'text-gold',
                            'dot' => 'bg-gold',
                            'pulse' => false,
                            'destacado' => false,
                            'leyenda' => 'requiere acción',
                        ],
                        str_contains($nombreEstado, 'REVISIÓN DE SUBSANACIÓN') || str_contains($nombreEstado, 'REVISION DE SUBSANACION') => [
                            'bg' => 'bg-gold/[0.05]',
                            'border' => 'border-gold/25',
                            'text' => 'text-gold/85',
                            'dot' => 'bg-gold/80',
                            'pulse' => true,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'PASA A ETAPA 2') => [
                            'bg' => 'bg-sage-lt/10',
                            'border' => 'border-sage-lt/35',
                            'text' => 'text-sage-lt',
                            'dot' => 'bg-sage-lt',
                            'pulse' => false,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'ETAPA 2') => [
                            'bg' => 'bg-sage/10',
                            'border' => 'border-sage/30',
                            'text' => 'text-sage-lt',
                            'dot' => 'bg-sage',
                            'pulse' => true,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                        str_contains($nombreEstado, 'PASA A ETAPA 3') || str_contains($nombreEstado, 'REVISIÓN JURADOS') || str_contains($nombreEstado, 'REVISION JURADOS') => [
                            'bg' => 'bg-velvet/15',
                            'border' => 'border-velvet/40',
                            'text' => 'text-[#a07acb]',
                            'dot' => 'bg-[#a07acb]',
                            'pulse' => false,
                            'destacado' => false,
                            'leyenda' => 'jurados externos',
                        ],
                        // Default: Inscrito / En Revisión
                        default => [
                            'bg' => 'bg-white/[0.04]',
                            'border' => 'border-white/10',
                            'text' => 'text-cream/55',
                            'dot' => 'bg-cream/40',
                            'pulse' => true,
                            'destacado' => false,
                            'leyenda' => null,
                        ],
                    };
                @endphp

                <a href="{{ route('validar-socio', ['radicado' => $proyecto->codigo_radicado]) }}"
                    class="group grid grid-cols-1 md:grid-cols-12 gap-6 py-9 md:py-10 px-4 md:px-6 border-b border-white/[0.06] hover:bg-white/[0.02] transition-all duration-300 items-start no-underline {{ $estadoConfig['destacado'] ? 'bg-gold/[0.02]' : '' }} {{ $loop->first ? 'border-t border-white/[0.06]' : '' }}">

                    {{-- 1. RADICADO + FECHA --}}
                    <div class="md:col-span-3 flex md:flex-col items-start md:items-start justify-between gap-2">
                        <div>
                            <span class="font-mono text-[10px] tracking-[0.25em] uppercase text-gold/60 mb-2 block">
                                Radicado
                            </span>
                            <span class="font-mono text-lg md:text-xl text-cream/90 tracking-wider group-hover:text-gold transition-colors">
                                {{ $proyecto->codigo_radicado }}
                            </span>
                        </div>
                        <span class="font-mono text-[11px] text-white/30 tracking-[0.15em] uppercase md:mt-4">
                            {{ $proyecto->created_at->format('d.m.Y') }}
                        </span>
                    </div>

                    {{-- 2. TÍTULO --}}
                    <div class="md:col-span-6 md:border-l md:border-white/[0.06] md:pl-8">
                        <span class="font-mono text-[10px] tracking-[0.25em] uppercase text-white/25 mb-3 block">
                            Nombre del proyecto
                        </span>
                        <h2 class="font-display italic text-3xl md:text-4xl leading-[1.1] text-cream group-hover:text-gold-lt group-hover:translate-x-1 transition-all duration-300">
                            {{ $proyecto->titulo }}
                        </h2>
                    </div>

                    {{-- 3. ESTADO + VER --}}
                    <div class="md:col-span-3 md:border-l md:border-white/[0.06] md:pl-8 flex flex-col md:items-end">
                        <span class="font-mono text-[10px] tracking-[0.25em] uppercase text-gold/60 mb-3 block">
                            Estado
                        </span>

                        @if(!$proyecto->publicado)
                            <span class="inline-flex items-center gap-2.5 font-mono text-[11px] tracking-[0.18em] uppercase px-4 py-2 rounded-[2px] {{ $estadoConfig['bg'] }} border {{ $estadoConfig['border'] }} {{ $estadoConfig['text'] }} font-medium">
                                <span class="w-2 h-2 rounded-full {{ $estadoConfig['dot'] }} {{ $estadoConfig['pulse'] ? 'animate-pulse' : '' }}"></span>
                                En revisión
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2.5 font-mono text-[11px] tracking-[0.18em] uppercase px-4 py-2 rounded-[2px] {{ $estadoConfig['bg'] }} border {{ $estadoConfig['border'] }} {{ $estadoConfig['text'] }} font-medium max-w-full text-center">
                                <span class="w-2 h-2 rounded-full flex-none {{ $estadoConfig['dot'] }} {{ $estadoConfig['pulse'] ? 'animate-pulse' : '' }}"></span>
                                <span class="truncate">{{ $proyecto->estado_final }}</span>
                            </span>

                            @if($estadoConfig['leyenda'])
                                <span class="font-display italic text-xs {{ $estadoConfig['destacado'] ? 'text-gold-lt/80' : 'text-cream/40' }} mt-2.5">
                                    {{ $estadoConfig['leyenda'] }}
                                </span>
                            @endif
                        @endif

                        {{-- Botón VER reforzado --}}
                        <div class="hidden md:flex items-center gap-2 mt-5 px-4 py-2 border border-white/[0.08] rounded-[2px] text-cream/50 group-hover:border-gold group-hover:text-gold group-hover:bg-gold/[0.04] transition-all duration-300">
                            <span class="font-mono text-[10px] tracking-[0.25em] uppercase font-medium">Ver detalle</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="py-24 text-center border border-dashed border-white/10 bg-white/[0.015] rounded">
                    <div class="font-display italic text-gold-lt/40 text-5xl mb-4">✦</div>
                    <p class="font-display italic text-2xl text-cream/40 mb-2">Sin resultados</p>
                    <p class="font-sans text-sm font-light text-cream/30">
                        No se encontraron proyectos que coincidan con tu búsqueda.
                    </p>
                </div>
            @endforelse

            {{-- ══════════════════════════════════════════════════
                 PAGINACIÓN + RESUMEN
                 ══════════════════════════════════════════════════ --}}
            @if($proyectos->hasPages() || $proyectos->total() > 0)
                <div class="mt-16 space-y-8">

                    @if($proyectos->hasPages())
                        <div class="pt-4">
                            {{ $proyectos->links('livewire.custom-pagination') }}
                        </div>
                    @endif

                    <div class="border border-white/[0.06] bg-white/[0.015] rounded p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="font-mono text-[11px] tracking-[0.25em] uppercase text-white/40">
                            Mostrando
                            <span class="text-cream mx-1">{{ $proyectos->firstItem() ?? 0 }}–{{ $proyectos->lastItem() ?? 0 }}</span>
                            de
                            <span class="text-gold mx-1">{{ $total }}</span>
                            proyectos
                        </div>
                        <div class="hidden lg:block font-display italic text-sm text-cream/30 tracking-wide">
                            Incentivos Teatrales · Actores S.C.G. 2026
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         LEYENDA DE ESTADOS (opcional, ayuda al usuario)
         ══════════════════════════════════════════════════ --}}
    <section class="relative bg-[#1a0f25] border-t border-white/[0.04]">
        <div class="max-w-[1080px] mx-auto px-8 py-14">
            <div class="text-center mb-8">
                <span class="inline-block font-mono text-[10px] tracking-[0.3em] uppercase text-gold/60 mb-3">
                    Guía de lectura
                </span>
                <h3 class="font-display italic text-2xl text-cream/80">
                    Estados de un proyecto
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @php
                    $leyendaEstados = [
                        ['nombre' => 'Inscrito / En Revisión', 'dot' => 'bg-cream/40', 'pulse' => true],
                        ['nombre' => 'Debe subsanar', 'dot' => 'bg-gold', 'pulse' => false],
                        ['nombre' => 'En revisión de subsanación', 'dot' => 'bg-gold/80', 'pulse' => true],
                        ['nombre' => 'Pasa a Etapa 2', 'dot' => 'bg-sage-lt', 'pulse' => false],
                        ['nombre' => 'Etapa 2 — En Revisión', 'dot' => 'bg-sage', 'pulse' => true],
                        ['nombre' => 'Pasa a Etapa 3 — Jurados', 'dot' => 'bg-[#a07acb]', 'pulse' => false],
                        ['nombre' => 'Seleccionado ✦', 'dot' => 'bg-gold', 'pulse' => false],
                        ['nombre' => 'No seleccionado', 'dot' => 'bg-cream/30', 'pulse' => false],
                        ['nombre' => 'Eliminado', 'dot' => 'bg-red', 'pulse' => false],
                    ];
                @endphp

                @foreach($leyendaEstados as $est)
                    <div class="flex items-center gap-3 px-4 py-3 border border-white/[0.05] bg-white/[0.015] rounded-[2px]">
                        <span class="w-2 h-2 rounded-full flex-none {{ $est['dot'] }} {{ $est['pulse'] ? 'animate-pulse' : '' }}"></span>
                        <span class="font-mono text-[10px] tracking-[0.15em] uppercase text-cream/55">
                            {{ $est['nombre'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         FOOTER MINI
         ══════════════════════════════════════════════════ --}}
    <footer class="bg-ink border-t border-white/5">
        <div class="max-w-[1080px] mx-auto px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="font-mono text-[10px] tracking-[0.2em] uppercase text-white/25">
                © 2026 Actores S.C.G. · Todos los derechos reservados
            </div>
            <div class="flex gap-6">
                <a href="mailto:incentivos@actores.org.co" class="font-mono text-[10px] tracking-[0.2em] uppercase text-white/30 hover:text-gold transition-colors">
                    Contacto
                </a>
                <a href="https://wa.me/573156896774" target="_blank" class="font-mono text-[10px] tracking-[0.2em] uppercase text-white/30 hover:text-gold transition-colors">
                    WhatsApp
                </a>
            </div>
        </div>
    </footer>

    {{-- ══════════════════════════════════════════════════
         ALERTA SUCCESS
         ══════════════════════════════════════════════════ --}}
    @if (session('success'))
        <div id="swal-payload" data-message="{{ session('success') }}"></div>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const payload = document.getElementById('swal-payload');
                if (payload && payload.dataset.message) {
                    Swal.fire({
                        title: 'Registro Exitoso',
                        text: payload.dataset.message,
                        icon: 'success',
                        iconColor: '#FDBE12',
                        background: '#1e0d2b',
                        color: '#f2e8d0',
                        showCancelButton: true,
                        confirmButtonText: 'Ver mi postulación',
                        cancelButtonText: 'Cerrar',
                        confirmButtonColor: '#FDBE12',
                        cancelButtonColor: '#3b1a54',
                        customClass: {
                            popup: 'rounded border border-gold/20',
                            title: 'font-display italic text-3xl',
                            htmlContainer: 'font-serif italic font-light',
                            confirmButton: 'rounded-[2px] px-8 py-3 font-display font-bold tracking-wider order-2',
                            cancelButton: 'rounded-[2px] px-8 py-3 font-mono text-xs tracking-[0.2em] uppercase order-1',
                        },
                        buttonsStyling: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('inscritos.publico') }}";
                        }
                    });
                    history.replaceState(null, null, window.location.href);
                }
            });
        </script>
    @endif

</div>
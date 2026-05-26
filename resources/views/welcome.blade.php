<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incentivos Teatrales 2026 · Actores S.C.G.</title>

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300;1,600&family=DM+Mono:wght@300;400;500&family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>



    <!-- CSS mínimo: solo lo que Tailwind no expresa con elegancia -->
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background: #12081a;
            color: #fff;
            font-family: 'Cormorant Garamond', serif;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #050207;
        }

        ::-webkit-scrollbar-thumb {
            background: #b88a0d;
            border-radius: 2px;
        }

        ::placeholder {
            color: rgba(242, 232, 208, 0.18);
            font-style: italic;
        }

        /* ── Keyframes ── */
        @keyframes up {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes statusPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.4);
                opacity: .6;
            }
        }

        @keyframes waPulse {
            0% {
                transform: scale(1);
                opacity: .8;
            }

            100% {
                transform: scale(1.7);
                opacity: 0;
            }
        }

        @keyframes expandLine {
            0% {
                width: 0;
                opacity: 0;
            }

            50% {
                width: 40%;
                opacity: 1;
            }

            100% {
                width: 100%;
                opacity: 0;
            }
        }

        @keyframes subtleZoom {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.08);
            }
        }

        .anim-up {
            animation: up 1s ease both;
        }

        .anim-fade-up {
            animation: fadeUp 1s cubic-bezier(.22, 1, .36, 1) both;
            opacity: 0;
        }

        .anim-expand-line {
            animation: expandLine 1.5s ease-in-out forwards;
        }

        .bg-zoom {
            animation: subtleZoom 15s ease-in-out infinite alternate;
        }

        /* Marquee */
        .marquee {
            display: flex;
            width: max-content;
            animation: marquee 35s linear infinite;
        }

        .marquee:hover {
            animation-play-state: paused;
        }

        /* Reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.vis {
            opacity: 1;
            transform: none;
        }

        /* Parámetros: barras superiores con colores rotativos */
        .param-card {
            position: relative;
            overflow: hidden;
        }

        .param-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--bar, #FDBE12);
        }

        /* WhatsApp pulse anillo */
        .wa-pulse::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .5);
            z-index: -1;
            animation: waPulse 2s infinite;
        }

        /* Status dot pulse (isla) */
        .status-dot {
            animation: statusPulse 2s infinite;
        }

        /* Marquee fade mask */
        .marquee-mask {
            -webkit-mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);
            mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);
        }

        /* Vector radial mask (los SVG decorativos) */
        .vec-mask {
            -webkit-mask-image: radial-gradient(circle at center, black 30%, transparent 80%);
            mask-image: radial-gradient(circle at center, black 30%, transparent 80%);
        }

        /* Línea vertical timeline calendario */
        .cal-line {
            position: relative;
        }

        .cal-line::before {
            content: '';
            position: absolute;
            left: 28px;
            top: 16px;
            bottom: 16px;
            width: 1px;
            background: linear-gradient(to bottom, #FDBE12, rgba(253, 190, 18, .1));
        }

        /* Línea horizontal pasos preparate */
        .prep-line {
            position: relative;
        }

        .prep-line::before {
            content: '';
            position: absolute;
            top: 36px;
            left: 8%;
            right: 8%;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(253, 190, 18, .2), rgba(253, 190, 18, .2), transparent);
        }

        @media (max-width: 900px) {
            .prep-line::before {
                display: none;
            }
        }

        /* Accesibilidad: reducir motion */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body x-data="app()" :class="{ 'overflow-hidden': menuOpen || modalOpen }">

    <!-- ══════════════════════════════════════════════════
       PRELOADER
       ══════════════════════════════════════════════════ -->
    <div x-show="loading" x-transition.opacity.duration.1000ms
        class="fixed inset-0 z-[100] bg-ink flex items-center justify-center">
        <div class="w-0 h-px bg-gold-lt anim-expand-line"></div>
    </div>

    <nav :class="scrolled ? 'bg-ink/95 shadow-2xl border-white/5 backdrop-blur-md' : 'bg-transparent border-transparent'"
        class="fixed top-0 inset-x-0 z-[2000] border-b transition-all duration-500 ease-out">

        <div :class="scrolled ? 'py-3' : 'py-6 md:py-8'"
            class="max-w-[1440px] mx-auto px-6 md:px-10 flex items-center justify-between transition-all duration-500 ease-out">

            {{-- LOGO --}}
            <a href="#inicio" class="relative z-[2100] group flex items-center gap-4">
                <img src="{{ asset('resources/imagenes/logo.png') }}" alt="Actores S.C.G."
                    class="h-10 md:h-12 w-auto transition-all duration-500 group-hover:brightness-125 group-hover:scale-103">
                <div class="hidden md:block h-8 w-px bg-gradient-to-b from-transparent via-gold/30 to-transparent">
                </div>
                <span
                    class="hidden md:inline-block font-display italic text-gold-lt/80 text-sm tracking-wide group-hover:text-gold-lt transition-colors">
                    Incentivos Teatrales· 2026
                </span>
            </a>

            {{-- LINKS DESKTOP --}}
            <ul class="hidden lg:flex items-center gap-9">
                <template x-for="link in navLinks" :key="link.href">
                    <li>
                        <a :href="link.href"
                            class="relative font-sans text-[11px] uppercase tracking-[0.3em] font-semibold text-white/65 hover:text-gold transition-all group">
                            <span x-text="link.label"></span>
                            <span
                                class="absolute -bottom-1.5 left-0 w-0 h-px bg-gold transition-all duration-500 group-hover:w-full"></span>
                        </a>
                    </li>
                </template>

                {{-- NUEVO: Item Proyectos Inscritos --}}
                <li>
                    <a href="{{ route('inscritos.publico') }}"
                        class="relative font-sans text-[11px] uppercase tracking-[0.3em] font-semibold text-gold-lt/80 hover:text-gold-lt transition-all group flex items-center gap-2">
                        <span class="w-1 h-1 rounded-full bg-gold-lt animate-pulse"></span>
                        Inscritos
                        <span
                            class="absolute -bottom-1.5 left-0 w-0 h-px bg-gold-lt transition-all duration-500 group-hover:w-full"></span>
                    </a>
                </li>

                {{-- BOTÓN POSTULARME REFORZADO --}}
                <li class="ml-2">
                    <a href="#postulate"
                        class="relative inline-flex items-center gap-2 px-7 py-3.5 bg-gold text-ink font-display italic font-bold text-base rounded-[2px] shadow-[0_8px_25px_-5px_rgba(253,190,18,0.4)] hover:bg-gold-lt hover:shadow-[0_12px_35px_-5px_rgba(212,223,47,0.5)] hover:-translate-y-0.5 transition-all duration-300 group overflow-hidden">
                        {{-- Brillo decorativo en hover --}}
                        <span
                            class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/30 to-transparent transition-transform duration-700"></span>
                        <span class="relative">Postularme</span>
                        <svg class="relative w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </li>
            </ul>

            {{-- BOTÓN MOBILE --}}
            <button @click="menuOpen = !menuOpen" :aria-expanded="menuOpen" aria-controls="mobile-menu"
                aria-label="Abrir menú" class="lg:hidden flex flex-col gap-2 items-end relative z-[2100] p-2">
                <span class="w-8 h-px bg-white transition-all duration-300 transform origin-center"
                    :class="menuOpen && 'rotate-45 translate-y-[4.5px]'"></span>
                <span class="w-5 h-px bg-gold transition-all duration-300"
                    :class="menuOpen ? 'opacity-0' : 'opacity-100'"></span>
                <span class="w-8 h-px bg-white transition-all duration-300 transform origin-center"
                    :class="menuOpen && '-rotate-45 -translate-y-[4.5px]'"></span>
            </button>
        </div>

        {{-- MENÚ MOBILE --}}
        <div id="mobile-menu" x-show="menuOpen" x-transition.opacity.duration.500ms x-trap="menuOpen"
            class="fixed inset-0 h-screen w-screen bg-[#0a060e] flex flex-col items-center justify-center z-[2050]"
            style="display: none;">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_center,_#1a0f25_0%,_transparent_100%)] opacity-50">
            </div>
            <nav class="flex flex-col items-center gap-6 relative z-10 w-full px-6 text-center">
                <span class="font-display italic text-gold text-xl mb-2 opacity-50">Explorar Convocatoria</span>

                <template x-for="link in navLinks" :key="link.href">
                    <a :href="link.href" @click="menuOpen = false" x-text="link.label"
                        class="font-sans font-black text-4xl md:text-5xl text-white uppercase tracking-tighter hover:text-gold transition-colors"></a>
                </template>

                {{-- NUEVO: Inscritos en mobile --}}
                <a href="{{ route('inscritos.publico') }}" @click="menuOpen = false"
                    class="font-sans font-black text-4xl md:text-5xl text-gold-lt uppercase tracking-tighter hover:text-gold transition-colors flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-gold-lt animate-pulse"></span>
                    Inscritos
                </a>

                <div class="h-px w-12 bg-gold/30 my-4"></div>

                {{-- BOTÓN POSTULARME MOBILE REFORZADO --}}
                <a href="#postulate" @click="menuOpen = false"
                    class="relative inline-flex items-center gap-3 px-12 py-5 bg-gold text-ink font-display italic font-bold text-lg rounded-[2px] shadow-[0_15px_40px_rgba(253,190,18,0.35)] hover:bg-gold-lt transition-all duration-300 group overflow-hidden">
                    <span
                        class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/40 to-transparent transition-transform duration-700"></span>
                    <span class="relative">Postularme ahora</span>
                    <span class="relative">→</span>
                </a>
            </nav>
        </div>
    </nav>

    <section id="inicio" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-ink py-20">

        <div class="absolute inset-0 z-0 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-ink via-ink/50 to-night z-10"></div>

            <img src="{{ asset('resources/imagenes/hero_teatrales.webp') }}" alt="Incentivos Teatrales"
                class="w-full h-full object-cover opacity-25 transition-all duration-[4500ms] ease-out transform"
                :class="heroLoaded ? 'scale-100 blur-0' : 'scale-110 blur-[2px]'" loading="eager">
        </div>

        <!-- CONTENEDOR CON SUPER PAUSA: 2.5 segundos de espera -->
        <div class="relative z-20 w-full max-w-[1200px] px-6 text-center pt-32 md:pt-40 transition-opacity duration-1000"
            :class="heroLoaded ? 'opacity-100' : 'opacity-0'" style="transition-delay: 2500ms;">

            <!-- 1. Píldora de introducción: Impacto tipo "Ticket" Unificado -->
            <div class="anim-fade-up" style="animation-delay: 3300ms;">
                <span
                    class="inline-block text-gold-lt text-xs uppercase tracking-[0.45em] mb-8 font-sans font-bold opacity-90 border border-gold-lt/20 px-4 py-1.5 bg-gold-lt/[0.02]">
                    Convocatoria Oficial
                </span>
            </div>
            <!-- 2. Logo Unificado: Toma el 85% del ancho del celular (Impacto Masivo) -->
            <div class="flex justify-center items-center w-full mb-12 md:mb-14 anim-fade-up"
                style="animation-delay: 3600ms;">
                <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}"
                    class="w-[85vw] sm:w-full sm:max-w-[420px] md:max-w-[480px] lg:max-w-[580px] 2xl:max-w-[720px] h-auto object-contain filter drop-shadow-[0_0_40px_rgba(212,223,47,0.20)]"
                    alt="Logotipo Incentivos Teatrales">
            </div>

            <!-- 3. Título con escala dramática e independiente para celular -->
            <h1 class="font-display font-light text-[2.2rem] sm:text-[clamp(1.8rem,4vw,3rem)] leading-[1.1] sm:leading-[1.15] tracking-wide text-white/90 mb-6 max-w-3xl mx-auto anim-fade-up"
                style="animation-delay: 3900ms;">
                <span class="text-white/70 block sm:inline text-[1.8rem] sm:text-inherit mb-1 sm:mb-0">Tu obra
                    merece</span>
                <!-- QUITAMOS 'sm:text-inherit' PARA QUE EL VERDE SEA PERMANENTE -->
                <em class="italic font-normal text-gold-lt block sm:inline text-[2.6rem] tracking-normal">el
                    escenario.</em>
            </h1>

            <!-- 4. Párrafo original intacto -->
            <p class="font-sans text-base md:text-lg text-white/50 max-w-xl mx-auto mb-16 font-light leading-relaxed anim-fade-up"
                style="animation-delay: 4100ms;">
                Postula tu proyecto escénico y conviértelo en una <span class="text-white border-b border-gold/20">obra
                    viva</span>.
            </p>

            <!-- 5. Cierre y Botón Original Premium -->
            <div class="h-px w-12 bg-white/10 mx-auto mb-8 anim-fade-up" style="animation-delay: 4300ms;"></div>

            <h3 class="font-sans text-[10px] sm:text-xs uppercase tracking-[0.25em] text-white/40 mb-5 anim-fade-up text-center font-medium"
                style="animation-delay: 4400ms;">
                Conoce las condiciones de participación
            </h3>

            <div class="flex justify-center anim-fade-up" style="animation-delay: 4500ms;">
                <a href="#condiciones"
                    class="inline-block bg-gold text-ink px-10 py-4 text-xs font-mono uppercase tracking-[0.15em] font-bold rounded-[2px] transition-all duration-300 hover:bg-gold-lt hover:-translate-y-0.5 hover:shadow-[0_8px_24px_rgba(201,150,58,0.25)]">
                    Descargar aquí ↓
                </a>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       ISLA PREMIUM (solo desktop)
       ══════════════════════════════════════════════════ -->
    <div x-data="islaPremium()" x-init="init()"
        class="hidden md:block fixed bottom-9 left-9 z-[9998] w-[300px] bg-[rgba(26,15,37,0.85)] backdrop-blur-xl rounded-3xl p-5 border border-white/10 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.7)] overflow-hidden transition-all duration-500">
        <div class="absolute -top-10 -right-10 w-32 h-32 blur-[35px] opacity-40 rounded-full transition-[background] duration-[1500ms]"
            :style="`background: ${current.c}`"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="status-dot w-2 h-2 rounded-full"
                    :style="`background: ${current.c}; box-shadow: 0 0 10px ${current.c}`"></div>
                <span class="text-[10px] uppercase tracking-[2px] text-white/50 font-bold font-sans">Actores S.C.G. •
                    Comunidad</span>
            </div>
            <p class="font-sans text-white text-sm leading-snug font-light transition-all duration-700"
                x-html="current.t" :class="fading ? 'opacity-0 translate-y-2' : 'opacity-100 translate-y-0'"></p>
        </div>
        <div class="absolute bottom-0 left-0 h-[3px] bg-gradient-to-r from-velvet to-rust"
            :style="`width: ${progress}%; transition: width ${progress === 0 ? '0' : '6'}s linear`"></div>
    </div>

    <!-- ══════════════════════════════════════════════════
       SOCIOS / MARQUEE
       ══════════════════════════════════════════════════ -->
    <section id="socios" class="relative overflow-hidden py-24 bg-[#150a1d]">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-[0.03] pointer-events-none">
            <img src="h.svg" alt="" class="w-[1000px]">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 relative z-10">
            <div class="reveal text-center mb-12">
                <h2 class="font-display font-black text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                    Tu proyecto puede ser <em class="italic text-gold-lt">uno de los elegidos</em>
                </h2>
                <p class="text-lg italic font-light text-cream/60 leading-[1.8] mx-auto max-w-[700px]">
                    Este incentivo constituye un <strong class="text-cream">apoyo económico exclusivo</strong> para la
                    ejecución del proyecto seleccionado y <strong class="text-cream">no genera vínculo
                        laboral</strong>, contractual o asociativo.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto mb-16 px-6 anim-fade-up"
                style="animation-delay: 400ms;">

                <div class="param-card bg-deep/40 backdrop-blur-md border border-gold/10 p-8 rounded-[2px] text-center flex flex-col justify-center items-center group hover:border-gold-lt/30 transition-all duration-500"
                    style="--bar: #FDBE12;">
                    <span
                        class="font-display font-black text-5xl md:text-6xl text-gold mb-3 block tracking-tight group-hover:scale-105 transition-transform duration-500">
                        2
                    </span>
                    <h4 class="font-sans text-xs uppercase tracking-[0.2em] text-white font-bold mb-1">
                        Seleccionados
                    </h4>
                    <p class="font-sans text-[10px] uppercase tracking-[0.15em] text-white/50">
                        Por jurados externos
                    </p>
                </div>

                <div class="param-card bg-deep/40 backdrop-blur-md border border-gold/10 p-8 rounded-[2px] text-center flex flex-col justify-center items-center group hover:border-gold-lt/30 transition-all duration-500"
                    style="--bar: #D4DF2F;">
                    <span
                        class="font-display font-black text-4xl md:text-5xl text-gold-lt mb-4 block tracking-tight group-hover:scale-105 transition-transform duration-500">
                        $30 Millones
                    </span>
                    <h4 class="font-sans text-xs uppercase tracking-[0.2em] text-white font-bold">
                        Para cada proyecto
                    </h4>
                </div>

                <div class="param-card bg-deep/40 backdrop-blur-md border border-gold/10 p-8 rounded-[2px] text-center flex flex-col justify-center items-center group hover:border-gold-lt/30 transition-all duration-500"
                    style="--bar: #EB128A;">
                    <span
                        class="font-display font-black text-4xl md:text-5xl text-white mb-4 block tracking-tight group-hover:scale-105 transition-transform duration-500">
                        $60 Millones
                    </span>
                    <h4 class="font-sans text-xs uppercase tracking-[0.2em] text-white font-bold mb-1">
                        Recurso Total
                    </h4>
                    <p class="font-sans text-[10px] uppercase tracking-[0.15em] text-gold-lt font-medium">
                        Para los incentivos
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       CONDICIONES
       ══════════════════════════════════════════════════ -->
    <section id="condiciones" class="relative overflow-hidden bg-gradient-to-b from-night to-[#1a0f25]">
        <div class="absolute -left-[250px] top-1/2 -translate-y-1/2 opacity-[0.05] pointer-events-none z-0">
            <img src="g.svg" alt="" class="w-[1100px] max-w-none rotate-[5deg] vec-mask">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-24 relative z-10">
            <div class="grid lg:grid-cols-[1.1fr_1fr] gap-20 items-center">
                <div class="reveal">
                    <h2 class="font-display font-black text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                        ¿A quién va<br><em class="italic text-gold-lt">dirigido?</em>
                    </h2>

                    <div class="space-y-4 text-base font-light leading-[1.85] text-cream/65">
                        <p>Si eres socio de Actores S.C.G. y tienes una propuesta teatral de pequeño formato
                            convencional y espacio convencional, con viabilidad artística y de producción, esta
                            convocatoria es para ti.</p>
                        <p>Acompañaremos a los proponentes en las distintas etapas del proceso: desde la inscripción y
                            el desarrollo de la convocatoria, hasta la función de estreno de los proyectos
                            seleccionados.</p>
                    </div>

                    <!-- Pills -->
                    <div class="flex flex-wrap gap-2 mt-6">
                        <template x-for="pill in conditionsPills" :key="pill.label">
                            <span
                                class="font-mono text-[0.58rem] tracking-[0.12em] uppercase px-3 py-1 rounded-[2px] border"
                                :class="{
                                    'text-gold border-gold/30 bg-gold/5': pill.tone === 'gold',
                                    'text-sage-lt border-sage/30 bg-sage/5': pill.tone === 'sage',
                                    'text-[#a07acb] border-[#a07acb]/30 bg-[#a07acb]/5': pill.tone === 'plum',
                                }"
                                x-text="pill.label"></span>
                        </template>
                    </div>
                </div>

                <div class="reveal pt-4">
                    <h3 class="font-display text-xl italic text-cream mb-6">Requisitos mínimos</h3>
                    <ul class="space-y-0">
                        <template x-for="req in requirements" :key="req">
                            <li
                                class="flex items-start gap-3 py-2.5 border-b border-white/5 text-base font-light text-cream/70 leading-[1.5]">
                                <span class="text-gold font-mono text-xs mt-1 flex-none">→</span>
                                <span x-text="req"></span>
                            </li>
                        </template>
                    </ul>
                    <div
                        class="mt-8 p-5 border border-gold/20 rounded-[2px] text-[0.95rem] italic font-light text-cream/50 leading-[1.7]">
                        "El incentivo es por proyecto, no por persona. Un mismo equipo solo puede postular una propuesta
                        por convocatoria."
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       PARÁMETROS
       ══════════════════════════════════════════════════ -->
    <section id="parametros" class="relative overflow-hidden bg-[#1a0f25]">
        <div class="absolute -right-[300px] top-1/2 -translate-y-1/2 opacity-[0.04] pointer-events-none z-0">
            <img src="e.svg" alt="" class="w-[1000px] max-w-none rotate-[10deg] vec-mask">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-24 relative z-10">
            <div class="text-center mb-12 reveal">
                <h2 class="font-display font-black text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                    Requisitos y <em class="italic text-gold-lt">parámetros generales</em>
                </h2>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="(p, i) in parametros" :key="i">
                    <div class="param-card reveal bg-white/[0.025] border border-white/[0.06] rounded p-7 hover:bg-white/[0.04] hover:-translate-y-1 transition-all duration-300"
                        :class="i === 6 ? 'lg:col-start-2' : ''" :style="`--bar: ${p.color}`">
                        <div class="font-display text-[2.2rem] font-black italic text-gold leading-none mb-2"
                            x-text="p.num"></div>
                        <div class="font-display text-base italic text-cream mb-2" x-text="p.label"></div>
                        <div class="text-[0.9rem] font-light leading-[1.7] text-cream/50" x-text="p.desc"></div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       CALENDARIO
       ══════════════════════════════════════════════════ -->
    <section id="calendario" class="relative overflow-hidden bg-gradient-to-b from-[#1a0f25] to-plum">
        <div class="absolute -left-[300px] top-1/2 -translate-y-1/2 opacity-[0.05] pointer-events-none z-0">
            <img src="d.svg" alt="" class="w-[1500px] max-w-none -rotate-[5deg] vec-mask">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-24 relative z-10">
            <div class="reveal text-center mb-12">
                <h2 class="font-display font-light text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                    Cronograma <em class="italic font-normal text-gold-lt">general</em>
                </h2>
            </div>

            <div class="w-full max-w-6xl mx-auto px-4">
                <div class="divide-y divide-white/[0.06] border-y border-white/[0.06]">
                    <template x-for="(item, i) in calendario" :key="i">
                        <div
                            class="grid grid-cols-1 md:grid-cols-12 gap-6 py-6 px-4 hover:bg-white/[0.01] transition-all duration-300 items-start group">

                            <!-- COLUMNA INDICADORA (Fase / Etapa) -->
                            <div
                                class="md:col-span-2 flex md:flex-col items-center justify-start md:text-center gap-4 md:gap-2 pt-1">
                                <div class="w-10 h-10 flex-none rounded-full flex items-center justify-center font-serif text-xs font-semibold italic border bg-night transition-transform duration-300 group-hover:scale-105"
                                    :style="`border-color: ${item.color}; color: ${item.color}`" x-text="item.roman">
                                </div>
                                <!-- Cambiado para que sea dinámico basado en si es Etapa o Hito Especial -->
                                <span
                                    class="font-mono text-[10px] text-white/40 uppercase tracking-[2px] font-medium block"
                                    x-text="item.roman === '★' ? 'Evento' : 'Fase ' + item.roman">
                                </span>
                            </div>

                            <!-- COLUMNA TEXTOS (Actividad y Descripción) -->
                            <div class="md:col-span-6 space-y-1">
                                <div class="font-display text-lg italic text-cream leading-snug group-hover:text-gold-lt transition-colors duration-300"
                                    x-text="item.etapa"></div>
                                <div class="text-[0.9rem] font-light leading-[1.6] text-cream/50"
                                    x-text="item.detail"></div>
                            </div>

                            <!-- COLUMNA FECHAS (Plazos y Horas) -->
                            <div class="md:col-span-4 md:text-right flex flex-col md:items-end justify-start pt-1">
                                <div class="font-mono text-[0.75rem] tracking-[0.12em] uppercase text-gold font-semibold"
                                    x-text="item.date"></div>

                                <template x-if="item.duration">
                                    <span
                                        class="inline-block font-mono text-[0.55rem] tracking-[0.15em] uppercase px-2 py-1 rounded-[2px] bg-gold/10 text-gold mt-2 border border-gold/20"
                                        x-text="item.duration"></span>
                                </template>
                            </div>

                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       PREPÁRATE
       ══════════════════════════════════════════════════ -->
    <section id="preparate" x-data="{ active: 0 }" class="relative overflow-hidden bg-plum">
        <div class="absolute -right-[200px] top-1/2 -translate-y-1/2 opacity-[0.06] pointer-events-none z-0">
            <img src="b.svg" alt="" class="w-[1500px] max-w-none -rotate-[10deg] vec-mask">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-24 relative z-10">
            <div class="reveal text-center mb-16">
                <h2 class="font-display font-black text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                    Prepárate para cada etapa de la <em class="italic text-gold-lt">convocatoria</em>
                </h2>
                <p class="text-lg italic font-light text-cream/60 leading-[1.8] mx-auto max-w-[540px]">
                    No esperes al día de las inscripciones. Descarga aquí los anexos requeridos para tu postulación.
                </p>
            </div>

            <div
                class="prep-line w-full flex flex-wrap justify-center md:grid md:grid-cols-4 gap-y-8 max-w-4xl mx-auto">
                <template x-for="(step, i) in preparate" :key="i">
                    <button @click="active = i"
                        class="w-1/2 md:w-full px-4 text-center group flex flex-col items-center"
                        :aria-pressed="active === i">

                        <div class="w-[52px] h-[52px] flex-none mx-auto mb-4 rounded-full flex items-center justify-center font-serif text-base font-semibold italic border-[1.5px] bg-plum relative z-10 transition-all duration-300 group-hover:scale-110"
                            :class="active === i && 'scale-110'"
                            :style="active === i ?
                                `background: ${step.color}; color: ${step.textOnColor}; border-color: ${step.color}` :
                                `border-color: ${step.color}; color: ${step.color}`"
                            x-text="step.roman"></div>

                        <div class="font-display text-[0.85rem] italic leading-tight transition-colors duration-300 max-w-[160px] mx-auto"
                            :class="active === i ? 'text-cream' : 'text-cream/50 group-hover:text-cream'"
                            x-text="step.name"></div>
                    </button>
                </template>
            </div>

            <div class="mt-12 border border-white/[0.06] rounded overflow-hidden">
                <template x-for="(step, i) in preparate" :key="i">
                    <div x-show="active === i" x-transition.opacity.duration.400ms
                        class="grid md:grid-cols-2 gap-12 p-10 min-h-[380px]">

                        <div>
                            <div class="font-display text-2xl italic text-cream mb-2"
                                x-text="i === 0 ? 'INSCRIPCIÓN Y VERIFICACIÓN INICIAL' : `Etapa ${step.roman} — ${step.name}`">
                            </div>
                            <div class="font-mono text-xs tracking-[0.2em] uppercase text-gold mb-5"
                                x-text="step.time"></div>
                            <p class="text-base font-light leading-[1.85] text-cream/60" x-text="step.desc"></p>
                            <div
                                class="bg-gold/10 border border-gold/20 rounded-[2px] p-5 mt-5 text-sm italic text-gold/85 leading-[1.6]">
                                <strong class="not-italic text-gold" x-text="step.alert.title"></strong>
                                <span x-text="' ' + step.alert.body"></span>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-mono text-[0.62rem] tracking-[0.2em] uppercase text-white/15 mb-4"
                                x-text="step.docsTitle"></h4>
                            <ul>
                                <template x-for="doc in step.docs" :key="doc.label">
                                    <li
                                        class="py-2.5 border-b border-white/5 text-[0.95rem] font-light text-cream/70 leading-[1.5]">

                                        <template x-if="doc.note">
                                            <div class="w-full">
                                                <div class="flex items-start gap-3">
                                                    <span class="text-gold font-mono text-xs mt-1 flex-none">→</span>
                                                    <strong class="font-medium text-cream/90"
                                                        x-text="doc.label"></strong>
                                                </div>
                                                <p class="text-xs text-cream/50 font-light mt-1 pl-5 leading-normal"
                                                    x-text="doc.note"></p>
                                            </div>
                                        </template>

                                        <template x-if="!doc.note">
                                            <div class="flex items-center justify-between gap-4 w-full">
                                                <div class="flex items-start gap-3">
                                                    <span class="text-gold font-mono text-xs mt-1 flex-none">→</span>
                                                    <span x-text="doc.label"></span>
                                                </div>
                                                <template x-if="doc.url">
                                                    <a :href="doc.url" download
                                                        class="flex-none text-[0.65rem] font-mono uppercase tracking-wider text-gold hover:text-white border border-gold/30 hover:border-white/50 px-2 py-0.5 rounded transition-colors duration-200 bg-gold/5 hover:bg-transparent">
                                                        Descargar ↓
                                                    </a>
                                                </template>
                                            </div>
                                        </template>

                                    </li>
                                </template>
                            </ul>
                        </div>

                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       EXCLUSIÓN
       ══════════════════════════════════════════════════ -->
    <section id="exclusion" class="relative overflow-hidden bg-gradient-to-b from-plum to-[#180510]">
        <div class="absolute -left-[250px] top-1/2 -translate-y-1/2 opacity-[0.05] pointer-events-none z-0">
            <img src="c.svg" alt="" class="w-[1500px] max-w-none rotate-[5deg] vec-mask">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-24 relative z-10">
            <div class="reveal text-center mb-12">
                <h2 class="font-display font-black text-[clamp(2rem,4.5vw,3.4rem)] leading-[1.02] text-white mb-5">
                    Causales de<br><em class="italic text-gold-lt">exclusión</em>
                </h2>
                <p class="text-lg italic font-light text-cream/60 leading-[1.8] mx-auto max-w-[540px]">
                    Serán excluidos de la convocatoria los proyectos que incurran en cualquiera de las siguientes
                    situaciones:
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-16 reveal">
                <div class="flex flex-col gap-12">
                    <div>
                        <h3
                            class="font-display text-xl italic text-cream pb-3 mb-5 border-b border-white/[0.06] uppercase tracking-wide">
                            El Proponente
                        </h3>
                        <ul>
                            <template x-for="item in exclusion.proponente" :key="item">
                                <li
                                    class="flex gap-3 py-3 border-b border-white/5 text-[0.95rem] font-light text-cream/60 leading-[1.6]">
                                    <span
                                        class="w-5 h-5 mt-0.5 flex-none rounded-full flex items-center justify-center text-[0.65rem] bg-[rgba(122,30,30,0.3)] text-[#e07070]">✕</span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <h3
                            class="font-display text-xl italic text-cream pb-3 mb-5 border-b border-white/[0.06] uppercase tracking-wide">
                            El Director
                        </h3>
                        <ul>
                            <template x-for="item in exclusion.director" :key="item">
                                <li
                                    class="flex gap-3 py-3 border-b border-white/5 text-[0.95rem] font-light text-cream/60 leading-[1.6]">
                                    <span
                                        class="w-5 h-5 mt-0.5 flex-none rounded-full flex items-center justify-center text-[0.65rem] bg-[rgba(122,30,30,0.3)] text-[#e07070]">✕</span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <div class="flex flex-col gap-12">
                    <div>
                        <h3
                            class="font-display text-xl italic text-cream pb-3 mb-5 border-b border-white/[0.06] uppercase tracking-wide">
                            Documentación
                        </h3>
                        <ul>
                            <template x-for="item in exclusion.documentacion" :key="item">
                                <li
                                    class="flex gap-3 py-3 border-b border-white/5 text-[0.95rem] font-light text-cream/60 leading-[1.6]">
                                    <span
                                        class="w-5 h-5 mt-0.5 flex-none rounded-full flex items-center justify-center text-[0.65rem] bg-[rgba(122,30,30,0.3)] text-[#e07070]">✕</span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <h3
                            class="font-display text-xl italic text-cream pb-3 mb-5 border-b border-white/[0.06] uppercase tracking-wide">
                            El Elenco
                        </h3>
                        <ul>
                            <template x-for="item in exclusion.elenco" :key="item">
                                <li
                                    class="flex gap-3 py-3 border-b border-white/5 text-[0.95rem] font-light text-cream/60 leading-[1.6]">
                                    <span
                                        class="w-5 h-5 mt-0.5 flex-none rounded-full flex items-center justify-center text-[0.65rem] bg-[rgba(122,30,30,0.3)] text-[#e07070]">✕</span>
                                    <span x-text="item"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- NOTA ACLARATORIA -->
            <div class="mt-16 pt-6 border-t border-white/[0.06] reveal">
                <p
                    class="text-[0.9rem] italic font-light text-cream/40 leading-[1.7] border-l-2 border-gold-lt/30 pl-4 max-w-[800px]">
                    <strong class="not-italic font-medium text-gold-lt">Nota aclaratoria:</strong>
                    Estas son algunas de las situaciones más comunes. Para conocer la totalidad de las causales,
                    consulta el documento oficial de la convocatoria, literal 14 “Causales de exclusión” (pág. 21).
                </p>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       POSTULATE
       ══════════════════════════════════════════════════ -->
    <section id="postulate"
        class="relative overflow-hidden bg-gradient-to-br from-[#1a0510] via-[#0d0b18] to-[#1a1230]">
        <div class="absolute inset-0 pointer-events-none z-0">
            <div class="absolute top-1/2 right-0 w-1/2 h-full bg-gradient-radial from-gold/[0.08] to-transparent">
            </div>
            <img src="a.svg" alt="" class="absolute top-[200px] right-0 w-[550px] opacity-10"
                loading="lazy">
        </div>

        <div class="max-w-[1080px] mx-auto px-8 py-28 relative z-10 grid lg:grid-cols-[1.2fr_1fr] gap-20 items-center">
            <div class="reveal">
                <h2 class="font-display font-black text-[clamp(2.5rem,5vw,4rem)] leading-[1.02] text-white mb-5">
                    El escenario<br><em class="italic text-gold-lt">te espera.</em>
                </h2>
                <p class="text-lg font-light leading-[1.85] text-cream/60 my-6">
                    Ingresá a la plataforma oficial de incentivos, cargá tu propuesta y continuá tu postulación a tu
                    ritmo antes del cierre de la convocatoria.
                </p>

                <div class="flex flex-col sm:flex-row sm:items-center gap-4 w-full">
                    <a href="{{ route('validar-socio') }}"
                        class="w-full sm:w-auto text-center inline-block bg-gold text-ink px-8 py-4 font-display font-bold rounded-[2px] whitespace-nowrap hover:bg-gold-lt hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(201,150,58,0.2)] transition-all duration-300">
                        Ingresar al portal
                    </a>
                    <a href="#condiciones"
                        class="w-full sm:w-auto text-center inline-block bg-transparent text-cream border border-cream/20 px-6 py-4 font-mono text-xs tracking-[0.12em] uppercase rounded-[2px] whitespace-nowrap hover:border-gold hover:text-gold hover:-translate-y-0.5 transition-all duration-300">
                        CONDICIONES DE PARTICIPACIÓN
                    </a>
                </div>
            </div>

            <div class="reveal relative group">
                {{-- Halo decorativo de fondo (genera profundidad) --}}
                <div
                    class="absolute -inset-1 bg-gradient-to-br from-gold/20 via-gold-lt/10 to-velvet/20 rounded blur-xl opacity-50 group-hover:opacity-75 transition-opacity duration-700">
                </div>

                <div
                    class="relative bg-gradient-to-br from-gold/[0.08] via-gold/[0.04] to-transparent border border-gold/30 rounded p-10 overflow-hidden backdrop-blur-sm">

                    {{-- Línea superior de acento --}}
                    <div
                        class="absolute top-0 inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-gold to-transparent">
                    </div>

                    {{-- Decoración: número grande de fondo --}}
                    <div
                        class="absolute -top-6 -right-4 font-display italic text-[10rem] leading-none text-gold/[0.04] select-none pointer-events-none">
                        04
                    </div>

                    {{-- Marca decorativa esquina --}}
                    <div class="absolute top-4 right-4 flex items-center gap-2">
                        <span class="font-mono text-[0.55rem] tracking-[0.2em] uppercase text-gold/40">Paso a
                            paso</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                    </div>

                    {{-- ENCABEZADO --}}
                    <div class="relative mb-8">
                        <span
                            class="inline-block font-mono text-[0.6rem] tracking-[0.3em] uppercase text-gold/70 mb-3">
                            Portal de postulantes
                        </span>
                        <h3 class="font-display font-black text-3xl md:text-4xl leading-[1.05] text-cream mb-2">
                            ¿Cómo funciona <em class="italic text-gold-lt">el portal?</em>
                        </h3>
                        <p class="font-serif italic text-base text-cream/50 leading-relaxed">
                            Un proceso guiado de cuatro momentos para acompañar tu postulación.
                        </p>
                    </div>

                    {{-- LISTA DE PASOS --}}
                    <ul class="mb-8 relative">
                        <template x-for="(step, i) in portalSteps" :key="i">
                            <li
                                class="flex items-start gap-4 py-4 border-b border-white/[0.06] last:border-0 group/item">
                                {{-- Número del paso (mucho más prominente) --}}
                                <div class="flex-none flex flex-col items-center gap-1 pt-0.5">
                                    <span class="font-mono text-[0.55rem] tracking-[0.15em] uppercase text-gold/50">
                                        0<span x-text="i + 1"></span>
                                    </span>
                                    <span
                                        class="w-8 h-8 rounded-full bg-gold/10 border border-gold/40 flex items-center justify-center font-display italic text-sm font-bold text-gold group-hover/item:bg-gold group-hover/item:text-ink transition-all duration-300">
                                        <span x-text="i + 1"></span>
                                    </span>
                                </div>

                                {{-- Texto del paso --}}
                                <span
                                    class="text-[0.95rem] font-light leading-[1.6] text-cream/70 group-hover/item:text-cream transition-colors duration-300 pt-1.5"
                                    x-text="step"></span>
                            </li>
                        </template>
                    </ul>

                    {{-- LINK DE SEGUIMIENTO (reemplaza al botón) --}}
                    <div class="relative mt-8 pt-7 border-t border-gold/15">
                        <a href="{{ route('inscritos.publico') }}"
                            class="group/link flex items-start gap-4 -m-2 p-3 rounded transition-all duration-300 hover:bg-gold/[0.04]">

                            {{-- Icono decorativo --}}
                            <div
                                class="flex-none w-10 h-10 rounded-full border border-gold/30 bg-gold/5 flex items-center justify-center group-hover/link:border-gold/60 group-hover/link:bg-gold/15 transition-all duration-300">
                                <svg class="w-4 h-4 text-gold" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>

                            {{-- Texto del link --}}
                            <div class="flex-1 min-w-0">
                                <span
                                    class="font-mono text-[0.6rem] tracking-[0.25em] uppercase text-gold/70 mb-1 block">
                                    ¿Ya te postulaste?
                                </span>
                                <p
                                    class="font-display italic text-lg text-cream group-hover/link:text-gold-lt transition-colors duration-300 leading-tight">
                                    Consulta el estado de tu postulación
                                    <span
                                        class="inline-block ml-1 transform group-hover/link:translate-x-1 transition-transform duration-300">→</span>
                                </p>
                                <p class="font-sans text-xs font-light text-cream/40 mt-1.5 leading-relaxed">
                                    Sigue el avance de tu proyecto en el directorio público de inscritos.
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════
       FOOTER
       ══════════════════════════════════════════════════ -->
    <footer class="bg-ink relative overflow-hidden">
        <div class="max-w-[1080px] mx-auto px-8 pt-20 pb-10 relative z-10">
            <div class="grid md:grid-cols-[1.5fr_1fr_1fr_1fr] gap-12 mb-16">
                <div>
                    <div class="font-display text-2xl font-black italic text-gold-lt leading-none">Incentivos Teatrales
                    </div>
                    <div class="font-mono text-[0.58rem] tracking-[0.22em] uppercase text-gold/40 mt-1 mb-5">Actores
                        S.C.G. · 2026</div>
                    <p class="text-[0.95rem] font-light leading-[1.75] text-cream/35 max-w-[260px]">
                        Apoyamos proyectos teatrales que merecen existir. Porque el teatro es un bien cultural
                        irrenunciable.
                    </p>
                </div>

                <template x-for="col in footerCols" :key="col.title">
                    <div>
                        <h4 class="font-mono text-[0.6rem] tracking-[0.2em] uppercase text-gold/50 mb-5"
                            x-text="col.title"></h4>
                        <ul class="space-y-3">
                            <template x-for="link in col.links" :key="link.label">
                                <li>
                                    <a :href="link.href"
                                        class="text-[0.9rem] font-light italic text-cream/35 hover:text-gold-lt transition-colors"
                                        x-text="link.label"></a>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>

            <div class="border-t border-white/5 pt-6 flex flex-wrap justify-between items-center gap-4">
                <div class="font-mono text-[0.6rem] tracking-[0.1em] text-white/15">© 2026 Actores S.C.G. · Todos los
                    derechos reservados</div>
                <div class="flex gap-5">
                    <template x-for="r in ['Instagram', 'Facebook', 'Contacto', 'Privacidad']" :key="r">
                        <a href="#"
                            class="font-mono text-[0.6rem] tracking-[0.1em] uppercase text-white/20 hover:text-gold transition-colors"
                            x-text="r"></a>
                    </template>
                </div>
            </div>
        </div>
    </footer>

    <!-- ══════════════════════════════════════════════════
       WHATSAPP FLOTANTE
       ══════════════════════════════════════════════════ -->
    <div x-data="{ msgVisible: false }" x-init="setTimeout(() => msgVisible = true, 5000)"
        class="fixed bottom-7 right-7 z-[9999] flex flex-col items-end pointer-events-none">
        <div x-show="msgVisible" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            class="bg-[#fdfaf3] text-[#1a0f25] py-3 px-4 rounded-[16px_16px_4px_16px] text-sm leading-snug mb-3 shadow-[0_10px_25px_rgba(0,0,0,0.2)] border-l-4 border-gold-dim max-w-[220px] pointer-events-auto"
            style="display: none;">
            <span class="block font-extrabold text-gold-dim text-[11px] uppercase mb-0.5">Soporte Actores</span>
            ¿Tienes dudas sobre la convocatoria? <strong>¡Escríbenos ahora!</strong>
        </div>

        <a href="https://wa.me/57TUNUMERO?text=Hola,%20tengo%20una%20inquietud%20sobre%20la%20convocatoria."
            target="_blank" rel="noopener" aria-label="Contactar por WhatsApp"
            class="wa-pulse relative w-[60px] h-[60px] md:w-[65px] md:h-[65px] bg-white rounded-full flex items-center justify-center shadow-[0_8px_20px_rgba(0,0,0,0.3)] hover:scale-110 hover:bg-gold-dim transition-all duration-300 pointer-events-auto group">
            <svg viewBox="0 0 448 512"
                class="w-8 h-8 fill-[#25D366] group-hover:fill-white transition-colors duration-300"
                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                    d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.1 0-65.6-8.9-94-25.7l-6.7-4-69.8 18.3 18.7-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-5.5-2.8-23.2-8.5-44.2-27.2-16.3-14.6-27.4-32.7-30.5-38.1-3.2-5.5-.3-8.5 2.5-11.2 2.5-2.4 5.5-6.5 8.3-9.7 2.8-3.3 3.7-5.5 5.5-9.3 1.9-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 13.2 5.8 23.5 9.2 31.6 11.8 13.3 4.2 25.4 3.6 35 2.2 10.7-1.5 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
            </svg>
        </a>
    </div>

    <!-- ══════════════════════════════════════════════════
       LOGIN MODAL
       ══════════════════════════════════════════════════ -->
    <div x-show="modalOpen" x-transition.opacity.duration.400ms @keydown.escape.window="modalOpen = false"
        x-trap.noscroll="modalOpen" role="dialog" aria-modal="true" aria-labelledby="modal-title"
        class="fixed inset-0 z-[500] bg-ink/95 backdrop-blur-xl flex items-center justify-center p-8"
        style="display: none;">
        <div @click.outside="modalOpen = false"
            class="bg-deep border border-gold/15 rounded p-12 w-full max-w-[440px] relative">

            <button @click="modalOpen = false" aria-label="Cerrar"
                class="absolute top-5 right-5 text-white/15 hover:text-cream transition-colors text-xl leading-none p-1">✕</button>

            <div class="text-center mb-2">
                <img src="logo.svg" alt="Logo" class="h-12 w-auto mx-auto">
            </div>
            <div class="text-center font-mono text-[0.55rem] tracking-[0.2em] uppercase text-white/15 mb-8">
                Actores S.C.G. · Portal de postulantes
            </div>

            <h3 id="modal-title" class="text-white text-center my-6 font-display italic text-2xl">Iniciar sesión</h3>

            <form @submit.prevent="alert('Portal en desarrollo — pronto disponible.')" class="space-y-5">
                <div>
                    <label for="email"
                        class="block font-mono text-[0.58rem] tracking-[0.18em] uppercase text-white/15 mb-2">Correo
                        electrónico</label>
                    <input id="email" type="email" required placeholder="tu@correo.com"
                        class="w-full bg-white/[0.03] border border-white/[0.08] rounded-[2px] px-4 py-3 text-cream font-serif text-base outline-none focus:border-gold/50 focus:bg-gold/[0.03] transition-colors">
                </div>
                <div>
                    <label for="password"
                        class="block font-mono text-[0.58rem] tracking-[0.18em] uppercase text-white/15 mb-2">Contraseña</label>
                    <input id="password" type="password" required placeholder="••••••••"
                        class="w-full bg-white/[0.03] border border-white/[0.08] rounded-[2px] px-4 py-3 text-cream font-serif text-base outline-none focus:border-gold/50 focus:bg-gold/[0.03] transition-colors">
                </div>
                <button type="submit"
                    class="w-full bg-gold text-ink py-3 font-display font-bold rounded-[2px] hover:bg-gold-lt hover:-translate-y-1 hover:shadow-[0_12px_28px_rgba(201,150,58,0.3)] transition-all duration-300 mt-6">
                    Ingresar al portal →
                </button>
            </form>

            <div class="mt-8 p-4 bg-white/[0.03] rounded-lg text-center">
                <p class="text-xs text-white/50 leading-relaxed">
                    El acceso es exclusivo para socios de Actores S.C.G. Si tienes problemas para ingresar, contacta al
                    soporte técnico.
                </p>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════
       ALPINE: ESTADO Y DATOS
       ══════════════════════════════════════════════════ -->
    <script>
        function app() {
            return {
                // Estado global
                loading: true,
                heroLoaded: false,
                scrolled: false,
                menuOpen: false,
                modalOpen: false,

                // Datos estáticos
                navLinks: [{
                        href: '#condiciones',
                        label: 'Condiciones'
                    },
                    {
                        href: '#parametros',
                        label: 'Parámetros'
                    },
                    {
                        href: '#calendario',
                        label: 'Cronograma'
                    },
                    {
                        href: '#preparate',
                        label: 'Prepárate'
                    },
                    {
                        href: '#exclusion',
                        label: 'Exclusiones'
                    },
                ],

                conditionsPills: [{
                        label: 'Actores y actrices',
                        tone: 'gold'
                    },
                    {
                        label: 'Directores',
                        tone: 'sage'
                    },
                    {
                        label: 'Dramaturgos/as',
                        tone: 'plum'
                    },
                ],

                requirements: [
                    'Ser socio mayor de edad de Actores S.C.G.',
                    'Presentar un proyecto de pequeño formato y espacio convencional convencional que sea inédito o una adaptación autorizada.',
                    'El proponente podrá desempeñarse como director de su propuesta o vincular un director externo. En cualquiera de los dos casos, deberá acreditar experiencia mínima en al menos dos (2) montajes escénicos como director, debidamente presentados ante público.',
                    'Asegurarse de presentar la totalidad de la documentación exigida en cada etapa de la convocatoria.',
                ],

                parametros: [{
                        num: 'GÉNERO',
                        label: 'Creación y producción de obras de teatro',
                        color: '#FDBE12',
                        desc: ''
                    },
                    {
                        num: 'TEMÁTICA',
                        label: 'Libre',
                        color: '#D4DF2F',
                        desc: ''
                    },
                    {
                        num: 'FORMATO ESCÉNICO',
                        label: 'Pequeño formato.',
                        color: '#1EA69C',
                        desc: 'Montaje en espacio convencional adaptable a las condiciones técnicas de la Sala Camaleón del Centro Camaleón.'
                    },
                    {
                        num: 'ÁREA',
                        label: 'Arte Dramático',
                        color: '#EB128A',
                        desc: ''
                    },
                    {
                        num: 'IDIOMA',
                        label: 'La propuesta debe ser presentada en español',
                        color: '#3ecfc3',
                        desc: ''
                    },
                    {
                        num: 'AUDIENCIA',
                        label: 'Apto para todo público',
                        color: '#642D8E',
                        desc: ''
                    },
                    {
                        num: 'TIEMPO',
                        label: 'Hasta sesenta (60) minutos mínimos',
                        color: '#b88a0d',
                        desc: ''
                    }
                ],
                calendario: [
                    // --- ETAPA I ---
                    {
                        roman: 'I',
                        color: '#D4DF2F',
                        etapa: 'Inscripción de proponentes',
                        detail: 'Apertura de la plataforma para el registro de proyectos escénicos.',
                        date: 'Del 9 de junio (8:00 am) al 22 de junio (4:00 pm)',
                        duration: 'Plataforma Abierta'
                    },
                    {
                        roman: 'I',
                        color: '#D4DF2F',
                        etapa: 'Publicación de proponentes que deben subsanar Etapa I',
                        detail: 'Listado oficial de proyectos que requieren corregir o adjuntar documentación técnica.',
                        date: '10 de julio',
                        duration: 'A partir de las 8:00 am'
                    },
                    {
                        roman: 'I',
                        color: '#D4DF2F',
                        etapa: 'Recepción de subsanaciones',
                        detail: 'Plazo estricto e improrrogable para cargar los documentos corregidos en el sistema.',
                        date: 'Del 11 de julio (8:00 am) al 17 de julio (4:00 pm)',
                        duration: 'Subsanaciones'
                    },
                    {
                        roman: 'I',
                        color: '#D4DF2F',
                        etapa: 'Publicación de proponentes que pasan a la Etapa II',
                        detail: 'Anuncio de los proyectos habilitados para continuar a la siguiente fase.',
                        date: '3 de agosto',
                        duration: 'A partir de las 8:00 am'
                    },

                    // --- ETAPA II ---
                    {
                        roman: 'II',
                        color: '#642D8E',
                        etapa: 'Recepción de textos y documentos de la Etapa II',
                        detail: 'Ventana única para la carga de libretos, guiones y documentación complementaria.',
                        date: 'Del 5 de agosto (8:00 am) al 6 de agosto (8:00 am)',
                        duration: 'Estricto: 24 Horas'
                    },
                    {
                        roman: 'II',
                        color: '#642D8E',
                        etapa: 'Publicación de proponentes que pasan a la Etapa III',
                        detail: 'Listado de proyectos aprobados que entran a la fase de deliberación y evaluación.',
                        date: '28 de agosto',
                        duration: 'A partir de las 8:00 am'
                    },

                    // --- ETAPA III ---
                    {
                        roman: 'III',
                        color: '#EB128A',
                        etapa: 'Revisión de textos y documentación de la Etapa II por parte de los jurados externos',
                        detail: 'Evaluación y calificación exhaustiva de las propuestas a cargo del comité experto.',
                        date: 'Del 1 al 22 de septiembre',
                        duration: 'Periodo de Evaluación'
                    },

                    // --- ETAPA IV ---
                    {
                        roman: 'IV',
                        color: '#2FE3DF',
                        etapa: 'Publicación de proponentes seleccionados',
                        detail: 'Anuncio oficial de los proyectos ganadores de la Convocatoria de Incentivos Teatrales.',
                        date: '23 de septiembre',
                        duration: 'A partir de las 8:00 am'
                    },
                    {
                        roman: 'IV',
                        color: '#2FE3DF',
                        etapa: 'Montaje y ensayo de la obra',
                        detail: 'Fase de producción escénica, dirección, ensayos y preparación técnica de las obras premiadas.',
                        date: 'Del 24 de septiembre al 24 de noviembre',
                        duration: 'Producción viva'
                    },

                    // --- FUNCIÓN DE ESTRENO ---
                    {
                        roman: '★',
                        color: '#C9963A',
                        etapa: 'Función de estreno',
                        detail: 'Por primera vez se presentará la obra ganadora ante el público general.',
                        date: 'Noviembre / Diciembre',
                        duration: 'Gran Estreno'
                    }
                ],

                preparate: [{
                        roman: 'I',
                        name: 'Inscripción y Verificación Inicial',
                        color: '#FDBE12',
                        textOnColor: '#050207',
                        // Fechas oficiales de la Etapa I (Inscripción y proceso de subsanaciones)
                        time: '⏱ 9 Jun (8:00 am) al 3 Ago (8:00 am) · Registro y Subsanación',
                        desc: 'Fase inicial de postulación y registro en la plataforma. Inscripciones del 9 de junio a las 8:00 am al 22 de junio a las 4:00 pm. Publicación de deudores para subsanar el 10 de julio (8:00 am), con recepción de correcciones del 11 de julio (8:00 am) al 17 de julio (4:00 pm). Los resultados finales de esta fase se publicarán el 3 de agosto a partir de las 8:00 am.',
                        alert: {
                            title: '¡Importante sobre las Firmas!',
                            body: 'Todos los anexos deben ser diligenciados digitalmente. No se aceptarán fotos de documentos ni firmas pegadas como imagen.'
                        },
                        docsTitle: 'Documentos y Anexos Etapa I',
                        docs: [{
                                label: 'Anexo 1 – Manifestación del Director (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Anexo 2 – Experiencia como Director General (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Soportes de Experiencia',
                                note: 'Prepara dos (2) soportes de experiencia del director. Cada uno se debe presentar en un archivo PDF independiente con sus respectivas evidencias (afiches, programas de mano, créditos o enlaces públicos).'
                            },
                            {
                                label: 'Anexo 3 – Autorización de Uso de Texto (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Anexo 4 – Consideraciones y Declaraciones Generales (PDF)',
                                url: '#'
                            }
                        ]
                    },
                    {
                        roman: 'II',
                        name: 'Presentación del Texto y Documentos Adicionales',
                        color: '#3ecfc3',
                        textOnColor: '#050207',
                        // Ventana estricta de 24 horas oficial para la carga de libretos
                        time: '⏱ Del 5 Ago (8:00 am) al 6 Ago (8:00 am) · Ventana de 24 Horas',
                        desc: 'Carga de la documentación completa en la plataforma. Ventana única de recepción de 24 horas continuas. Recuerda que esta etapa NO cuenta con periodo de subsanación: los archivos deben subirse en los formatos exactos exigidos. Los resultados de los proyectos que avanzan se publicarán el 28 de agosto a las 8:00 am.',
                        alert: {
                            title: '¡Garantiza el Anonimato!',
                            body: 'El texto, la propuesta creativa, el presupuesto y el cronograma NO deben llevar nombres, firmas, logos ni marcas. Si incluyes algo que te identifique, el proyecto será eliminado automáticamente.'
                        },
                        docsTitle: 'Formatos Descargables Etapa II',
                        docs: [{
                                label: 'Anexo 5 - Carta de intención del elenco (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Texto Teatral (PDF Único)',
                                url: '#'
                            },
                            {
                                label: 'Registro de Autor - DNDA (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Anexo 6 – Propuesta Creativa (PDF)',
                                url: '#'
                            },
                            {
                                label: 'Anexo 7 – Presupuesto (Excel)',
                                url: '#'
                            },
                            {
                                label: 'Anexo 8 – Cronograma de producción (Excel)',
                                url: '#'
                            }
                        ]
                    },
                    {
                        roman: 'III',
                        name: 'Evaluación y Revisión de los Proyectos',
                        color: '#a07acb',
                        textOnColor: '#ffffff',
                        // Periodo de deliberación por parte de los jurados externos
                        time: '⏱ Del 1 al 22 de Septiembre · Fase de Calificación',
                        desc: 'El jurado externo califica los proyectos presentados sobre un puntaje máximo de 100 puntos durante este periodo reservado de deliberación. Los resultados con los seleccionados oficiales se publicarán directamente en la plataforma al finalizar esta etapa.',
                        alert: {
                            title: 'Puntaje Mínimo Requerido:',
                            body: 'Para poder optar a uno de los dos (2) incentivos económicos, el proyecto debe alcanzar un mínimo de 70 puntos. De lo contrario, los incentivos podrán declararse desiertos.'
                        },
                        docsTitle: 'Criterios de Evaluación',
                        docs: [{
                                label: '1. Solidez, coherencia, creatividad, personajes y trama',
                                note: 'Puntuación máxima: Hasta 50 puntos.'
                            },
                            {
                                label: '2. Composición estética (Universo sonoro, visual, escenografía y vestuario)',
                                note: 'Puntuación máxima: Hasta 20 puntos.'
                            },
                            {
                                label: '3. Coherencia y viabilidad del proyecto con los recursos',
                                note: 'Puntuación máxima: Hasta 15 puntos.'
                            },
                            {
                                label: '4. Innovación de la propuesta escénica',
                                note: 'Puntuación máxima: Hasta 15 puntos.'
                            }
                        ]
                    },
                    {
                        roman: 'IV',
                        name: 'Asignación de Incentivos, Ensayos y Estreno',
                        color: '#eb128a',
                        textOnColor: '#ffffff',
                        // Lanzamiento de resultados, periodo completo de montaje y rango de estreno
                        time: '⏱ Resultados: 23 Sep (8:00 am) · Montaje hasta el 24 Nov',
                        desc: '¡Felicidades a los ganadores! Publicación de seleccionados el 23 de septiembre a las 8:00 am. El periodo oficial para el montaje escénico y ensayos correrá desde el 24 de septiembre hasta el 24 de noviembre. Las funciones de estreno ante el público general se realizarán durante los meses de Noviembre y Diciembre.',
                        alert: {
                            title: '¡Plazo Máximo Obligatorio!',
                            body: 'Debes enviar un correo aceptando el incentivo dentro de los 3 días hábiles siguientes a la publicación. Si no lo haces, el cupo se le entregará al siguiente proyecto en la lista.'
                        },
                        docsTitle: 'Pasos y Beneficios de los Seleccionados',
                        docs: [{
                                label: '1. Enviar correo de aceptación',
                                note: 'Escribe a incentivos@actores.org.co confirmando la aceptación del incentivo dentro del tiempo establecido.'
                            },
                            {
                                label: '2. Programar las 60 horas de ensayo',
                                note: 'El incentivo te incluye 60 horas de ensayo en el Centro Camaleón. Debes reservarlas previamente según la disponibilidad de la sala.'
                            },
                            {
                                label: 'Contacto para reservas de sala',
                                note: 'Escribe a centrocamaleon@actores.org.co o comunícate al celular 318 812 9082 para coordinar tus horarios.'
                            }
                        ]
                    }
                ],

                exclusion: {
                    proponente: [
                        'No cumplir con los requisitos mínimos de participación.',
                        'Participar en más de una propuesta dentro de la presente convocatoria.',
                        'Ocultar información relevante o presentar información falsa.',
                        'No diligenciar o firmar la documentación obligatoria.',
                        'No atender las solicitudes de subsanación dentro del plazo establecido.',
                        'Interferir o intentar interferir en el desarrollo del proceso.',
                        'Realizar prácticas abusivas, acoso o amenazas.',
                        'Utilizar el nombre de ACTORES S.C.G. con fines indebidos.',
                        'Destinar el incentivo económico a fines distintos a los aprobados.'
                    ],
                    documentacion: [
                        'Presentarse por medios distintos a los canales oficiales.',
                        'Enviarse desde un correo electrónico no registrado ante la Sociedad.',
                        'Entregarse fuera de la fecha y hora límite de la convocatoria.',
                        'Formatos o anexos cargados en blanco.',
                        'Archivos protegidos o cargados con contraseñas bloqueadas.',
                        'No adjuntar los documentos obligatorios dentro del plazo.',
                        'Presentar inconsistencias o contradicciones en la información.',
                        'Documentos que no permitan corroborar la veracidad de los datos.',
                        'Romper el anonimato (logos, nombres, marcas de agua o metadatos).',
                        'Alterar o modificar los formatos oficiales establecidos.'
                    ],
                    director: [
                        'No cumplir con los requisitos mínimos de participación.',
                        'Ser reemplazado sin autorización previa y escrita de ACTORES S.C.G.',
                        'No adjuntar los dos (2) soportes de experiencia requeridos.',
                        'Abandonar el desarrollo de la propuesta sin debida justificación.'
                    ],
                    elenco: [
                        'No cumplir con los requisitos mínimos de participación.',
                        'Que algún integrante participe en más de una propuesta de la convocatoria.',
                        'Contar con algún integrante menor de edad al momento del registro.',
                        'Modificar el elenco principal sin previo aviso y sin carta de intención.'
                    ]
                },

                portalSteps: [
                    'Validación de socio: Inicia sesión con las credenciales enviadas a tu correo registrado ante la sociedad.',
                    'Gestión de anexos: Diligencia los anexos oficiales digitalmente.',
                    'Carga al sistema: Carga tus documentos; la plataforma te guiará en cada etapa del proceso.',
                    'Radicado oficial: Recibirás un número de radicado al correo registrado en la sociedad.'
                ],
                footerCols: [{
                        title: 'El programa',
                        links: [{
                                href: '#condiciones',
                                label: 'Condiciones'
                            },
                            {
                                href: '#parametros',
                                label: 'Parámetros'
                            },
                            {
                                href: '#calendario',
                                label: 'Cronograma'
                            },
                            {
                                href: '#preparate',
                                label: 'Preparate'
                            },
                        ]
                    },
                    {
                        title: 'Participar',
                        links: [{
                                href: '#exclusion',
                                label: 'Exclusiones'
                            },
                            {
                                href: '#postulate',
                                label: 'Postularme'
                            },
                            {
                                href: '#',
                                label: 'Iniciar sesión'
                            },
                            {
                                href: '#',
                                label: 'Bases (PDF)'
                            },
                        ]
                    },
                    {
                        title: 'Actores S.C.G.',
                        links: [{
                                href: '#',
                                label: 'Quiénes somos'
                            },
                            {
                                href: '#',
                                label: 'Contacto'
                            },
                            {
                                href: '#',
                                label: 'Instagram'
                            },
                            {
                                href: '#',
                                label: 'Ediciones anteriores'
                            },
                        ]
                    },
                ],

                // Init
                init() {
                    // Preloader
                    setTimeout(() => {
                        this.loading = false;
                        setTimeout(() => this.heroLoaded = true, 300);
                    }, 1500);

                    // Scroll listener
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 60;
                    });

                    // Reveal observer
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach((e, i) => {
                            if (e.isIntersecting) {
                                setTimeout(() => e.target.classList.add('vis'), i * 80);
                                io.unobserve(e.target);
                            }
                        });
                    }, {
                        threshold: 0.1
                    });

                    this.$nextTick(() => {
                        document.querySelectorAll('.reveal').forEach(r => io.observe(r));
                    });
                },
            };
        }

        function islaPremium() {
            return {
                items: [{
                        t: 'La <strong>formación continua</strong> es el motor que mantiene viva nuestra escena.',
                        c: '#D4DF2F'
                    },
                    {
                        t: 'Gestionamos tus derechos para que tú te enfoques en <strong>crear arte</strong>.',
                        c: '#642D8E'
                    },
                    {
                        t: 'El teatro es colectivo: <strong>arma tu combo</strong> y participa aquí.',
                        c: '#EB128A'
                    },
                    {
                        t: 'Somos la fuerza de la <strong>industria audiovisual</strong> en Colombia.',
                        c: '#1EA69C'
                    },
                    {
                        t: 'Tu talento es único, tu <strong>sociedad de gestión</strong> lo respalda.',
                        c: '#ED3E2A'
                    },
                    {
                        t: 'Ser parte de Actores es fortalecer nuestra <strong>identidad</strong>.',
                        c: '#FDBE12'
                    },
                ],
                idx: 0,
                current: {
                    t: 'Cargando...',
                    c: '#D4DF2F'
                },
                fading: false,
                progress: 0,

                init() {
                    this.rotate();
                    setInterval(() => this.rotate(), 6000);
                },

                rotate() {
                    this.fading = true;
                    setTimeout(() => {
                        this.current = this.items[this.idx];
                        this.idx = (this.idx + 1) % this.items.length;
                        this.fading = false;
                        this.progress = 0;
                        setTimeout(() => this.progress = 100, 50);
                    }, 800);
                },
            };
        }
    </script>

</body>

</html>

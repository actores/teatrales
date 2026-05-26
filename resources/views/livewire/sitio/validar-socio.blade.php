<div
    class="h-screen w-screen bg-[#050207] flex flex-col md:flex-row overflow-hidden relative selection:bg-[#D4DF2F] selection:text-[#050207] antialiased">

    {{-- BARRA DE CONTACTO NATIVA (Flotante abajo en móvil, minimal arriba a la derecha en Desktop) --}}
    <div
        class="fixed bottom-4 left-4 right-4 md:left-auto md:right-8 md:top-8 md:bottom-auto z-[100] flex items-center justify-between md:justify-start gap-4 bg-[#1a0f25]/80 backdrop-blur-2xl px-6 py-3.5 rounded-2xl border border-white/[0.08] shadow-[0_20px_50px_rgba(0,0,0,0.5)] md:shadow-none md:bg-[#1a0f25]/40">
        <span class="block md:hidden font-mono text-[9px] uppercase tracking-widest text-white/45">¿Necesitas
            soporte?</span>
        <div class="flex items-center gap-3">
            {{-- TELEFONO DIRECTO --}}
            <a href="tel:+576013904251" title="Llamar a Soporte"
                class="text-white/40 hover:text-white hover:bg-white/[0.04] hover:border-white/20 active:scale-95 transition-all w-10 h-10 flex items-center justify-center rounded-xl bg-white/[0.02] border border-white/5 backdrop-blur-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path
                        d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                </svg>
            </a>

            <div class="w-[1px] h-4 bg-white/10 self-center mx-0.5"></div>

            {{-- WHATSAPP --}}
            <a href="https://wa.me/573156896774?text=Hola,%20necesito%20soporte%20con%20el%20acceso%20al%20Portal%20de%20Incentivos."
                target="_blank" title="Soporte por WhatsApp"
                class="text-white/40 hover:text-[#25D366] hover:bg-white/[0.04] hover:border-[#25D366]/30 active:scale-95 transition-all w-10 h-10 flex items-center justify-center rounded-xl bg-white/[0.02] border border-white/5 backdrop-blur-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                    <path
                        d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                </svg>
            </a>
        </div>
    </div>

    {{-- COLUMNA IZQUIERDA: ESCENARIO CINEMÁTICO (Solo Desktop) --}}
    <div class="hidden md:flex md:w-1/2 p-16 flex-col justify-between relative overflow-hidden bg-[#050207]">

        {{-- Imagen de Fondo Evocativa --}}
        <div class="absolute inset-0 z-0 select-none pointer-events-none">
            <img src="https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=1200&q=80"
                alt="Escenario Teatral"
                class="w-full h-full object-cover opacity-25 scale-105 mix-blend-luminosity dynamic-blur">
            <div class="absolute inset-0 bg-gradient-to-tr from-[#050207] via-[#1a0f25]/90 to-[#050207]/40"></div>
            <div class="absolute bottom-0 left-0 right-0 h-96 bg-gradient-to-t from-[#050207] to-transparent"></div>
        </div>

        {{-- LOGO DE INCENTIVOS DESKTOP --}}
        <div class="relative z-10">
            <a href="{{ url('/') }}" class="inline-block transition-opacity hover:opacity-90">
                <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}"
                    alt="Actores S.C.G. - Convocatoria Incentivos 2026" class="h-16 w-auto object-contain">
            </a>
        </div>

        {{-- Frase Central Teatral --}}
        <div class="relative z-10 max-w-lg my-auto space-y-6">
            <span
                class="inline-block text-[#D4DF2F] text-[10px] uppercase tracking-[0.45em] font-['Montserrat'] font-bold border border-[#D4DF2F]/20 px-4 py-1.5 bg-[#D4DF2F]/[0.02] rounded-md backdrop-blur-sm">
                Actores S.C.G. - Bienestar Social
            </span>
            <h2
                class="font-['Playfair_Display'] font-light text-5xl lg:text-6xl text-white/95 leading-[1.15] tracking-wide">
                Tu obra merece <br>
                <span class="font-normal italic text-[#D4DF2F] font-['Playfair_Display'] block mt-2">el
                    escenario.</span>
            </h2>
            <p class="font-['Montserrat'] text-white/50 text-sm font-light leading-relaxed max-w-sm">
                Acceso exclusivo para la postulación de proyectos escénicos de nuestros socios.
            </p>
        </div>

        {{-- LOGO CORPORATIVO ACTORES EN FOOTER DESKTOP --}}
        <div class="relative z-10 flex items-center gap-4 border-t border-white/5 pt-6">
            <img src="{{ asset('resources/imagenes/logo.png') }}" alt="Actores S.C.G."
                class="h-8 w-auto opacity-40 mix-blend-screen">
            <div class="w-[1px] h-4 bg-white/10"></div>
            <p class="text-white/20 font-mono text-[9px] uppercase tracking-widest">
                Actores S.C.G. · Convocatoria Incentivos 2026 · © 2026 Todos los derechos reservados
            </p>
        </div>
    </div>

    {{-- COLUMNA DERECHA: LOG IN INTERFAZ APP NATIVA (Móvil y Desktop) --}}
    <div
        class="flex-1 flex flex-col justify-between md:justify-center p-6 md:p-12 lg:p-16 relative bg-[#050207] h-full overflow-y-auto md:overflow-hidden select-none">

        {{-- BOTONES DE SOPORTE DIRECTO (Arriba a la derecha) --}}
        <div class="absolute top-6 right-6 md:top-10 md:right-12 lg:right-16 z-10">
            <div class="flex items-center gap-3">
                {{-- TELEFONO DIRECTO --}}
                <a href="tel:+576013904251" title="Llamar a Soporte"
                    class="text-white/40 hover:text-white hover:bg-white/[0.04] hover:border-white/20 active:scale-95 transition-all w-10 h-10 flex items-center justify-center rounded-xl bg-white/[0.02] border border-white/5 backdrop-blur-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                    </svg>
                </a>

                <div class="w-[1px] h-4 bg-white/10 self-center mx-0.5"></div>

                {{-- WHATSAPP --}}
                <a href="https://wa.me/573156896774?text=Hola,%20necesito%20soporte%20con%20el%20acceso%20al%20Portal%20de%20Incentivos."
                    target="_blank" title="Soporte por WhatsApp"
                    class="text-white/40 hover:text-[#25D366] hover:bg-white/[0.04] hover:border-[#25D366]/30 active:scale-95 transition-all w-10 h-10 flex items-center justify-center rounded-xl bg-white/[0.02] border border-white/5 backdrop-blur-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                        <path
                            d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Branding superior exclusivo para versión móvil (Logo más grande ajustado a h-20) --}}
        <div class="block md:hidden text-center pt-10 mb-4">
            <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}"
                alt="Actores S.C.G. - Convocatoria Incentivos" class="h-20 w-auto mx-auto object-contain">
            <div class="text-[#D4DF2F] text-[9px] uppercase tracking-[3px] font-mono opacity-80 mt-3">
                Bienestar Social
            </div>
        </div>

        {{-- Contenedor del Formulario Escalado --}}
        <div
            class="w-full max-w-[390px] md:max-w-[440px] lg:max-w-[480px] mx-auto my-auto space-y-10 transition-all duration-300">

            {{-- Cabecera Dinámica --}}
            <header class="border-l-3 border-[#D4DF2F] text-left">
                <h1
                    class="font-['Playfair_Display'] font-light text-3xl md:text-4xl tracking-wide text-white leading-tight uppercase">
                    @if ($paso == 'identificar')
                        Acceso al <br><span
                            class="italic font-normal text-[#D4DF2F] font-['Playfair_Display']">Portal</span>
                    @elseif($paso == 'verificar')
                        Validar <br><span
                            class="italic font-normal text-[#D4DF2F] font-['Playfair_Display']">Identidad</span>
                    @elseif($paso == 'registrar')
                        Crear <br><span
                            class="italic font-normal text-[#D4DF2F] font-['Playfair_Display']">Contraseña</span>
                    @else
                        Mi <br><span
                            class="italic font-normal text-[#D4DF2F] font-['Playfair_Display']">Postulación</span>
                    @endif
                </h1>
                <p
                    class="text-white/50 font-['Montserrat'] text-[11px] md:text-xs uppercase tracking-wider mt-3.5 font-medium">
                    @if ($paso == 'identificar')
                        Ingresa para postular tu proyecto o consultar su estado
                    @elseif($paso == 'verificar')
                        Hola, {{ explode(' ', $nombreSocio)[0] }} · confirma tus datos para continuar
                    @elseif($paso == 'registrar')
                        Hola, {{ explode(' ', $nombreSocio)[0] }} · protege tu cuenta
                    @else
                        Hola, {{ explode(' ', $nombreSocio)[0] }} · ingresa para ver el estado de tu proyecto
                    @endif
                </p>
            </header>

            {{-- Formulario --}}
            <form wire:submit.prevent="validar" class="space-y-6">

                {{-- INPUT DOCUMENTO --}}
                <div class="space-y-2.5">
                    <label
                        class="block font-['Montserrat'] font-semibold text-[11px] uppercase tracking-widest text-white/50">
                        Tu Documento de Identidad
                    </label>
                    <input type="text" wire:model.defer="identificacion"
                        {{ $paso !== 'identificar' ? 'readonly' : '' }} placeholder="Número de documento"
                        class="w-full bg-white/[0.03] border border-white/10 px-5 py-4 text-white text-base md:text-lg font-mono rounded-xl focus:border-[#D4DF2F] focus:bg-white/[0.05] outline-none transition-all placeholder:text-white/20 {{ $paso !== 'identificar' ? 'opacity-45 select-none' : '' }}">

                    @error('identificacion')
                        <span
                            class="text-[#EB128A] font-mono text-xs mt-2 block uppercase tracking-wider font-medium animate-pulse">✕
                            {{ $message }}</span>
                    @enderror
                </div>

                {{-- INPUT AÑO NACIMIENTO --}}
                @if ($paso == 'verificar')
                    <div class="space-y-2.5 animate-in fade-in slide-in-from-top-3 duration-300">
                        <label
                            class="block font-['Montserrat'] font-semibold text-[11px] uppercase tracking-widest text-white/50">
                            Año de Nacimiento
                        </label>
                        <input type="text" wire:model.defer="anio_nacimiento" maxlength="4"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Ej: 1985"
                            class="w-full bg-white/[0.03] border border-white/10 px-5 py-4 text-white text-base md:text-lg font-mono rounded-xl focus:border-[#D4DF2F] focus:bg-white/[0.05] outline-none transition-all placeholder:text-white/20">
                        @error('anio_nacimiento')
                            <span
                                class="text-[#EB128A] font-mono text-xs mt-2 block uppercase tracking-wider font-medium">✕
                                {{ $message }}</span>
                        @enderror
                    </div>
                @endif

                {{-- INPUT REGISTRO CONTRASEÑA --}}
                @if ($paso == 'registrar')
                    <div class="space-y-5 animate-in fade-in slide-in-from-top-3 duration-300">
                        <div class="space-y-2.5">
                            <label
                                class="block font-['Montserrat'] font-semibold text-[11px] uppercase tracking-widest text-white/50">Asignar
                                Contraseña</label>
                            <input type="password" wire:model.defer="password"
                                class="w-full bg-white/[0.03] border border-white/10 px-5 py-4 text-white text-base md:text-lg font-mono rounded-xl focus:border-[#D4DF2F] outline-none transition-all">
                        </div>
                        <div class="space-y-2.5">
                            <label
                                class="block font-['Montserrat'] font-semibold text-[11px] uppercase tracking-widest text-white/50">Confirmar
                                Contraseña</label>
                            <input type="password" wire:model.defer="password_confirmation"
                                class="w-full bg-white/[0.03] border border-white/10 px-5 py-4 text-white text-base md:text-lg font-mono rounded-xl focus:border-[#D4DF2F] outline-none transition-all">
                        </div>
                        @error('password')
                            <span
                                class="text-[#EB128A] font-mono text-xs mt-2 block uppercase tracking-wider font-medium">✕
                                {{ $message }}</span>
                        @enderror
                    </div>
                @endif

                {{-- INPUT LOGIN CONTRASEÑA --}}
                @if ($paso == 'login')
                    <div class="space-y-2.5 animate-in fade-in slide-in-from-top-3 duration-300">
                        <label
                            class="block font-['Montserrat'] font-semibold text-[11px] uppercase tracking-widest text-white/50">Contraseña</label>
                        <input type="password" wire:model.defer="password"
                            class="w-full bg-white/[0.03] border border-white/10 px-5 py-4 text-white text-base md:text-lg font-mono rounded-xl focus:border-[#D4DF2F] outline-none transition-all">
                        @error('password')
                            <span
                                class="text-[#EB128A] font-mono text-xs mt-2 block uppercase tracking-wider font-medium">✕
                                {{ $message }}</span>
                        @enderror
                    </div>
                @endif

                {{-- BOTÓN DE ACCIÓN --}}
                <div class="pt-4">
                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full sm:w-auto text-center inline-flex items-center justify-center bg-gold text-ink px-8 py-4 font-display font-bold text-xs md:text-sm tracking-[2px] rounded-[2px] whitespace-nowrap hover:bg-gold-lt hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(201,150,58,0.2)] transition-all duration-300 active:scale-[0.98] disabled:opacity-50 min-h-[56px] cursor-pointer">

                        {{-- Textos dinámicos según el paso actual --}}
                        <div wire:loading.remove class="w-full text-center">
                            @if ($paso == 'identificar')
                                VERIFICAR MI ACCESO →
                            @elseif($paso == 'verificar')
                                VALIDAR MI IDENTIDAD →
                            @elseif($paso == 'registrar')
                                REGISTRAR Y CONTINUAR →
                            @else
                                INGRESAR AL PORTAL →
                            @endif
                        </div>

                        {{-- Spinner de carga integrado con la paleta --}}
                        <div wire:loading class="flex items-center justify-center py-0.5">
                            <svg class="animate-spin h-5 w-5 text-ink" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>
                    </button>

                    @if ($paso !== 'identificar')
                        <button type="button" wire:click="$set('paso', 'identificar')"
                            class="w-full mt-4 font-mono text-[10px] text-white/40 uppercase tracking-wider hover:text-white transition-colors py-2 active:opacity-60 cursor-pointer">
                            ← Regresar al paso anterior
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Footer de marca exclusivo móvil --}}
        <div class="block md:hidden text-center pt-6 border-t border-white/5">
            <img src="{{ asset('resources/imagenes/logo.png') }}" alt="Actores S.C.G."
                class="h-6 w-auto mx-auto opacity-30 mix-blend-screen">
        </div>
    </div>
</div>

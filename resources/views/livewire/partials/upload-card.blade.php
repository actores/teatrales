{{-- 
    Partial: livewire/partials/upload-card.blade.php
    Componente reutilizable de carga de archivos PDF
    
    Variables esperadas:
    - $doc: array con [model, label, desc, formato, hasDownload]
    - $isFullWidth: (opcional) bool — si la card debe ocupar ancho completo
--}}

@php $isFullWidth = $isFullWidth ?? false; @endphp

<div class="bg-slate-50 border border-slate-200 rounded-xl p-5 hover:border-slate-300 transition-all duration-150"
    x-data="{ isUploading: false, progress: 0 }"
    x-on:livewire-upload-start="isUploading = true"
    x-on:livewire-upload-finish="isUploading = false"
    x-on:livewire-upload-error="isUploading = false"
    x-on:livewire-upload-progress="progress = $event.detail.progress">

    {{-- Header del card --}}
    <div class="mb-4">
        <p class="text-[14px] font-semibold text-slate-900 leading-snug mb-1">
            {{ $doc['label'] }}
            <span class="text-red-500 font-normal">*</span>
        </p>
        <p class="text-[12px] text-slate-500 leading-relaxed">
            {{ $doc['desc'] }}
        </p>
    </div>

    {{-- Acciones --}}
    <div class="space-y-2.5">

        {{-- Botón descargar formato --}}
        @if($doc['hasDownload'])
            <a href="{{ asset('storage/formatos/'.$doc['formato']) }}" target="_blank"
                class="flex items-center justify-center gap-2 w-full bg-white border border-slate-200 hover:border-slate-900 hover:bg-slate-900 hover:text-white text-slate-700 rounded-lg py-2.5 text-[12px] font-semibold transition-all duration-150">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Descargar formato
            </a>
        @else
            <div class="flex items-center justify-center w-full bg-slate-100 border border-dashed border-slate-200 text-slate-400 rounded-lg py-2.5 text-[12px] font-medium">
                Sin formato · documento libre
            </div>
        @endif

        {{-- Zona de upload --}}
        <div class="relative" wire:key="wrap-{{ $doc['model'] }}-{{ $this->{$doc['model']} ? 'filled' : 'empty' }}">

            {{-- Estado: VACÍO --}}
            @if(!$this->{$doc['model']})
                <label x-show="!isUploading"
                    class="flex flex-col items-center justify-center w-full h-24 bg-white border-2 border-dashed border-slate-200 rounded-lg cursor-pointer hover:border-slate-400 hover:bg-slate-50 transition-all group">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600 mb-1.5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="text-[12px] font-semibold text-slate-600">Subir PDF</span>
                    <span class="text-[10px] text-slate-400 mt-0.5">o arrastra aquí</span>
                    <input type="file" wire:model.live="{{ $doc['model'] }}" class="hidden" accept=".pdf" />
                </label>

                {{-- Estado: SUBIENDO --}}
                <div x-show="isUploading" x-cloak
                    class="w-full h-24 flex flex-col items-center justify-center bg-white border-2 border-slate-300 rounded-lg">
                    <div class="w-3/4 h-1 bg-slate-100 rounded-full overflow-hidden mb-2">
                        <div class="h-full bg-slate-900 transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-600">
                        Cargando · <span x-text="progress"></span>%
                    </span>
                </div>

            {{-- Estado: ARCHIVO CARGADO --}}
            @else
                <div class="bg-white border border-emerald-200 p-3.5 rounded-lg flex items-center justify-between gap-3 animate-fade-in">
                    <div class="flex items-center gap-3 truncate flex-1 min-w-0">
                        <div class="h-8 w-8 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[12px] font-semibold text-slate-900 truncate">
                                {{ $this->{$doc['model']}->getClientOriginalName() }}
                            </p>
                            <p class="text-[10px] text-emerald-600 font-medium mt-0.5">
                                Cargado correctamente
                            </p>
                        </div>
                    </div>
                    <button type="button"
                        @click="isUploading = false; progress = 0; $wire.limpiarDocumento('{{ $doc['model'] }}')"
                        class="w-7 h-7 flex items-center justify-center rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all flex-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        @error($doc['model'])
            <p class="text-[12px] font-medium text-red-600 mt-1.5">{{ $message }}</p>
        @enderror
    </div>
</div>
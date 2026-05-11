@extends('layouts.app')

@section('content')
{{-- SECCIÓN 1: HERO (Azul noche) --}}
<section id="inicio" class="min-h-screen flex items-center relative pt-20">
    <div class="container mx-auto px-6 py-16">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="flex-1 text-center md:text-left animate-on-scroll">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-sky-500/20 rounded-full text-sky-300 text-sm mb-6 border border-sky-500/30">
                        <i class="fas fa-certificate"></i>
                        <span>CIP 388379 - Habilitado</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-bold mb-4 leading-tight">
                        <span class="text-white">Ing. Juan Manuel</span><br>
                        <span class="bg-gradient-to-r from-sky-400 to-blue-500 bg-clip-text text-transparent">Delgado Alfaro</span>
                    </h1>
                    <p class="text-xl text-sky-200/80 mb-4">Ingeniero de Sistemas | Especialista en Datos</p>
                    <p class="text-gray-300 mb-8 max-w-lg leading-relaxed">
                        +4 años optimizando procesos mediante análisis de datos y digitalización en el sector público y privado.
                    </p>
                    <div class="flex gap-4 justify-center md:justify-start">
                        <button onclick="openContactModal()" class="btn-primary px-8 py-3 rounded-xl font-semibold text-white">
                            <i class="fab fa-whatsapp mr-2"></i> Contáctame
                        </button>
                        <a href="#proyectos" class="btn-outline px-8 py-3 rounded-xl font-semibold text-sky-300">
                            <i class="fas fa-eye mr-2"></i> Ver Proyectos
                        </a>
                    </div>
                </div>
                <div class="flex-1 flex justify-center animate-on-scroll">
                    <div class="relative">
                        <div class="w-64 h-64 md:w-80 md:h-80 rounded-full bg-gradient-to-br from-sky-500/20 to-blue-600/20 flex items-center justify-center border-2 border-sky-400/40 overflow-hidden shadow-2xl">
                            @php
                                $imagePath = public_path('images/juan.jpg');
                                $hasImage = file_exists($imagePath);
                            @endphp
                            @if($hasImage)
                                <img src="{{ asset('images/juan.jpg') }}" alt="Ing. Juan Delgado" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-user-circle text-8xl text-sky-400"></i>
                            @endif
                        </div>
                        <div class="absolute -bottom-3 -right-3 bg-gradient-to-r from-sky-500 to-blue-600 rounded-full p-3 shadow-lg">
                            <i class="fas fa-camera text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECCIÓN 2: EXPERIENCIA (Fondo Blanco) --}}
<section id="experiencia" class="py-20 section-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="section-title-white">Trayectoria Profesional</h2>
            <div class="w-20 h-0.5 bg-sky-500 mx-auto mt-4"></div>
            <p class="text-slate-600 mt-4">Más de 4 años generando impacto en el sector público y privado</p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            @foreach($experiencias as $exp)
            <div class="card-white rounded-xl p-6 animate-on-scroll shadow-sm hover:shadow-md">
                <div class="flex justify-between items-start mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">{{ $exp['cargo'] }}</h3>
                        <p class="text-slate-500">{{ $exp['empresa'] }}</p>
                    </div>
                    <span class="px-3 py-1 bg-sky-100 rounded-full text-sky-700 text-sm font-semibold">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $exp['fecha'] }}
                    </span>
                </div>
                <div class="mt-4">
                    <p class="text-sm text-sky-600 font-semibold mb-2"><i class="fas fa-trophy mr-1"></i> Logros destacados:</p>
                    <ul class="space-y-2">
                        @foreach($exp['logros'] as $logro)
                        <li class="text-slate-600 text-sm flex items-start gap-2">
                            <i class="fas fa-check-circle text-sky-500 text-xs mt-1"></i>
                            <span>{{ $logro }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SECCIÓN 3: HABILIDADES (Fondo Azul noche) --}}
<section id="habilidades" class="py-20 section-dark">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="section-title-dark">Competencias Técnicas</h2>
            <div class="w-20 h-0.5 bg-sky-400 mx-auto mt-4"></div>
            <p class="text-slate-300 mt-4">Herramientas y tecnologías que domino profesionalmente</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach($habilidades as $categoria)
            <div class="card-dark rounded-xl overflow-hidden animate-on-scroll">
                <div class="bg-sky-500/10 px-5 py-3 border-b border-sky-500/20">
                    <div class="flex items-center gap-3">
                        <i class="{{ $categoria['icono'] }} text-sky-400 text-xl"></i>
                        <h3 class="font-bold text-white text-lg">{{ $categoria['titulo'] }}</h3>
                    </div>
                </div>
                <div class="p-5 space-y-4">
                    @foreach($categoria['items'] as $item)
                    <div class="group hover:bg-white/5 p-2 rounded-lg transition">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 bg-sky-500/15 rounded-lg flex items-center justify-center">
                                <i class="{{ $item['icono'] }} {{ $item['color'] }} text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <span class="font-semibold text-gray-200 text-sm">{{ $item['nombre'] }}</span>
                                    <span class="text-xs font-medium px-2 py-1 rounded-full 
                                        @if($item['nivel'] == 'Básico') bg-sky-500/20 text-sky-300
                                        @elseif($item['nivel'] == 'Básico-Intermedio') bg-amber-500/20 text-amber-300
                                        @else bg-emerald-500/20 text-emerald-300
                                        @endif">
                                        {{ $item['nivel'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-sky-400 to-blue-500 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $item['porcentaje'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SECCIÓN 4: PROYECTOS (Fondo Blanco) --}}
<section id="proyectos" class="py-20 section-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="section-title-white">Proyectos Destacados</h2>
            <div class="w-20 h-0.5 bg-sky-500 mx-auto mt-4"></div>
            <p class="text-slate-600 mt-4">Soluciones tecnológicas con impacto real</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach($proyectos as $proyecto)
            <div class="card-white rounded-xl overflow-hidden animate-on-scroll group shadow-sm hover:shadow-xl">
                <div class="h-48 overflow-hidden relative">
                    <img src="{{ $proyecto['imagen'] }}" alt="{{ $proyecto['titulo'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent opacity-60"></div>
                </div>
                <div class="p-5">
                    <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $proyecto['titulo'] }}</h3>
                    <p class="text-slate-500 text-sm mb-3 line-clamp-2">{{ $proyecto['desc'] }}</p>
                    <div class="inline-flex items-center gap-2 px-2 py-1 bg-emerald-100 rounded-full mb-3">
                        <i class="fas fa-chart-line text-emerald-600 text-xs"></i>
                        <span class="text-emerald-700 text-xs font-semibold">{{ $proyecto['logros'] }}</span>
                    </div>
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($proyecto['tecnologias'] as $tech)
                        <span class="px-2 py-1 bg-slate-100 rounded-md text-xs text-slate-600">{{ $tech }}</span>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ $proyecto['url'] }}" target="_blank" class="flex-1 bg-gradient-to-r from-sky-500 to-blue-600 px-3 py-2 rounded-lg text-white text-sm font-semibold text-center hover:shadow-md transition">
                            <i class="fas fa-external-link-alt mr-1"></i> Ver
                        </a>
                        <button onclick="openContactModal()" class="px-3 py-2 border border-sky-500 text-sky-600 rounded-lg text-sm font-semibold hover:bg-sky-50 transition">
                            <i class="fas fa-comment"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SECCIÓN 5: CERTIFICACIONES (Fondo Azul noche) --}}
<section id="certificaciones" class="py-20 section-dark">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="section-title-dark">Certificaciones</h2>
            <div class="w-20 h-0.5 bg-sky-400 mx-auto mt-4"></div>
            <p class="text-slate-300 mt-4">Formación continua y especialización profesional</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 max-w-6xl mx-auto">
            @foreach($certificaciones as $cert)
            <div class="card-dark rounded-xl p-4 animate-on-scroll group">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-sky-500/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition">
                        <i class="{{ $cert['icono'] }} text-sky-400 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-white text-sm mb-1">{{ $cert['nombre'] }}</h3>
                        <p class="text-xs text-slate-400 mb-2">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $cert['fecha_inicio'] }} - {{ $cert['fecha_fin'] }}
                        </p>
                        <div class="inline-flex items-center gap-1 px-2 py-1 bg-sky-500/20 rounded-full">
                            <i class="fas fa-clock text-xs text-sky-400"></i>
                            <span class="text-xs font-semibold text-sky-300">{{ $cert['horas'] }} horas</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SECCIÓN 6: EDUCACIÓN (Fondo Blanco) --}}
<section id="educacion" class="py-20 section-white">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
            <div class="card-white rounded-xl p-6 text-center animate-on-scroll shadow-sm">
                <div class="w-16 h-16 bg-sky-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-graduation-cap text-3xl text-sky-600"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Ingeniería de Sistemas</h3>
                <p class="text-slate-500 text-sm">Universidad Católica Los Ángeles de Chimbote</p>
                <p class="text-slate-400 text-xs mt-2">Título Profesional | Colegiado Habilitado</p>
            </div>
            <div class="card-white rounded-xl p-6 text-center animate-on-scroll shadow-sm">
                <div class="w-16 h-16 bg-sky-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-id-card text-3xl text-sky-600"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Colegiado CIP</h3>
                <p class="text-slate-500 text-sm">N° 388379 - Habilitado</p>
                <a href="#" class="inline-block mt-3 text-sky-600 hover:text-sky-700 text-sm font-medium">
                    <i class="fas fa-file-pdf mr-1"></i> Ver Resolución
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Modal y Footer --}}
@include('partials.modal')
@include('partials.footer')
@endsection
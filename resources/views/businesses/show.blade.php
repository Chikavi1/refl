@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Header with background image -->
    <div class="relative">
        <div class="h-48 bg-gradient-to-r from-blue-500 to-indigo-600 w-full"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">
            <div class="flex flex-col md:flex-row items-start md:items-end">
                <div class="bg-white p-2 rounded-lg shadow-lg -mb-12 md:mb-0">
                @if($business->logo)
                <div class="w-32 h-32 bg-gray-200 rounded flex items-center justify-center">
                        <img src="{{ $business->logo }}" alt="Logo" class="w-full h-full object-cover">
                    </div>
                @else
                <div class="w-32 h-32 bg-gray-200 rounded flex items-center justify-center">
                        <span class="text-gray-400 text-4xl">{{ strtoupper(substr($business->name, 0, 1)) }}</span>
                    </div>
                @endif
                </div>
                <div class="ml-0 md:ml-6 mt-12 md:mt-0 text-center md:text-left">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $business->name }}</h1>
                    <div class="flex items-center justify-center md:justify-start mt-2">
                        <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                        <span class="ml-1 text-gray-600">{{ $business->location ?? 'México' }}</span>
                    </div>

                    <!-- Social Media Links -->
                    <!-- <div class="flex space-x-4 mt-4 justify-center md:justify-start">
                        <a href="#" class="text-gray-500 hover:text-blue-600">
                            <span class="sr-only">Facebook</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-blue-400">
                            <span class="sr-only">Twitter</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-blue-700">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                    </div> -->
                </div>
            </div>



        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column -->
            <div class="lg:w-2/3">
                <!-- Overview Section -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Resumen</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">Ingresos Recurrentes</p>
                                <p class="text-2xl font-bold">${{ number_format(rand(10000, 100000), 2) }}</p>
                                <p class="text-xs text-green-600">+12% desde el mes pasado</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">Total de Empleados</p>
                                <p class="text-2xl font-bold">{{ rand(10, 500) }}</p>
                                <p class="text-xs text-green-600">+5% desde el mes pasado</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">Total de Reseñas</p>
                                <p class="text-2xl font-bold">{{ $reviewCount }}</p>
                                <p class="text-xs text-gray-500">Opiniones verificadas de afiliados</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">Calificación General</p>
                                <div class="flex items-center">
                                    <span class="text-yellow-400">
                                        @for($i = 0; $i < 5; $i++)
                                            @if($i < floor($averageRating))
                                                <svg class="w-5 h-5 inline" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 inline text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endif
                                        @endfor
                                    </span>
                                    <span class="ml-2 text-gray-700 font-medium">{{ number_format($averageRating, 1) }}</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Basado en {{ $reviewCount }} reseñas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- About Section -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">Acerca de</h2>
                         </div>
                        <p class="text-gray-600 mb-4">
                            {{ $business->description ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.' }}
                        </p>
                    </div>
                </div>

                <!-- Campaigns Section -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Campañas Activas</h2>

                        @if($campaigns->count() > 0)
                            <div class="space-y-4">
                                @foreach($campaigns as $campaign)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="text-lg font-medium text-gray-900">{{ $campaign->name }}</h3>
                                                <p class="text-sm text-gray-500 mt-1">
                                                    {{ $campaign->description }}
                                                </p>
                                                <div class="mt-2">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ ucfirst($campaign->commission_type) }}: {{ $campaign->commission_value }}%
                                                    </span>
                                                    @if($campaign->ends_at)
                                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Válido hasta: {{ $campaign->ends_at->format('d M Y') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            @auth
                                                @if(auth()->user()->role === 'user')
                                                    @if(auth()->user()->affiliates()->where('campaign_id', $campaign->id)->exists())
                                                    <span class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600">
                                                        Ya estás suscrito
                                                    </span>
                                                @else
                                                    <form action="{{ route('campaigns.subscribe', $campaign) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('POST')
                                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                            Suscribirse
                                                        </button>
                                                    </form>
                                                @endif
                                                @else
                                                    <span class="text-sm text-gray-500">
                                                        {{ auth()->user()->role === 'admin' ? 'Admin' : 'Propietario' }}
                                                    </span>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    Iniciar sesión para suscribirse
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="text-gray-500">No hay campañas activas en este momento.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">Campanas relacionadas</h2>
                                <p class="text-sm text-gray-500 mt-1">Programas activos y configurados para este negocio.</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ $business->campaigns->count() }} {{
                                    \Illuminate\Support\Str::plural('campana', $business->campaigns->count())
                                }}
                            </span>
                        </div>

                        @if($business->campaigns->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($business->campaigns as $campaign)
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="block rounded-xl border border-gray-200 bg-gray-50 p-5 transition hover:border-blue-300 hover:bg-white hover:shadow-md">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h3 class="text-base font-semibold text-gray-900">{{ $campaign->name }}</h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    {{ $campaign->description ? \Illuminate\Support\Str::limit($campaign->description, 110) : 'Sin descripcion disponible.' }}
                                                </p>
                                            </div>
                                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{
                                                $campaign->status === 'active' ? 'bg-green-100 text-green-800' :
                                                ($campaign->status === 'draft' ? 'bg-slate-100 text-slate-700' :
                                                ($campaign->status === 'paused' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700'))
                                            }}">
                                                {{ ucfirst($campaign->status) }}
                                            </span>
                                        </div>

                                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                            <div class="rounded-lg bg-white px-3 py-2 border border-gray-200">
                                                <p class="text-gray-500">Conversion</p>
                                                <p class="font-medium text-gray-900">{{ ucfirst($campaign->conversion_type) }}</p>
                                            </div>
                                            <div class="rounded-lg bg-white px-3 py-2 border border-gray-200">
                                                <p class="text-gray-500">Comision</p>
                                                <p class="font-medium text-gray-900">
                                                    {{ $campaign->commission_type === 'percentage' ? $campaign->commission_value . '%' : '$' . number_format($campaign->commission_value, 2) }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                                            <span>Cookie: {{ $campaign->cookie_duration_days }} dias</span>
                                            <span>{{ ucfirst($campaign->visibility) }}</span>
                                        </div>

                                        @if($campaign->link)
                                            <div class="mt-3 text-sm">
                                                <span class="text-gray-500">Enlace:</span>
                                                <span class="text-indigo-600 break-all">{{ $campaign->link }}</span>
                                            </div>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 py-8 text-center">
                                <p class="text-sm font-medium text-gray-700">Este negocio todavia no tiene campanas relacionadas.</p>
                                <p class="mt-1 text-sm text-gray-500">Cuando se creen campanas para este negocio apareceran aqui.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Additional Sections -->
                <div class=" gap-6 mb-6">
                    <!-- Reviews Summary -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4 mb-6">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">Reseñas</h3>
                                    <p class="mt-1 text-sm text-gray-500">Solo pueden opinar usuarios que ya tuvieron movimientos asociados a este negocio.</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-3xl font-bold text-gray-900">{{ number_format($averageRating, 1) }}</p>
                                    <p class="text-sm text-gray-500">{{ $reviewCount }} reseñas</p>
                                </div>
                            </div>

                            @if(! $reviewsEnabled)
                                <div class="mb-6 rounded-xl border border-dashed border-amber-300 bg-amber-50 px-4 py-5 text-sm text-amber-700">
                                    Las reseñas están deshabilitadas hasta que  obtengas el primer cliente.
                                </div>
                            @elseif($canLeaveReview)
                                <form method="POST" action="{{ route('businesses.reviews.store', $business) }}" class="mb-6 rounded-xl border border-gray-200 bg-gray-50 p-4">
                                    @csrf
                                    <div class="grid gap-4 md:grid-cols-[180px_1fr] md:items-start">
                                        <div>
                                            <label for="rating" class="block text-sm font-medium text-gray-700">Tu calificación</label>
                                            <select id="rating" name="rating" class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                @for($rating = 5; $rating >= 1; $rating--)
                                                    <option value="{{ $rating }}" @selected(old('rating', $userReview?->rating) == $rating)>
                                                        {{ $rating }} estrella{{ $rating > 1 ? 's' : '' }}
                                                    </option>
                                                @endfor
                                            </select>
                                            @error('rating')
                                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="comment" class="block text-sm font-medium text-gray-700">Comentario</label>
                                            <textarea id="comment" name="comment" rows="4" class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Comparte tu experiencia con este negocio...">{{ old('comment', $userReview?->comment) }}</textarea>
                                            @error('comment')
                                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <p class="text-xs text-gray-500">
                                            {{ $userReview ? 'Ya dejaste una reseña. Si quieres, puedes actualizarla.' : 'Tu reseña quedará asociada a tu cuenta.' }}
                                        </p>
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                                            {{ $userReview ? 'Actualizar reseña' : 'Publicar reseña' }}
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="mb-6 rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 py-5 text-sm text-gray-600">
                                    Necesitas tener al menos un movimiento registrado con este negocio para poder dejar una reseña.
                                </div>
                            @endif

                            <div class="space-y-4">
                                @forelse($reviews as $review)
                                    <article class="rounded-xl border border-gray-200 p-4">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $review->user->name }}</p>
                                                <p class="mt-1 text-xs text-gray-500">{{ $review->created_at?->diffForHumans() }}</p>
                                            </div>
                                            <div class="flex items-center gap-1 text-yellow-400">
                                                @for($i = 0; $i < 5; $i++)
                                                    <svg class="h-4 w-4 {{ $i < $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>

                                        <p class="mt-3 text-sm leading-6 text-gray-600">
                                            {{ $review->comment ?: 'Sin comentario adicional.' }}
                                        </p>
                                    </article>
                                @empty
                                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 py-8 text-center text-sm text-gray-500">
                                        Aún no hay reseñas para este negocio.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->

                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="lg:w-1/3 space-y-6">
                <!-- Organization Status -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6">
                         @if($business->affiliates->count() > 0)
                                @foreach($business->affiliates as $affiliate)
                                <div class="    transition-shadow duration-200">
                                    <div class="flex justify-between items-start mb-4">
                                        <h3 class="text-lg font-medium text-gray-900">Afiliado #{{ $loop->iteration }}</h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $affiliate->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $affiliate->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <span class="text-sm font-medium text-gray-500 w-24">Código:</span>
                                            <div class="flex-1 flex items-center">
                                                <span id="code-{{ $affiliate->id }}" class="font-mono text-sm bg-gray-50 p-2 rounded border border-gray-200 flex-1">
                                                    {{ $affiliate->code }}
                                                </span>
                                                <button onclick="copyToClipboard('code-{{ $affiliate->id }}')"
                                                        class="ml-2 p-1.5 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100"
                                                        title="Copiar código">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex items-center">
                                            <span class="text-sm font-medium text-gray-500 w-24">Comisión:</span>
                                            <span class="text-sm text-gray-900">
                                                {{ $affiliate->commission_type === 'percentage' ? $affiliate->commission_value . '%' : '$' . number_format($affiliate->commission_value, 2) }}
                                            </span>
                                        </div>

                                        @php
                                            $affiliateLink = route('affiliate.redirect', ['code' => $affiliate->code]);
                                        @endphp
                                        <div class="mt-4 pt-3 border-t border-gray-100">
                                            <div class="text-xs text-gray-500 mb-1">Enlace de afiliado:</div>
                                            <div class="flex items-center">
                                                <input type="text"
                                                       id="link-{{ $affiliate->id }}"
                                                       value="{{ $affiliateLink }}"
                                                       readonly
                                                       class="flex-1 text-xs p-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                <button data-copy-target="link-{{ $affiliate->id }}"
                                                        class="copy-button bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-r-md flex items-center justify-center"
                                                        title="Copiar enlace"
                                                        type="button"
                                                        data-clipboard-target="link-{{ $affiliate->id }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                 @endforeach
                            </div>

                            <!-- Toast Notification -->
                            <div id="toast" class="fixed bottom-4 right-4 hidden items-center w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow-lg border border-gray-200" role="alert">
                                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                                    </svg>
                                    <span class="sr-only">Check icon</span>
                                </div>
                                <div id="toast-message" class="ms-3 text-sm font-normal">¡Enlace copiado al portapapeles!</div>
                                <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#toast" aria-label="Close">
                                    <span class="sr-only">Cerrar</span>
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                    </svg>
                                </button>
                            </div>

                            @push('scripts')
                            <script>
                                // Make functions globally available
                                window.copyToClipboard = async function(elementId, button = null) {
                                    if (!button && event) {
                                        button = event.currentTarget;
                                    }

                                    try {
                                        const element = document.getElementById(elementId);
                                        if (!element) {
                                            console.error('Elemento no encontrado:', elementId);
                                            showToast('Error: No se pudo copiar el enlace');
                                            return;
                                        }

                                        const textToCopy = element.value || element.textContent.trim();

                                        // Create a temporary textarea element
                                        const textArea = document.createElement('textarea');
                                        textArea.value = textToCopy;
                                        textArea.style.position = 'fixed';
                                        textArea.style.opacity = '0';
                                        document.body.appendChild(textArea);
                                        textArea.select();

                                        try {
                                            // Try the modern clipboard API first
                                            if (navigator.clipboard) {
                                                await navigator.clipboard.writeText(textToCopy);
                                            } else {
                                                // Fallback for older browsers
                                                const success = document.execCommand('copy');
                                                if (!success) throw new Error('Fallback copy failed');
                                            }

                                            // Update button state if button exists
                                            if (button) {
                                                const originalHTML = button.innerHTML;
                                                const originalTitle = button.title;

                                                button.innerHTML = `
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                `;
                                                button.title = '¡Copiado!';
                                                button.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                                                button.classList.add('bg-green-500', 'hover:bg-green-600');

                                                // Revert button after 2 seconds
                                                setTimeout(() => {
                                                    button.innerHTML = originalHTML;
                                                    button.title = originalTitle;
                                                    button.classList.remove('bg-green-500', 'hover:bg-green-600');
                                                    button.classList.add('bg-blue-500', 'hover:bg-blue-600');
                                                }, 2000);
                                            }

                                            // Show success toast
                                            showToast('¡Enlace copiado al portapapeles!');
                                        } finally {
                                            // Clean up
                                            document.body.removeChild(textArea);
                                        }
                                    } catch (err) {
                                        console.error('Error al copiar al portapapeles:', err);
                                        showToast('Error al copiar. Por favor, copia manualmente el enlace.');
                                    }
                                };

                                // Show toast function
                                function showToast(message) {
                                    const toast = document.getElementById('toast');
                                    const toastMessage = document.getElementById('toast-message');

                                    toastMessage.textContent = message;
                                    toast.classList.remove('hidden', 'opacity-0');
                                    toast.classList.add('flex', 'opacity-100');

                                    // Auto hide after 3 seconds
                                    setTimeout(() => {
                                        toast.classList.add('opacity-0');
                                        setTimeout(() => {
                                            toast.classList.add('hidden');
                                        }, 300);
                                    }, 3000);
                                }

                                // Close button functionality
                                document.addEventListener('DOMContentLoaded', function() {
                                    // Initialize close button for toast
                                    document.querySelectorAll('[data-dismiss-target]').forEach(button => {
                                        button.addEventListener('click', function() {
                                            const target = document.querySelector(this.getAttribute('data-dismiss-target'));
                                            if (target) {
                                                target.classList.add('opacity-0');
                                                setTimeout(() => {
                                                    target.classList.add('hidden');
                                                }, 300);
                                            }
                                        });
                                    });

                                    // Handle copy button clicks
                                    document.addEventListener('click', function(e) {
                                        const button = e.target.closest('[data-copy-target]');
                                        if (!button) return;

                                        e.preventDefault();
                                        const targetId = button.getAttribute('data-copy-target');
                                        copyToClipboard(targetId, button);
                                    });
                                });
                            </script>
                            @endpush
                        @else
                            <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 text-center">
                                <p class="text-gray-500">No hay afiliados registrados para este negocio.</p>
                            </div>
                        @endif
                    </div>
                </div>



                <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Actividad Reciente</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-2 rounded-full">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Nuevo empleado agregado</p>
                                        <p class="text-sm text-gray-500">Hace 2 horas</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-green-100 p-2 rounded-full">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Perfil actualizado</p>
                                        <p class="text-sm text-gray-500">Ayer</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-purple-100 p-2 rounded-full">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Nueva vista de perfil</p>
                                        <p class="text-sm text-gray-500">Hace 3 días</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>




            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6">

    </div>
</div>

<script>
    async function copyToClipboard(text) {
    try {
        if (navigator.clipboard && location.protocol === 'https:') {
            navigator.clipboard.writeText(text);
            return true;
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        textarea.setSelectionRange(0, 99999);
        const success = document.execCommand('copy');
        document.body.removeChild(textarea);
        return success;
    } catch (e) {
        console.error(e);
        return false;
    }
}

    document.addEventListener('click', async function(e) {
        const button = e.target.closest('[data-copy-target]');
        if (!button) return;

        e.preventDefault();
        const targetId = button.getAttribute('data-copy-target');
        const input = document.getElementById(targetId);

        if (input) {
            // Save original button content
            const originalHTML = button.innerHTML;
            const originalTitle = button.title;

            // Copy to clipboard
            const success = await copyToClipboard(input.value);

            if (success) {
                // Update button to show success state
                button.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                `;
                button.title = '¡Copiado!';
                button.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                button.classList.add('bg-green-500', 'hover:bg-green-600');

                // Revert button after 2 seconds
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.title = originalTitle;
                    button.classList.remove('bg-green-500', 'hover:bg-green-600');
                    button.classList.add('bg-blue-500', 'hover:bg-blue-600');
                }, 2000);

                // Show toast notification if available
                if (window.showToast) {
                    showToast('¡Enlace copiado al portapapeles!');
                } else {
                    alert('¡Enlace copiado!');
                }
            } else {
                alert('No se pudo copiar el enlace. Por favor, inténtalo de nuevo.');
            }
        }
    });
</script>
@endsection

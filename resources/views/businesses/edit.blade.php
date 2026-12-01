@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Editar Negocio</h1>
        <p class="text-gray-600">Actualice la información del negocio</p>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <form action="{{ route('businesses.update', $business) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="px-4 py-5 sm:p-6">
                <div class="space-y-6">
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Negocio</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $business->name) }}" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('description', $business->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Commission Value -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="commission_value" class="block text-sm font-medium text-gray-700">Valor de Comisión</label>
                            <input type="number" step="0.01" name="commission_value" id="commission_value"
                                value="{{ old('commission_value', $business->commission_value) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            @error('commission_value')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Commission Type -->
                        <div>
                            <label for="commission_type" class="block text-sm font-medium text-gray-700">Tipo de Comisión</label>
                            <select id="commission_type" name="commission_type" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="percentage" {{ old('commission_type', $business->commission_type) === 'percentage' ? 'selected' : '' }}>Porcentaje (%)</option>
                                <option value="fixed" {{ old('commission_type', $business->commission_type) === 'fixed' ? 'selected' : '' }}>Monto Fijo ($)</option>
                            </select>
                            @error('commission_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div>
                        <label for="payment_info" class="block text-sm font-medium text-gray-700">Información de Pago</label>
                        <input type="text" name="payment_info" id="payment_info"
                            value="{{ old('payment_info', $business->payment_info) }}" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="Ej: Transferencia, PayPal, etc.">
                        @error('payment_info')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logo -->
                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700">URL del Logo</label>
                        <input type="url" name="logo" id="logo"
                            value="{{ old('logo', $business->logo) }}"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="https://example.com/logo.png">
                        @error('logo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div>
                        <label for="cover_image" class="block text-sm font-medium text-gray-700">URL de la Imagen de Portada</label>
                        <input type="url" name="cover_image" id="cover_image"
                            value="{{ old('cover_image', $business->cover_image) }}"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="https://example.com/cover.jpg">
                        @error('cover_image')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Owner Selection -->
                    <div>
                        <label for="owner_user_id" class="block text-sm font-medium text-gray-700">Propietario</label>
                        @if(auth()->user()->role === 'admin')
                            <select id="owner_user_id" name="owner_user_id" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (old('owner_user_id', $business->owner_user_id) == $user->id) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="hidden" name="owner_user_id" value="{{ auth()->id() }}">
                            <div class="mt-1 block w-full px-3 py-2 bg-gray-50 text-gray-700 rounded-md border border-gray-300">
                                {{ auth()->user()->name }} ({{ auth()->user()->email }})
                            </div>
                        @endif
                        @error('owner_user_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="is_active" name="is_active" type="checkbox" value="1"
                                {{ old('is_active', $business->is_active) ? 'checked' : '' }}
                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="font-medium text-gray-700">Activo</label>
                            <p class="text-gray-500">El negocio estará disponible para operaciones.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <a href="{{ route('businesses.show', $business) }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                    Cancelar
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Actualizar Negocio
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Form -->
    <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="sm:flex sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Zona de peligro</h3>
                    <div class="mt-2 max-w-xl text-sm text-gray-500">
                        <p>Eliminar este negocio es una acción permanente. Todos los datos asociados serán eliminados.</p>
                    </div>
                </div>
                <div class="mt-5 sm:mt-0 sm:ml-6
                    <form action="{{ route('businesses.destroy', $business) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 border border-transparent font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm"
                            onclick="return confirm('¿Está seguro de que desea eliminar este negocio? Esta acción no se puede deshacer.')">
                            Eliminar Negocio
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

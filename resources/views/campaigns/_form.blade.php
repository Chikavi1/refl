@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Información Básica -->
    <div class="col-span-2">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Información Básica</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            @php
                $isAdmin = Auth::user()->isAdmin();
                $firstBusiness = $businesses->first();
                $currentBusinessId = old('business_id', isset($campaign) ? $campaign->business_id : ($firstBusiness->id ?? null));
            @endphp

            @if($isAdmin)
                <div class="mb-4">
                    <label for="business_id" class="block text-sm font-medium text-gray-700">Negocio</label>
                    <select name="business_id" id="business_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @if($businesses->isEmpty())
                            <option value="">No hay negocios registrados</option>
                        @endif
                        @foreach($businesses as $business)
                            <option value="{{ $business->id }}" {{ $currentBusinessId == $business->id ? 'selected' : '' }}>
                                {{ $business->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('business_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @else

                <input type="hidden" name="business_id" value="{{ Auth()->user()->id }}">

            @endif




            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nombre de la Campaña</label>
                <input type="text" name="name" id="name" value="{{ old('name', $campaign->name ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
                <textarea name="description" id="description" rows="3"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $campaign->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="link" class="block text-sm font-medium text-gray-700">Enlace de la Campaña</label>
                <input type="url" name="link" id="link" value="{{ old('link', $campaign->link ?? '') }}"
                    placeholder="https://tu-dominio.com/oferta"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="starts_at" class="block text-sm font-medium text-gray-700">Fecha de Inicio</label>
                    <input type="datetime-local" name="starts_at" id="starts_at"
                        value="{{ old('starts_at', isset($campaign->starts_at) ? $campaign->starts_at->format('Y-m-d\TH:i') : '') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('starts_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ends_at" class="block text-sm font-medium text-gray-700">Fecha de Finalización
                        (Opcional)</label>
                    <input type="datetime-local" name="ends_at" id="ends_at"
                        value="{{ old('ends_at', isset($campaign->ends_at) ? $campaign->ends_at->format('Y-m-d\TH:i') : '') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('ends_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
                <select name="status" id="status"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ (isset($campaign) && $campaign->status == $status) || old('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Configuración de Comisiones -->
    <div>
        <h3 class="text-lg font-medium text-gray-900 mb-4">Configuración de Comisiones</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="mb-4">
                <label for="conversion_type" class="block text-sm font-medium text-gray-700">Tipo de Conversión</label>
                <select name="conversion_type" id="conversion_type"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($conversionTypes as $type)
                        <option value="{{ $type }}" {{ (isset($campaign) && $campaign->conversion_type == $type) || old('conversion_type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('conversion_type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="commission_type" class="block text-sm font-medium text-gray-700">Tipo de
                        Comisión</label>
                    <select name="commission_type" id="commission_type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($commissionTypes as $type)
                            <option value="{{ $type }}" {{ (isset($campaign) && $campaign->commission_type == $type) || old('commission_type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('commission_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="commission_value" class="block text-sm font-medium text-gray-700">
                        Valor de Comisión
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="number" name="commission_value" id="commission_value" step="0.01" min="0"
                            value="{{ old('commission_value', $campaign->commission_value ?? '') }}"
                            class="block w-full pr-12 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm" id="commission-symbol">
                                {{ (isset($campaign) && $campaign->commission_type == 'percentage') || old('commission_type', 'percentage') == 'percentage' ? '%' : '$' }}
                            </span>
                        </div>
                    </div>
                    @error('commission_value')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="commission_scope" class="block text-sm font-medium text-gray-700">Alcance de la
                    Comisión</label>
                <select name="commission_scope" id="commission_scope"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($commissionScopes as $scope)
                        <option value="{{ $scope }}" {{ (isset($campaign) && $campaign->commission_scope == $scope) || old('commission_scope', 'first_payment') == $scope ? 'selected' : '' }}>
                            {{ str_replace('_', ' ', ucfirst($scope)) }}
                        </option>
                    @endforeach
                </select>
                @error('commission_scope')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="commission-duration-container"
                class="mb-4 {{ (!isset($campaign) || $campaign->commission_scope != 'recurring') && old('commission_scope') != 'recurring' ? 'hidden' : '' }}">
                <label for="commission_duration_months" class="block text-sm font-medium text-gray-700">
                    Duración de la Comisión (meses)
                </label>
                <input type="number" name="commission_duration_months" id="commission_duration_months" min="1"
                    value="{{ old('commission_duration_months', $campaign->commission_duration_months ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('commission_duration_months')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Configuración Avanzada -->
    <div>
        <h3 class="text-lg font-medium text-gray-900 mb-4">Configuración Avanzada</h3>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="mb-4">
                <label for="cookie_duration_days" class="block text-sm font-medium text-gray-700">
                    Duración de la Cookie (días)
                </label>
                <input type="number" name="cookie_duration_days" id="cookie_duration_days" min="1"
                    value="{{ old('cookie_duration_days', $campaign->cookie_duration_days ?? '30') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('cookie_duration_days')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="attribution_model" class="block text-sm font-medium text-gray-700">
                    Modelo de Atribución
                </label>
                <select name="attribution_model" id="attribution_model"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($attributionModels as $model)
                        <option value="{{ $model }}" {{ (isset($campaign) && $campaign->attribution_model == $model) || old('attribution_model', 'last_click') == $model ? 'selected' : '' }}>
                            {{ str_replace('_', ' ', ucfirst($model)) }}
                        </option>
                    @endforeach
                </select>
                @error('attribution_model')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="visibility" class="block text-sm font-medium text-gray-700">
                    Visibilidad
                </label>
                <select name="visibility" id="visibility"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($visibilities as $visibility)
                        <option value="{{ $visibility }}" {{ (isset($campaign) && $campaign->visibility == $visibility) || old('visibility', 'public') == $visibility ? 'selected' : '' }}>
                            {{ ucfirst($visibility) }}
                        </option>
                    @endforeach
                </select>
                @error('visibility')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="approval_required" id="approval_required" {{ (isset($campaign) && $campaign->approval_required) || old('approval_required') ? 'checked' : '' }}
                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                <label for="approval_required" class="ml-2 block text-sm text-gray-900">
                    Requiere aprobación para afiliados
                </label>
                @error('approval_required')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

<!-- Botones de acción -->
<div class="mt-6 flex justify-end space-x-4">
    <a href="{{ route('campaigns.index') }}"
        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Cancelar
    </a>
    <button type="submit"
        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        {{ isset($campaign) ? 'Actualizar' : 'Crear' }} Campaña
    </button>
</div>

@push('scripts')
    <script>
        // Actualizar símbolo de comisión al cambiar el tipo
        document.getElementById('commission_type').addEventListener('change', function () {
            const symbol = this.value === 'percentage' ? '%' : '$';
            document.getElementById('commission-symbol').textContent = symbol;
        });

        // Mostrar/ocultar duración de comisión según el alcance
        document.getElementById('commission_scope').addEventListener('change', function () {
            const durationContainer = document.getElementById('commission-duration-container');
            if (this.value === 'recurring') {
                durationContainer.classList.remove('hidden');
            } else {
                durationContainer.classList.add('hidden');
            }
        });
    </script>
@endpush

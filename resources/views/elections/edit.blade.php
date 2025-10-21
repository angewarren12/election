@extends('layouts.dashboard-v2')

@section('title', 'Modifier ' . $election->name)

@section('content')

    <!-- Contenu principal -->
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="px-4 sm:px-6 lg:px-8 py-4 sm:py-6 sm:px-0">
            <div class="flex flex-col sm:flex-row justify-between gap-2 sm:gap-0 items-center">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Modifier l'Élection</h2>
                    <p class="mt-2 text-gray-600">{{ $election->name }}</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('elections.show', $election) }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-1 sm:py-2 px-3 sm:px-4 rounded">
                        <i class="fas fa-eye mr-1 sm:mr-2"></i>Voir
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elections.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-1 sm:py-2 px-3 sm:px-4 rounded">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux élections
                        </a>
                    @else
                        <a href="{{ route('dashboard.v2') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-1 sm:py-2 px-3 sm:px-4 rounded">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour au dashboard
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-3 sm:p-4 sm:p-6">
                <form method="POST" action="{{ route('elections.update', $election) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                        <!-- Nom de l'élection -->
                        <div>
                            <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700">Nom de l'élection *</label>
                            <input type="text" name="name" id="name" required 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                   value="{{ old('name', $election->name) }}" placeholder="Ex: Élection Présidentielle 2025">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Type d'élection -->
                        <div>
                            <label for="election_type_id" class="block text-xs sm:text-sm font-medium text-gray-700">Type d'élection *</label>
                            <select name="election_type_id" id="election_type_id" required 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('election_type_id') border-red-500 @enderror">
                                <option value="">Sélectionner un type d'élection</option>
                                @foreach($electionTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('election_type_id', $election->election_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('election_type_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                            <div>
                                <label for="start_date" class="block text-xs sm:text-sm font-medium text-gray-700">Date de début *</label>
                                <input type="date" name="start_date" id="start_date" required 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('start_date') border-red-500 @enderror"
                                       value="{{ old('start_date', $election->start_date->format('Y-m-d')) }}">
                                @error('start_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-xs sm:text-sm font-medium text-gray-700">Date de fin *</label>
                                <input type="date" name="end_date" id="end_date" required 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('end_date') border-red-500 @enderror"
                                       value="{{ old('end_date', $election->end_date->format('Y-m-d')) }}">
                                @error('end_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Statut -->
                        <div>
                            <label for="status" class="block text-xs sm:text-sm font-medium text-gray-700">Statut *</label>
                            <select name="status" id="status" required 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                                <option value="draft" {{ old('status', $election->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="active" {{ old('status', $election->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ old('status', $election->status) == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="archived" {{ old('status', $election->status) == 'archived' ? 'selected' : '' }}>Archivée</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-xs sm:text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4" 
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                      placeholder="Description de l'élection...">{{ old('description', $election->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Statut actif -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $election->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Élection active
                            </label>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('elections.show', $election) }}" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-1 sm:py-2 px-3 sm:px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 sm:py-2 px-3 sm:px-4 rounded">
                            <i class="fas fa-save mr-1 sm:mr-2"></i>Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Information -->
        <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-3 sm:p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-xs sm:text-sm font-medium text-yellow-800">Attention</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>La modification du statut d'une élection peut affecter les données associées. Soyez prudent lors des changements.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Validation des dates
    document.getElementById('start_date').addEventListener('change', function() {
        const startDate = this.value;
        const endDateInput = document.getElementById('end_date');
        
        if (startDate) {
            endDateInput.min = startDate;
            if (endDateInput.value && endDateInput.value <= startDate) {
                endDateInput.value = '';
            }
        }
    });
</script>
@endpush



    <script>
        // Validation des dates
        document.getElementById('start_date').addEventListener('change', function() {
            const startDate = this.value;
            const endDateInput = document.getElementById('end_date');
            
            if (startDate) {
                endDateInput.min = startDate;
                if (endDateInput.value && endDateInput.value <= startDate) {
                    endDateInput.value = '';
                }
            }
        });
    </script>
</body>
</html>



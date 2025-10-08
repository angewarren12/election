@extends('layouts.dashboard-v2')

@section('title', 'Demander une tendance')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="metro-card">
                <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-6 rounded-t-xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center mb-4 lg:mb-0">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-chart-line text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white mb-2">Demander une tendance</h1>
                                <p class="text-orange-100">Envoyer une demande de tendance aux superviseurs</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('trends.admin.index') }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour aux tendances
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages de succès/erreur -->
        @if(session('success'))
        <div class="mb-6">
            <div class="metro-card bg-green-50 border-l-4 border-green-400">
                <div class="px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-3"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6">
            <div class="metro-card bg-red-50 border-l-4 border-red-400">
                <div class="px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <p class="text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Formulaire -->
        <div class="metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-orange-50 to-red-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-edit text-orange-600 mr-3"></i>
                    Informations de la demande
                </h2>
            </div>

            <form action="{{ route('trends.admin.store') }}" method="POST" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Date cible -->
                    <div>
                        <label for="target_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar text-orange-600 mr-2"></i>Date de la tendance *
                        </label>
                        <input type="date" 
                               id="target_date" 
                               name="target_date" 
                               value="{{ old('target_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors duration-200 @error('target_date') border-red-500 @enderror"
                               required>
                        @error('target_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Heure cible -->
                    <div>
                        <label for="target_hour" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-clock text-orange-600 mr-2"></i>Heure de la tendance *
                        </label>
                        <input type="time" 
                               id="target_hour" 
                               name="target_hour" 
                               value="{{ old('target_hour') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors duration-200 @error('target_hour') border-red-500 @enderror"
                               required>
                        @error('target_hour')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left text-orange-600 mr-2"></i>Description (optionnel)
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                                  placeholder="Ajoutez des notes ou instructions pour cette demande de tendance...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Note d'information -->
                <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-xl">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Information</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>Cette demande sera envoyée à tous les superviseurs de lieux de vote.</p>
                                <p class="mt-1">Ils recevront une notification urgente 5 minutes avant l'heure indiquée.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('trends.admin.index') }}" 
                       class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white rounded-xl font-medium transition-all duration-200 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard-v2')

@section('title', 'Saisie des résultats - ' . $election->name)

@push('styles')
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Optimisations mobile */
    @media (max-width: 640px) {
        .container {
            padding: 1rem;
        }
        
        .text-2xl {
            font-size: 1.5rem;
        }
        
        .text-xl {
            font-size: 1.25rem;
        }
        
        .p-6 {
            padding: 1rem;
        }
        
        .mb-8 {
            margin-bottom: 1.5rem;
        }
    }
    
    /* Amélioration des focus states pour mobile */
    input:focus, button:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Animation fluide pour les transitions */
    * {
        transition: all 0.2s ease-in-out;
    }
    
    /* Animations améliorées */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    /* Classes d'animation */
    .animate-slide-in {
        animation: slideInUp 0.5s ease-out;
    }
    
    .animate-pulse-btn {
        animation: pulse 2s infinite;
    }
    
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
    
    /* Amélioration des hover states */
    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    input:focus {
        transform: scale(1.02);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Loading states */
    .loading {
        position: relative;
        overflow: hidden;
    }
    
    .loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { left: -100%; }
        100% { left: 100%; }
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-green-500 rounded-xl p-3 mr-4">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Saisie des résultats</h1>
                        <p class="text-gray-600">{{ $election->name }}</p>
                        <p class="text-sm text-gray-500">{{ $votingOffice->name ?? 'Bureau de vote' }}</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('elections.voting-offices', $election) }}" 
                       class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux bureaux
                    </a>
                    <a href="{{ route('elections.office-results', [$election, $votingOffice]) }}" 
                       class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                        <i class="fas fa-chart-bar mr-2"></i>Voir les résultats
                    </a>
                </div>
            </div>
        </div>

        <!-- Informations du bureau de vote -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 animate-slide-in">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-building text-blue-600 mr-3"></i>
                Informations du bureau de vote
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center p-4 bg-blue-50 rounded-xl">
                    <div class="bg-blue-500 rounded-lg p-3 mr-4">
                        <i class="fas fa-vote-yea text-white"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Bureau de vote</p>
                        <p class="font-semibold text-gray-900">{{ $votingOffice->name ?? 'Non défini' }}</p>
                    </div>
                </div>
                <div class="flex items-center p-4 bg-green-50 rounded-xl">
                    <div class="bg-green-500 rounded-lg p-3 mr-4">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Lieu de vote</p>
                        <p class="font-semibold text-gray-900">{{ $votingOffice->votingPlace->name ?? 'Non défini' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 animate-slide-in">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-chart-pie text-purple-600 mr-3"></i>
                Statistiques générales
            </h2>
            
            <form id="generalStatsForm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <!-- Nombre d'inscrits (readonly) -->
                    <div>
                        <label for="registered_voters" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-users text-blue-500 mr-1"></i>
                            Nombre d'inscrits
                            <span class="text-xs text-gray-500 ml-1">(Fixe)</span>
                        </label>
                        <input type="number" id="registered_voters" name="registered_voters" readonly
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl bg-gray-100 text-gray-700 cursor-not-allowed focus:outline-none"
                               value="{{ $votingOffice->registered_voters ?? 0 }}">
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Valeur fixe du bureau
                        </p>
                    </div>
                    
                    <!-- Nombre de votants (à saisir) -->
                    <div>
                        <label for="total_voters" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-vote-yea text-green-500 mr-1"></i>
                            Nombre de votants *
                        </label>
                        <input type="number" id="total_voters" name="total_voters" required min="0"
                               max="{{ $votingOffice->registered_voters ?? 999999 }}"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent focus:outline-none"
                               placeholder="Ex: 320"
                               value="{{ $generalStats['total_voters'] ?? '' }}">
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Max: {{ $votingOffice->registered_voters ?? 0 }}
                        </p>
                    </div>
                    
                    <!-- Bulletins blancs (à saisir) -->
                    <div>
                        <label for="blank_votes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-square text-gray-400 mr-1"></i>
                            Bulletins blancs *
                        </label>
                        <input type="number" id="blank_votes" name="blank_votes" required min="0"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-500 focus:border-transparent focus:outline-none"
                               placeholder="Ex: 30"
                               value="{{ $generalStats['blank_votes'] ?? '' }}">
                    </div>
                    
                    <!-- Bulletins nuls (à saisir) -->
                    <div>
                        <label for="invalid_votes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-times-circle text-red-500 mr-1"></i>
                            Bulletins nuls *
                        </label>
                        <input type="number" id="invalid_votes" name="invalid_votes" required min="0"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent focus:outline-none"
                               placeholder="Ex: 50"
                               value="{{ $generalStats['total_invalid_votes'] ?? '' }}">
                    </div>
                </div>
                
                <!-- Suffrages exprimés (calculé automatiquement) -->
                <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 rounded-xl border-2 border-green-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-green-500 rounded-lg p-3 mr-4">
                                <i class="fas fa-calculator text-white text-xl"></i>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Suffrages exprimés (Calculé)
                                </label>
                                <p class="text-xs text-gray-600">
                                    Votants - (Blancs + Nuls)
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold text-green-600" id="valid_votes_display">0</p>
                            <input type="hidden" id="valid_votes" name="valid_votes" value="0">
                        </div>
                    </div>
                </div>
                
                <!-- Validation de cohérence -->
                <div id="coherenceValidation" class="mt-4 p-4 rounded-xl hidden">
                    <div class="flex items-center">
                        <i id="coherenceIcon" class="fas fa-check-circle text-2xl mr-3"></i>
                        <div>
                            <h4 id="coherenceTitle" class="font-semibold text-lg"></h4>
                            <p id="coherenceMessage" class="text-sm"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="mt-6 flex flex-col sm:flex-row justify-end gap-3 sm:gap-4">
                    <button type="button" id="resetGeneralStatsBtn" 
                            class="w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-undo mr-2"></i>
                        <span class="text-sm sm:text-base">Réinitialiser</span>
                    </button>
                    
                    <button type="button" id="recalculateBtn" 
                            class="w-full sm:w-auto px-3 sm:px-4 py-2 sm:py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-calculator mr-2"></i>
                        <span class="text-sm sm:text-base">Recalculer</span>
                    </button>
                    
                    <button type="button" id="saveGeneralStatsBtn" 
                            class="w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>
                        @if($generalStats)
                            Mettre à jour les statistiques générales
                        @else
                            Enregistrer les statistiques générales
                        @endif
                    </button>
                </div>
            </form>
        </div>

        <!-- Carte d'informations des statistiques générales -->
        @if($generalStats)
        <div id="generalStatsInfoCard" class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex items-center mb-4">
                <div class="bg-blue-500 rounded-lg p-3 mr-4">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Statistiques générales enregistrées</h3>
                    <p class="text-sm text-gray-600">Données actuellement sauvegardées pour ce bureau de vote</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-users text-blue-600 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Inscrits</span>
                    </div>
                    <p class="text-2xl font-bold text-blue-900">{{ $generalStats['total_registered_voters'] ?? 'N/A' }}</p>
                </div>
                
                <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-vote-yea text-green-600 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Votants</span>
                    </div>
                    <p class="text-2xl font-bold text-green-900">{{ $generalStats['total_voters'] ?? 'N/A' }}</p>
                </div>
                
                <div class="bg-red-50 p-4 rounded-xl border border-red-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-times-circle text-red-600 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Bulletins nuls</span>
                    </div>
                    <p class="text-2xl font-bold text-red-900">{{ $generalStats['total_invalid_votes'] ?? 'N/A' }}</p>
                </div>
                
                <div class="bg-green-50 p-4 rounded-xl border border-green-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Suffrages exprimés</span>
                    </div>
                    <p class="text-2xl font-bold text-green-900">{{ $generalStats['total_valid_votes'] ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-clock mr-2"></i>
                        <span>Dernière mise à jour : {{ $results->count() > 0 && $results->first()->updated_at ? $results->first()->updated_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="font-medium">Statistiques validées</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Message d'information pour les candidats -->
        <div id="candidateSectionInfo" class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6 animate-slide-in">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-600 text-2xl mr-4"></i>
                <div>
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">📊 Étape suivante : Résultats par candidat</h3>
                    <p class="text-blue-800">
                        Pour accéder à la saisie des résultats par candidat, vous devez d'abord :
                    </p>
                    <ul class="list-disc list-inside text-blue-700 mt-2 space-y-1">
                        <li>✅ Remplir tous les champs des statistiques générales</li>
                        <li>✅ Vérifier que les données sont cohérentes</li>
                        <li>✅ Enregistrer les statistiques générales</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Résultats par candidat -->
        <div id="candidateResultsSection" class="bg-white rounded-2xl shadow-xl p-6 hidden animate-slide-in">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-user-friends text-purple-600 mr-3"></i>
                Résultats par candidat
            </h2>
            
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    <div>
                        <p class="font-medium text-blue-900">Saisie manuelle des voix</p>
                        <p class="text-sm text-blue-700">Saisissez le nombre de voix obtenues par chaque candidat. Les pourcentages seront calculés automatiquement.</p>
                    </div>
                </div>
            </div>
            
            <form id="candidateResultsForm">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    @foreach($candidates as $candidate)
                    <div class="bg-gray-50 rounded-xl p-6 border-2 border-gray-200 hover:border-purple-300 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                    C{{ $loop->iteration }}
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $candidate->first_name }} {{ $candidate->last_name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $candidate->party ?? 'Indépendant' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm text-gray-500">Candidat #{{ $loop->iteration }}</span>
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ $loop->iteration }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Nombre de voix -->
                            <div>
                                <label for="votes_{{ $candidate->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre de voix obtenues *
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           id="votes_{{ $candidate->id }}" 
                                           name="candidates[{{ $loop->index }}][votes_received]" 
                                           data-candidate-id="{{ $candidate->id }}"
                                           required min="0"
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 candidate-votes text-lg font-semibold transition-all duration-200"
                                           placeholder="Ex: 150"
                                           value="{{ $candidateVotes[$candidate->id] ?? '' }}">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <i class="fas fa-hashtag text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pourcentage -->
                            <div class="bg-purple-50 p-4 rounded-xl border border-purple-200">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700">% Pourcentage</span>
                                    <span id="percentage_{{ $candidate->id }}" class="text-2xl font-bold text-purple-900">0.00%</span>
                                </div>
                                <p class="text-xs text-gray-600 mt-1">des suffrages exprimés</p>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">Progression</span>
                                    <span id="progress_text_{{ $candidate->id }}" class="text-sm font-medium text-gray-600">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div id="progress_bar_{{ $candidate->id }}" class="bg-purple-500 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Résumé des voix -->
                <div class="bg-gray-50 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-calculator text-blue-600 mr-2"></i>
                        Résumé des voix
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Total attribué</span>
                                <span id="totalVotesAttributed" class="text-xl font-bold text-blue-600">0</span>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Suffrages exprimés</span>
                                <span id="validVotesDisplay" class="text-xl font-bold text-green-600">0</span>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Différence</span>
                                <span id="votesDifference" class="text-xl font-bold text-green-600">0</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Validation -->
                <div id="validationAlert" class="hidden mb-6">
                    <div id="votesValidation" class="hidden p-4 rounded-xl border-2 border-yellow-300 bg-yellow-50">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                            <div>
                                <p class="font-medium text-yellow-800">Attention</p>
                                <p id="votesValidationText" class="text-sm text-yellow-700"></p>
                            </div>
                        </div>
                    </div>
                    <div id="votesSuccess" class="hidden p-4 rounded-xl border-2 border-green-300 bg-green-50">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-3"></i>
                            <div>
                                <p class="font-medium text-green-800">Parfait</p>
                                <p class="text-sm text-green-700">Le total des voix correspond aux suffrages exprimés</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upload du PV photo -->
                <div class="mb-6">
                    <div class="metro-card">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-file-upload text-blue-600 mr-3"></i>
                                Fichier de délibération (PV) <span class="text-sm font-normal text-gray-500 ml-2">(optionnel)</span>
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <!-- Zone d'upload -->
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors duration-200" 
                                     id="uploadZone">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-cloud-upload-alt text-blue-600 text-2xl"></i>
                                        </div>
                                        <h4 class="text-lg font-medium text-gray-900 mb-2">Glissez-déposez votre fichier ici</h4>
                                        <p class="text-gray-500 mb-4">ou cliquez pour sélectionner un fichier</p>
                                        <input type="file" 
                                               id="pv_photo" 
                                               name="pv_photo" 
                                               accept="image/*,.pdf"
                                               class="hidden"
                                               onchange="handleFileSelect(event)">
                                        <button type="button" 
                                                onclick="document.getElementById('pv_photo').click()"
                                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-colors">
                                            <i class="fas fa-plus mr-2"></i>Sélectionner un fichier
                                        </button>
                                        <p class="text-xs text-gray-400 mt-2">
                                            Formats acceptés: JPG, PNG, PDF (max 2MB)
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Aperçu du fichier sélectionné -->
                                <div id="filePreview" class="hidden">
                                    <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-file text-green-600"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-green-800" id="fileName"></p>
                                                    <p class="text-sm text-green-600" id="fileSize"></p>
                                                </div>
                                            </div>
                                            <button type="button" 
                                                    onclick="removeFile()"
                                                    class="text-red-600 hover:text-red-800 transition-colors">
                                                <i class="fas fa-times text-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Notes -->
                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-sticky-note text-gray-600 mr-2"></i>Notes (optionnel)
                                    </label>
                                    <textarea id="notes" 
                                              name="notes" 
                                              rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                              placeholder="Ajoutez des notes sur le processus de vote, des observations, etc..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="flex justify-between">
                    <button type="button" id="resetCandidatesBtn" 
                            class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-medium transition-colors">
                        <i class="fas fa-undo mr-2"></i>
                        Réinitialiser les candidats
                    </button>
                    
                    <button type="submit" id="saveCandidateResultsBtn" 
                            class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Enregistrer les résultats
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Variables globales
let generalStatsSaved = {{ $generalStats ? 'true' : 'false' }};
let registeredVoters = {{ $votingOffice->registered_voters ?? 0 }};
let originalStats = {
    total_voters: {{ $generalStats['total_voters'] ?? 0 }},
    blank_votes: {{ $generalStats['blank_votes'] ?? 0 }},
    total_invalid_votes: {{ $generalStats['total_invalid_votes'] ?? 0 }},
    total_valid_votes: {{ $generalStats['total_valid_votes'] ?? 0 }}
};

// Fonction pour calculer les suffrages exprimés
function calculateSuffragesExprim() {
    console.log('🔄 calculateSuffragesExprim appelée');
    
    const voters = parseInt(document.getElementById('total_voters').value) || 0;
    const blank = parseInt(document.getElementById('blank_votes').value) || 0;
    const invalid = parseInt(document.getElementById('invalid_votes').value) || 0;
    
    console.log('📊 Valeurs:', { voters, blank, invalid });
    
    const validVotes = voters - (blank + invalid);
    
    console.log('✅ Calcul:', voters, '- (', blank, '+', invalid, ') =', validVotes);
    
    document.getElementById('valid_votes_display').textContent = validVotes;
    document.getElementById('valid_votes').value = validVotes;
    
    // Appliquer une couleur selon le résultat
    const displayElement = document.getElementById('valid_votes_display');
    if (validVotes < 0) {
        displayElement.classList.remove('text-green-600');
        displayElement.classList.add('text-red-600');
    } else {
        displayElement.classList.remove('text-red-600');
        displayElement.classList.add('text-green-600');
    }
    
    return validVotes;
}

// Fonction pour afficher une notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-xl shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
    
    if (type === 'success') {
        notification.classList.add('bg-green-500', 'text-white');
        notification.innerHTML = `<i class="fas fa-check-circle mr-2"></i>${message}`;
    } else if (type === 'error') {
        notification.classList.add('bg-red-500', 'text-white');
        notification.innerHTML = `<i class="fas fa-exclamation-circle mr-2"></i>${message}`;
    } else {
        notification.classList.add('bg-blue-500', 'text-white');
        notification.innerHTML = `<i class="fas fa-info-circle mr-2"></i>${message}`;
    }
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Validation de cohérence en temps réel
function validateCoherence() {
    const voters = parseInt(document.getElementById('total_voters').value) || 0;
    const blank = parseInt(document.getElementById('blank_votes').value) || 0;
    const invalid = parseInt(document.getElementById('invalid_votes').value) || 0;
    const validVotes = calculateSuffragesExprim();
    
    const coherenceDiv = document.getElementById('coherenceValidation');
    const coherenceIcon = document.getElementById('coherenceIcon');
    const coherenceTitle = document.getElementById('coherenceTitle');
    const coherenceMessage = document.getElementById('coherenceMessage');
    
    let isValid = true;
    let message = '';
    
    // Vérifier si votants ≤ inscrits
    if (voters > registeredVoters) {
        isValid = false;
        message = `Le nombre de votants (${voters}) ne peut pas dépasser le nombre d'inscrits (${registeredVoters})`;
    }
    // Vérifier si (blancs + nuls) ≤ votants
    else if ((blank + invalid) > voters) {
        isValid = false;
        message = `La somme des bulletins blancs (${blank}) et nuls (${invalid}) ne peut pas dépasser le nombre de votants (${voters})`;
    }
    // Vérifier si suffrages exprimés ≥ 0
    else if (validVotes < 0) {
        isValid = false;
        message = `Les suffrages exprimés ne peuvent pas être négatifs`;
    }
    // Tout est OK
    else if (voters > 0) {
        message = `✓ Cohérence validée : ${voters} votants = ${validVotes} suffrages exprimés + ${blank} blancs + ${invalid} nuls`;
    }
    
    // Afficher le message
    if (voters > 0) {
        coherenceDiv.classList.remove('hidden');
        
        if (isValid) {
            coherenceDiv.className = 'mt-4 p-4 rounded-xl bg-green-50 border border-green-200';
            coherenceIcon.className = 'fas fa-check-circle text-2xl mr-3 text-green-600';
            coherenceTitle.className = 'font-semibold text-lg text-green-800';
            coherenceTitle.textContent = 'Données cohérentes';
            coherenceMessage.className = 'text-sm text-green-700';
        } else {
            coherenceDiv.className = 'mt-4 p-4 rounded-xl bg-red-50 border border-red-200';
            coherenceIcon.className = 'fas fa-exclamation-triangle text-2xl mr-3 text-red-600';
            coherenceTitle.className = 'font-semibold text-lg text-red-800';
            coherenceTitle.textContent = 'Incohérence détectée';
            coherenceMessage.className = 'text-sm text-red-700';
        }
        
        coherenceMessage.textContent = message;
    } else {
        coherenceDiv.classList.add('hidden');
    }
    
    return isValid;
}

// Validation des totaux
function validateTotals() {
    return validateCoherence();
}

// Mettre à jour les calculs des candidats
function updateCalculations() {
    console.log('updateCalculations appelée');
    
    // Utiliser la valeur du champ "Suffrages exprimés" du formulaire
    let validVotes = 0;
    const validVotesInput = document.getElementById('valid_votes');
    
    if (validVotesInput) {
        validVotes = parseInt(validVotesInput.value) || 0;
        console.log('Utilisation du champ Suffrages exprimés:', validVotes);
    }
    
    // Si le champ est vide, essayer d'utiliser les statistiques générales
    if (validVotes === 0) {
        @if($generalStats)
        validVotes = {{ $generalStats['total_valid_votes'] ?? 0 }};
        console.log('Utilisation des statistiques générales:', validVotes);
        @endif
    }
    
    if (validVotes === 0) {
        console.log('Aucun suffrage exprimé disponible');
        return;
    }
    
    // Calculer le total des voix attribuées
    let totalVotes = 0;
    const candidateInputs = document.querySelectorAll('.candidate-votes');
    
    candidateInputs.forEach((input, index) => {
        const votes = parseInt(input.value) || 0;
        totalVotes += votes;
        
        // Calculer le pourcentage
        const candidateId = input.getAttribute('data-candidate-id');
        const percentage = validVotes > 0 ? ((votes / validVotes) * 100).toFixed(2) : 0;
        
        console.log(`Candidat ${candidateId}: ${votes} voix = ${percentage}%`);
        
        // Mettre à jour le pourcentage
        const percentageElement = document.getElementById(`percentage_${candidateId}`);
        if (percentageElement) {
            percentageElement.textContent = percentage + '%';
        }
        
        // Mettre à jour la barre de progression
        const progressBar = document.getElementById(`progress_bar_${candidateId}`);
        const progressText = document.getElementById(`progress_text_${candidateId}`);
        
        if (progressBar) {
            progressBar.style.width = percentage + '%';
        }
        if (progressText) {
            progressText.textContent = percentage + '%';
        }
    });
    
    // Mettre à jour les totaux
    const totalVotesAttributed = document.getElementById('totalVotesAttributed');
    const validVotesDisplay = document.getElementById('validVotesDisplay');
    const votesDifference = document.getElementById('votesDifference');
    
    if (totalVotesAttributed) totalVotesAttributed.textContent = totalVotes;
    if (validVotesDisplay) validVotesDisplay.textContent = validVotes;
    
    const difference = validVotes - totalVotes;
    if (votesDifference) {
        votesDifference.textContent = difference;
        votesDifference.className = difference === 0 ? 'text-xl font-bold text-green-600' : 'text-xl font-bold text-red-600';
    }
    
    // Validation
    const votesValidation = document.getElementById('votesValidation');
    const votesSuccess = document.getElementById('votesSuccess');
    const validationAlert = document.getElementById('validationAlert');
    
    if (totalVotes !== validVotes) {
        if (votesValidation) votesValidation.classList.remove('hidden');
        if (votesSuccess) votesSuccess.classList.add('hidden');
        if (validationAlert) validationAlert.classList.remove('hidden');
    } else {
        if (votesValidation) votesValidation.classList.add('hidden');
        if (votesSuccess) votesSuccess.classList.remove('hidden');
        if (validationAlert) validationAlert.classList.remove('hidden');
    }
}

// Vérifier les changements
function checkForChanges() {
    const totalVotersElement = document.getElementById('total_voters');
    const invalidVotesElement = document.getElementById('invalid_votes');
    
    if (!totalVotersElement || !invalidVotesElement) {
        return;
    }
    
    const currentStats = {
        total_registered_voters: parseInt(totalVotersElement.value) || 0,
        total_voters: parseInt(totalVotersElement.value) || 0,
        total_invalid_votes: parseInt(invalidVotesElement.value) || 0
    };
    
    const hasChanges = Object.keys(currentStats).some(key => 
        currentStats[key] !== originalStats[key]
    );
    
    const button = document.getElementById('saveGeneralStatsBtn');
    if (button && hasChanges && generalStatsSaved) {
        button.classList.add('bg-orange-600', 'hover:bg-orange-700');
        button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        button.innerHTML = '<i class="fas fa-save mr-2"></i>Mettre à jour les statistiques générales';
    } else if (button && generalStatsSaved) {
        button.classList.add('bg-blue-600', 'hover:bg-blue-700');
        button.classList.remove('bg-orange-600', 'hover:bg-orange-700');
        button.innerHTML = '<i class="fas fa-save mr-2"></i>Mettre à jour les statistiques générales';
    }
}

// Sauvegarder les statistiques générales
async function saveGeneralStats() {
    if (!validateCoherence()) {
        showNotification('Veuillez corriger les incohérences avant d\'enregistrer', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('total_registered_voters', registeredVoters); // Toujours le même
    formData.append('total_voters', document.getElementById('total_voters').value);
    formData.append('valid_votes', document.getElementById('valid_votes').value);
    formData.append('blank_votes', document.getElementById('blank_votes').value);
    formData.append('invalid_votes', document.getElementById('invalid_votes').value);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    const button = document.getElementById('saveGeneralStatsBtn');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
    button.disabled = true;
    button.classList.add('loading');
    
    try {
        const response = await fetch(`/elections/{{ $election->id }}/voting-offices/{{ $votingOffice->id }}/results`, {
            method: 'POST',
            body: formData
        });
        
        if (response.ok) {
            generalStatsSaved = true;
            
            // Afficher la carte d'informations
            const infoCard = document.getElementById('generalStatsInfoCard');
            if (infoCard) {
                infoCard.classList.remove('hidden');
            }
            
            // Mettre à jour les statistiques originales
            originalStats = {
                total_registered_voters: parseInt(document.getElementById('total_voters').value) || 0,
                total_voters: parseInt(document.getElementById('total_voters').value) || 0,
                valid_votes: parseInt(document.getElementById('valid_votes').value) || 0,
                blank_votes: parseInt(document.getElementById('blank_votes').value) || 0,
                invalid_votes: parseInt(document.getElementById('invalid_votes').value) || 0
            };
            
            // Vérifier si on peut afficher la section candidats
            checkIfCanShowCandidateSection();
            
            button.innerHTML = '<i class="fas fa-save mr-2"></i>Mettre à jour les statistiques générales';
            button.disabled = false;
            button.classList.add('bg-blue-600', 'hover:bg-blue-700');
            button.classList.remove('bg-orange-600', 'hover:bg-orange-700');
            button.classList.remove('loading');
            
            showNotification('Statistiques générales enregistrées avec succès', 'success');
        } else {
            throw new Error('Erreur lors de l\'enregistrement');
        }
    } catch (error) {
        button.innerHTML = originalText;
        button.disabled = false;
        button.classList.remove('loading');
        showNotification('Erreur lors de l\'enregistrement des statistiques', 'error');
    }
}

// Réinitialiser les statistiques générales
function resetGeneralStats() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser toutes les statistiques générales ? Cette action supprimera les données de la base de données.')) {
        const button = document.getElementById('resetGeneralStatsBtn');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Réinitialisation...';
        button.disabled = true;
        
        fetch(`/elections/{{ $election->id }}/voting-offices/{{ $votingOffice->id }}/results/reset`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Vider tous les champs
                document.getElementById('total_registered_voters').value = '';
                document.getElementById('total_voters').value = '';
                document.getElementById('invalid_votes').value = '';
                document.getElementById('valid_votes').value = '';
                
                // Masquer la section des candidats
                document.getElementById('candidateResultsSection').classList.add('hidden');
                
                // Masquer la carte d'informations
                const infoCard = document.getElementById('generalStatsInfoCard');
                if (infoCard) {
                    infoCard.classList.add('hidden');
                }
                
                // Réinitialiser l'état
                generalStatsSaved = false;
                
                // Réinitialiser le bouton
                const saveButton = document.getElementById('saveGeneralStatsBtn');
                if (saveButton) {
                    saveButton.classList.remove('bg-orange-600', 'hover:bg-orange-700');
                    saveButton.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    saveButton.innerHTML = '<i class="fas fa-save mr-2"></i>Enregistrer les statistiques générales';
                }
                
                // Effacer les résultats des candidats
                document.querySelectorAll('.candidate-votes').forEach(input => {
                    input.value = '';
                });
                
                // Réinitialiser les pourcentages
                document.querySelectorAll('[id^="percentage_"]').forEach(element => {
                    element.textContent = '0.00%';
                });
                
                // Réinitialiser les barres de progression
                document.querySelectorAll('[id^="progress_bar_"]').forEach(bar => {
                    bar.style.width = '0%';
                });
                
                showNotification('Statistiques générales réinitialisées avec succès', 'success');
            } else {
                showNotification('Erreur lors de la réinitialisation: ' + data.message, 'error');
            }
        })
        .catch(error => {
            showNotification('Erreur lors de la réinitialisation', 'error');
        })
        .finally(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }
}

// Sauvegarder les résultats des candidats
async function saveCandidateResults() {
    console.log('saveCandidateResults appelée');
    
    const formData = new FormData();
    
    // Ajouter les statistiques générales avec les bons noms de champs
    formData.append('total_registered_voters', document.getElementById('total_registered_voters').value);
    formData.append('total_voters', document.getElementById('total_voters').value);
    formData.append('total_valid_votes', document.getElementById('valid_votes').value);
    formData.append('invalid_votes', document.getElementById('invalid_votes').value); // Nom correct attendu par le contrôleur
    
    // Ajouter les résultats des candidats
    document.querySelectorAll('.candidate-votes').forEach((input, index) => {
        formData.append(`candidates[${index}][candidate_id]`, input.getAttribute('data-candidate-id'));
        formData.append(`candidates[${index}][votes_received]`, input.value);
    });
    
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    console.log('Données à envoyer:');
    for (let [key, value] of formData.entries()) {
        console.log(key, ':', value);
    }
    
    const button = document.getElementById('saveCandidateResultsBtn');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
    button.disabled = true;
    
    try {
        const response = await fetch(`/elections/{{ $election->id }}/voting-offices/{{ $votingOffice->id }}/results`, {
            method: 'POST',
            body: formData
        });
        
        const responseData = await response.json();
        console.log('Réponse du serveur:', responseData);
        
        if (response.ok) {
            showNotification('Résultats des candidats enregistrés avec succès', 'success');
            // Rediriger vers la page des résultats si une URL de redirection est fournie
            if (responseData.redirect) {
                setTimeout(() => {
                    window.location.href = responseData.redirect;
                }, 2000);
            }
        } else {
            console.error('Erreur de validation:', responseData);
            showNotification('Erreur: ' + (responseData.message || 'Erreur lors de l\'enregistrement'), 'error');
        }
    } catch (error) {
        console.error('Erreur lors de l\'enregistrement:', error);
        showNotification('Erreur lors de l\'enregistrement des résultats', 'error');
    } finally {
        button.innerHTML = originalText;
        button.disabled = false;
    }
}

// Gestion de l'upload de fichier
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        // Vérifier la taille du fichier (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            showNotification('Le fichier est trop volumineux. Taille maximale: 2MB', 'error');
            event.target.value = '';
            return;
        }
        
        // Vérifier le type de fichier
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'application/pdf'];
        if (!allowedTypes.includes(file.type)) {
            showNotification('Format de fichier non supporté. Formats acceptés: JPG, PNG, PDF', 'error');
            event.target.value = '';
            return;
        }
        
        // Afficher l'aperçu
        showFilePreview(file);
    }
}

function showFilePreview(file) {
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const filePreview = document.getElementById('filePreview');
    const uploadZone = document.getElementById('uploadZone');
    
    fileName.textContent = file.name;
    fileSize.textContent = formatFileSize(file.size);
    
    uploadZone.classList.add('hidden');
    filePreview.classList.remove('hidden');
    
    showNotification('Fichier sélectionné avec succès', 'success');
}

function removeFile() {
    const fileInput = document.getElementById('pv_photo');
    const filePreview = document.getElementById('filePreview');
    const uploadZone = document.getElementById('uploadZone');
    
    fileInput.value = '';
    filePreview.classList.add('hidden');
    uploadZone.classList.remove('hidden');
    
    showNotification('Fichier supprimé', 'info');
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Réinitialiser les candidats
function resetCandidates() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les résultats des candidats ?')) {
        document.querySelectorAll('.candidate-votes').forEach(input => {
            input.value = '';
        });
        
        // Réinitialiser les pourcentages
        document.querySelectorAll('[id^="percentage_"]').forEach(element => {
            element.textContent = '0.00%';
        });
        
        // Réinitialiser les barres de progression
        document.querySelectorAll('[id^="progress_bar_"]').forEach(bar => {
            bar.style.width = '0%';
        });
        
        // Réinitialiser les totaux
        document.getElementById('totalVotesAttributed').textContent = '0';
        document.getElementById('votesDifference').textContent = '0';
        document.getElementById('votesDifference').className = 'text-xl font-bold text-green-600';
        
        // Masquer les alertes
        document.getElementById('votesValidation').classList.add('hidden');
        document.getElementById('votesSuccess').classList.add('hidden');
        document.getElementById('validationAlert').classList.add('hidden');
        
        showNotification('Résultats des candidats réinitialisés', 'info');
    }
}

// Validation de cohérence en temps réel
function validateCoherence() {
    const totalVoters = parseInt(document.getElementById('total_voters').value) || 0;
    const validVotes = parseInt(document.getElementById('valid_votes').value) || 0;
    const blankVotes = parseInt(document.getElementById('blank_votes').value) || 0;
    const invalidVotes = parseInt(document.getElementById('invalid_votes').value) || 0;
    const registeredVoters = totalVoters; // Nombre de votants = Nombre d'inscrits
    
    const validationDiv = document.getElementById('coherenceValidation');
    const icon = document.getElementById('coherenceIcon');
    const title = document.getElementById('coherenceTitle');
    const message = document.getElementById('coherenceMessage');
    
    // Calculer le total des votes
    const totalCalculated = validVotes + blankVotes + invalidVotes;
    
    // Vérifications
    let isValid = true;
    let messages = [];
    
    // Vérification 1: Total votants = Suffrages + Blancs + Nuls
    if (totalVoters > 0 && totalCalculated !== totalVoters) {
        isValid = false;
        messages.push(`Total votants (${totalVoters}) ≠ Suffrages + Blancs + Nuls (${totalCalculated})`);
    }
    
    // Vérification 2: Votants ≤ Inscrits (supprimé car nombre de votants = nombre d'inscrits)
    
    // Vérification 3: Suffrages exprimés ≤ Votants
    if (validVotes > totalVoters) {
        isValid = false;
        messages.push(`Suffrages exprimés (${validVotes}) > Votants (${totalVoters})`);
    }
    
    // Afficher le résultat
    if (totalVoters > 0 || validVotes > 0 || blankVotes > 0 || invalidVotes > 0) {
        validationDiv.classList.remove('hidden');
        
        if (isValid) {
            validationDiv.className = 'mt-4 p-4 rounded-xl bg-green-50 border border-green-200 animate-slide-in';
            icon.className = 'fas fa-check-circle text-2xl mr-3 text-green-600';
            title.textContent = '✅ Données cohérentes';
            title.className = 'font-semibold text-lg text-green-800';
            message.textContent = `Total: ${totalVoters} = ${validVotes} exprimés + ${blankVotes} blancs + ${invalidVotes} nuls`;
            message.className = 'text-sm text-green-700';
            
            // Animation de succès
            validationDiv.style.animation = 'slideInUp 0.5s ease-out';
        } else {
            validationDiv.className = 'mt-4 p-4 rounded-xl bg-red-50 border border-red-200 animate-shake';
            icon.className = 'fas fa-exclamation-triangle text-2xl mr-3 text-red-600';
            title.textContent = '⚠️ Incohérences détectées';
            title.className = 'font-semibold text-lg text-red-800';
            message.textContent = messages.join(', ');
            message.className = 'text-sm text-red-700';
            
            // Animation d'erreur
            validationDiv.style.animation = 'shake 0.5s ease-in-out';
        }
    } else {
        validationDiv.classList.add('hidden');
    }
    
    // Vérifier si on peut afficher la section candidats
    checkIfCanShowCandidateSection();
}

// Vérifier si toutes les statistiques générales sont complètes et cohérentes
function checkIfCanShowCandidateSection() {
    const totalVoters = parseInt(document.getElementById('total_voters').value) || 0;
    const validVotes = parseInt(document.getElementById('valid_votes').value) || 0;
    const blankVotes = parseInt(document.getElementById('blank_votes').value) || 0;
    const invalidVotes = parseInt(document.getElementById('invalid_votes').value) || 0;
    const registeredVoters = totalVoters; // Nombre de votants = Nombre d'inscrits
    
    // Vérifier si tous les champs sont remplis
    const allFieldsFilled = totalVoters > 0 && validVotes >= 0 && blankVotes >= 0 && invalidVotes >= 0;
    
    // Vérifier la cohérence
    const totalCalculated = validVotes + blankVotes + invalidVotes;
    const isCoherent = totalCalculated === totalVoters;
    
    const candidateSection = document.getElementById('candidateResultsSection');
    
    if (allFieldsFilled && isCoherent && generalStatsSaved) {
        // Afficher la section candidats avec une animation améliorée
        candidateSection.classList.remove('hidden');
        candidateSection.classList.add('animate-slide-in');
        
        // Masquer le message d'information
        const infoSection = document.getElementById('candidateSectionInfo');
        if (infoSection) {
            infoSection.style.opacity = '0';
            infoSection.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                infoSection.style.display = 'none';
            }, 300);
        }
        
        // Afficher un message d'information avec animation
        showNotification('✅ Statistiques générales validées ! Vous pouvez maintenant saisir les résultats par candidat.', 'success');
        
        // Ajouter une animation de pulse au bouton de sauvegarde
        const saveBtn = document.getElementById('saveGeneralStatsBtn');
        if (saveBtn) {
            saveBtn.classList.add('animate-pulse-btn');
            setTimeout(() => {
                saveBtn.classList.remove('animate-pulse-btn');
            }, 3000);
        }
    } else {
        // Masquer la section candidats avec animation
        candidateSection.classList.add('hidden');
        candidateSection.classList.remove('animate-slide-in');
        
        // Afficher le message d'information
        const infoSection = document.getElementById('candidateSectionInfo');
        if (infoSection) {
            infoSection.style.display = 'block';
            infoSection.style.opacity = '1';
            infoSection.style.transform = 'translateY(0)';
        }
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page de saisie des résultats chargée');
    
    // Calculer les suffrages exprimés au chargement si des données existent
    setTimeout(function() {
        calculateSuffragesExprim();
        validateCoherence();
    }, 100);
    
    // Ajouter les événements avec vérifications de sécurité
    setTimeout(function() {
        const totalVoters = document.getElementById('total_voters');
        const invalidVotes = document.getElementById('invalid_votes');
        const validVotes = document.getElementById('valid_votes');
        const blankVotes = document.getElementById('blank_votes');
        
        // Ajouter l'événement au bouton Recalculer
        const recalculateBtn = document.getElementById('recalculateBtn');
        if (recalculateBtn) {
            recalculateBtn.addEventListener('click', () => {
                console.log('🔄 Bouton Recalculer cliqué!');
                calculateSuffragesExprim();
                validateCoherence();
            });
        }
        
        // Ajouter les événements sur les champs
        if (totalVoters) {
            totalVoters.addEventListener('input', () => {
                calculateSuffragesExprim();
                validateCoherence();
                checkForChanges();
                if (generalStatsSaved) {
                    updateCalculations();
                }
            });
        }
        
        if (blankVotes) {
            blankVotes.addEventListener('input', () => {
                calculateSuffragesExprim();
                validateCoherence();
                checkForChanges();
            });
        }
        
        if (invalidVotes) {
            invalidVotes.addEventListener('input', () => {
                calculateSuffragesExprim();
                validateCoherence();
                checkForChanges();
            });
        }
        
        if (validVotes) {
            validVotes.addEventListener('input', () => {
                console.log('Suffrages exprimés modifiés:', validVotes.value);
                validateCoherence();
                updateCalculations();
            });
        }
        
        if (blankVotes) {
            blankVotes.addEventListener('input', () => {
                console.log('Bulletins blancs modifiés:', blankVotes.value);
                validateCoherence();
                checkForChanges();
            });
        }
        
        // Événements pour les candidats
        document.querySelectorAll('.candidate-votes').forEach(input => {
            input.addEventListener('input', function() {
                console.log('Saisie candidat:', this.getAttribute('data-candidate-id'), this.value);
                updateCalculations();
            });
        });
        
        // Boutons
        document.getElementById('saveGeneralStatsBtn').addEventListener('click', saveGeneralStats);
        document.getElementById('resetGeneralStatsBtn').addEventListener('click', resetGeneralStats);
        document.getElementById('resetCandidatesBtn').addEventListener('click', resetCandidates);
        document.getElementById('candidateResultsForm').addEventListener('submit', function(e) {
            e.preventDefault();
            saveCandidateResults();
        });
        
        // Gestion du drag & drop pour l'upload de fichier
        const uploadZone = document.getElementById('uploadZone');
        if (uploadZone) {
            uploadZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadZone.classList.add('border-blue-400', 'bg-blue-50');
            });
            
            uploadZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadZone.classList.remove('border-blue-400', 'bg-blue-50');
            });
            
            uploadZone.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadZone.classList.remove('border-blue-400', 'bg-blue-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const fileInput = document.getElementById('pv_photo');
                    fileInput.files = files;
                    handleFileSelect({ target: { files: files } });
                }
            });
        }
        
        console.log('Tous les événements ajoutés avec succès');
    }, 100);
    
    // Si les statistiques générales sont déjà enregistrées, afficher la section des candidats
    if (generalStatsSaved) {
        document.getElementById('candidateResultsSection').classList.remove('hidden');
        updateCalculations();
    }
    
    // Si des voix existent déjà, calculer les pourcentages au chargement
    @if(isset($candidateVotes) && count($candidateVotes) > 0)
    console.log('Voix existantes détectées:', @json($candidateVotes));
    setTimeout(() => {
        updateCalculations();
    }, 500);
    @endif
});
</script>
@endpush

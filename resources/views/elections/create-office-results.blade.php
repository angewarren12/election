@extends('layouts.dashboard-v2')

@section('title', 'Saisie des résultats - ' . $votingOffice->name)

@section('content')
<div class="p-6">
        <!-- En-tête -->
    <div class="mb-8">
            <div class="flex items-center justify-between">
                    <div>
                <h1 class="text-3xl font-bold text-gray-900">Saisie des résultats</h1>
                <p class="text-gray-600 mt-2">Bureau: {{ $votingOffice->name }} | Lieu: {{ $votingOffice->votingPlace->name }}</p>
                    </div>
            <div class="flex items-center space-x-4">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $election->name }}
                </span>
                <a href="{{ route('elections.voting-places', $election) }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>

    <!-- Bandeau de statut de la saisie -->
    @if($election->isResultsEntryEnabled())
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-unlock mr-3 text-xl"></i>
                <div>
                    <p class="font-semibold">La saisie des résultats est actuellement activée pour cette élection.</p>
                    @if($election->results_entry_enabled_at)
                    <p class="text-sm text-green-600 mt-1">
                        Activée le {{ $election->results_entry_enabled_at->format('d/m/Y à H:i') }}
                        @if($election->resultsEntryEnabledBy)
                            par {{ $election->resultsEntryEnabledBy->name }}
                        @endif
                    </p>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-lock mr-3 text-xl"></i>
                <div>
                    <p class="font-semibold">⚠️ La saisie des résultats est actuellement désactivée.</p>
                    <p class="text-sm text-red-600 mt-1">Vous ne devriez pas voir cette page. Contactez l'administrateur.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Informations du bureau -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                    </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Bureau de vote</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $votingOffice->name }}</p>
                    </div>
                </div>
                    </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Lieu de vote</h3>
                    <p class="text-lg font-medium text-green-600">{{ $votingOffice->votingPlace->name }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques générales -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Statistiques générales</h2>
            <div class="flex items-center space-x-2">
                <div id="coherenceStatus" class="hidden">
                    <span id="coherenceIcon" class="text-2xl"></span>
                    <span id="coherenceText" class="text-sm font-medium ml-2"></span>
                </div>
            </div>
        </div>
            
            <form id="generalStatsForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Nombre d'inscrits (fixe) -->
                    <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-users text-blue-500 mr-1"></i>
                        Nombre d'inscrits (Fixe)
                        </label>
                    <input type="number" id="registeredVoters" 
                           value="{{ $votingOffice->registered_voters }}" 
                           readonly
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-700 font-semibold">
                    <p class="text-xs text-gray-500 mt-1">Valeur fixe du bureau</p>
                    </div>
                    
                    <!-- Nombre de votants -->
                    <div>
                    <label for="totalVoters" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-vote-yea text-green-500 mr-1"></i>
                            Nombre de votants *
                        </label>
                    <input type="number" id="totalVoters" name="total_voters" 
                           min="0" max="{{ $votingOffice->registered_voters }}"
                           value="{{ $generalStats['total_voters'] ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Ex: 350">
                    <p class="text-xs text-gray-500 mt-1">Max: {{ $votingOffice->registered_voters }}</p>
                    </div>

                <!-- Bulletins blancs -->
                <div>
                    <label for="blankVotes" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-square text-gray-400 mr-1"></i>
                        Bulletins blancs *
                    </label>
                    <input type="number" id="blankVotes" name="blank_votes" 
                           min="0" 
                           value="{{ $generalStats['blank_votes'] ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                           placeholder="Ex: 15">
                    </div>
                    
                    <!-- Bulletins nuls -->
                    <div>
                    <label for="invalidVotes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-times-circle text-red-500 mr-1"></i>
                            Bulletins nuls *
                        </label>
                    <input type="number" id="invalidVotes" name="invalid_votes" 
                           min="0" 
                           value="{{ $generalStats['total_invalid_votes'] ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           placeholder="Ex: 8">
                </div>
                    </div>
                    
            <!-- Suffrages exprimés (calculé) -->
            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 rounded-lg border-2 border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Suffrages exprimés (Calculé)</h3>
                        <p class="text-sm text-gray-600">Votants - (Blancs + Nuls)</p>
                    </div>
                    <div class="text-right">
                        <p id="validVotesDisplay" class="text-3xl font-bold text-green-600">0</p>
                        <input type="hidden" id="validVotes" name="valid_votes" value="0">
                    </div>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
            <div class="mt-6 flex justify-end space-x-4">
                <button type="button" id="resetBtn" 
                        class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                    <i class="fas fa-undo mr-2"></i>Réinitialiser
                    </button>
                    
                <button type="button" id="calculateBtn" 
                        class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                    <i class="fas fa-calculator mr-2"></i>Calculer
                </button>
                
                <button type="button" id="saveBtn" 
                        class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>

    <!-- Section candidats (masquée initialement) -->
    <div id="candidateSection" class="bg-white rounded-xl shadow-lg p-6 hidden">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Résultats par candidat</h2>
        <div id="candidateResults">
            <!-- Les candidats seront ajoutés dynamiquement -->
                </div>
            </div>
            
    <!-- Message d'information -->
    <div id="infoMessage" class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
            <p class="text-blue-700">
                Veuillez d'abord saisir et enregistrer les statistiques générales pour accéder aux résultats par candidat.
            </p>
                    </div>
                </div>
                    </div>
@endsection

@push('scripts')
<script>
// Variables globales
console.log('🔴 Script JavaScript chargé');
const registeredVoters = {{ $votingOffice->registered_voters ?? 0 }};
let generalStatsSaved = {{ isset($generalStats) && !empty($generalStats) ? 'true' : 'false' }};

// Variables pour les données existantes
const existingStats = {
    totalVoters: {{ isset($generalStats['total_voters']) && $generalStats['total_voters'] ? $generalStats['total_voters'] : 0 }},
    blankVotes: {{ isset($generalStats['blank_votes']) && $generalStats['blank_votes'] ? $generalStats['blank_votes'] : 0 }},
    invalidVotes: {{ isset($generalStats['total_invalid_votes']) && $generalStats['total_invalid_votes'] ? $generalStats['total_invalid_votes'] : 0 }},
    validVotes: {{ isset($generalStats['total_valid_votes']) && $generalStats['total_valid_votes'] ? $generalStats['total_valid_votes'] : 0 }}
};

console.log('🔴 Variables initialisées:', { registeredVoters, generalStatsSaved, existingStats });

// Fonction pour calculer les suffrages exprimés
function calculateValidVotes() {
    console.log('🔵 calculateValidVotes appelée');
    
    const voters = parseInt(document.getElementById('totalVoters').value) || 0;
    const blank = parseInt(document.getElementById('blankVotes').value) || 0;
    const invalid = parseInt(document.getElementById('invalidVotes').value) || 0;
    
    console.log('📊 Valeurs pour calcul:', { voters, blank, invalid });
    
    const validVotes = voters - (blank + invalid);
    console.log('🧮 Calcul:', voters, '- (', blank, '+', invalid, ') =', validVotes);
    
    // Mettre à jour l'affichage
    const displayElement = document.getElementById('validVotesDisplay');
    const hiddenInput = document.getElementById('validVotes');
    
    if (displayElement && hiddenInput) {
        displayElement.textContent = validVotes;
        hiddenInput.value = validVotes;
        
        // Changer la couleur selon le résultat
        if (validVotes < 0) {
            displayElement.className = 'text-3xl font-bold text-red-600';
        } else {
            displayElement.className = 'text-3xl font-bold text-green-600';
        }
        
        console.log('✅ Affichage mis à jour:', { validVotes, displayText: displayElement.textContent });
    } else {
        console.log('❌ Éléments DOM non trouvés:', { displayElement, hiddenInput });
    }
    
    return validVotes;
}

// Fonction pour valider la cohérence
function validateCoherence() {
    console.log('🟡 validateCoherence appelée');
    
    const voters = parseInt(document.getElementById('totalVoters').value) || 0;
    const blank = parseInt(document.getElementById('blankVotes').value) || 0;
    const invalid = parseInt(document.getElementById('invalidVotes').value) || 0;
    const valid = calculateValidVotes();
    
    console.log('📊 Valeurs pour validation:', { voters, blank, invalid, valid, registeredVoters });
    
    const statusElement = document.getElementById('coherenceStatus');
    const iconElement = document.getElementById('coherenceIcon');
    const textElement = document.getElementById('coherenceText');
    
    let isValid = true;
    let message = '';
    
    // Vérifications
    if (voters > registeredVoters) {
        isValid = false;
        message = 'Votants > Inscrits';
    } else if ((blank + invalid) > voters) {
        isValid = false;
        message = 'Blancs + Nuls > Votants';
    } else if (valid < 0) {
        isValid = false;
        message = 'Suffrages exprimés < 0';
    } else if (voters > 0) {
        message = 'Données cohérentes';
    }
    
    console.log('✅ Validation:', { isValid, message });
    
    // Affichage du statut
    if (statusElement && iconElement && textElement) {
        if (message) {
            statusElement.classList.remove('hidden');
            if (isValid) {
                iconElement.className = 'fas fa-check-circle text-green-500';
                textElement.className = 'text-green-700';
            } else {
                iconElement.className = 'fas fa-exclamation-triangle text-red-500';
                textElement.className = 'text-red-700';
            }
            textElement.textContent = message;
        } else {
            statusElement.classList.add('hidden');
        }
    } else {
        console.log('❌ Éléments de statut non trouvés:', { statusElement, iconElement, textElement });
    }
    
    return isValid;
}

// Fonction pour réinitialiser
function resetForm() {
    document.getElementById('totalVoters').value = '';
    document.getElementById('blankVotes').value = '';
    document.getElementById('invalidVotes').value = '';
    calculateValidVotes();
    validateCoherence();
}

// Fonction pour enregistrer
async function saveGeneralStats() {
    console.log('🔵 saveGeneralStats appelée');
    
    const voters = parseInt(document.getElementById('totalVoters').value) || 0;
    const blank = parseInt(document.getElementById('blankVotes').value) || 0;
    const invalid = parseInt(document.getElementById('invalidVotes').value) || 0;
    
    console.log('📊 Valeurs récupérées:', {
        voters: voters,
        blank: blank,
        invalid: invalid,
        registeredVoters: registeredVoters
    });
    
    if (!validateCoherence()) {
        console.log('❌ Validation de cohérence échouée');
        showNotification('Veuillez corriger les erreurs avant d\'enregistrer', 'error');
        return;
    }
    
    if (voters === 0 && blank === 0 && invalid === 0) {
        console.log('❌ Aucune valeur saisie');
        showNotification('Veuillez saisir au moins une valeur', 'warning');
        return;
    }
    
    const saveBtn = document.getElementById('saveBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
    
    try {
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('total_registered_voters', registeredVoters);
        formData.append('total_voters', voters);
        formData.append('blank_votes', blank);
        formData.append('invalid_votes', invalid);
        formData.append('valid_votes', calculateValidVotes());
        
        console.log('📤 Données envoyées:', {
            total_registered_voters: registeredVoters,
            total_voters: voters,
            blank_votes: blank,
            invalid_votes: invalid,
            valid_votes: calculateValidVotes()
        });
        
        const url = '{{ route("elections.store-office-results", [$election, $votingOffice]) }}';
        console.log('🔗 URL:', url);
        
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        console.log('📥 Réponse reçue:', response.status, response.statusText);
        
        const result = await response.json();
        console.log('📋 Résultat:', result);
        
        if (result.success) {
            console.log('✅ Succès de l\'enregistrement');
            showNotification('Statistiques générales enregistrées avec succès', 'success');
            generalStatsSaved = true;
            
            // Afficher la section candidats
            document.getElementById('candidateSection').classList.remove('hidden');
            document.getElementById('infoMessage').classList.add('hidden');
            
            // Charger les candidats
            loadCandidates();
        } else {
            console.log('❌ Erreur de l\'enregistrement:', result.message);
            showNotification(result.message || 'Erreur lors de l\'enregistrement', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur de connexion', 'error');
    } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Enregistrer';
    }
}

// Fonction pour charger les candidats
async function loadCandidates() {
    try {
        const response = await fetch('{{ route("elections.candidates.api", $election) }}');
        const candidates = await response.json();
        
        const container = document.getElementById('candidateResults');
        container.innerHTML = `
            <form id="candidateResultsForm">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    ${candidates.map((candidate, index) => `
                    <div class="bg-gray-50 rounded-xl p-6 border-2 border-gray-200 hover:border-purple-300 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full overflow-hidden mr-4 border-2 border-purple-200">
                                        ${candidate.photo ? 
                                            `<img src="{{ asset('storage/candidates') }}/${candidate.photo}" 
                                                  alt="${candidate.name}" 
                                                  class="w-full h-full object-cover"
                                                  onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                             <div class="w-full h-full bg-purple-500 flex items-center justify-center text-white font-bold" style="display: none;">
                                                 C${index + 1}
                                             </div>` :
                                            `<div class="w-full h-full bg-purple-500 flex items-center justify-center text-white font-bold">
                                                 C${index + 1}
                                             </div>`
                                        }
                                </div>
                                <div>
                                        <h3 class="font-semibold text-gray-900">${candidate.name}</h3>
                                        <p class="text-sm text-gray-600">${candidate.party || 'Indépendant'}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                    <span class="text-sm text-gray-500">Candidat #${index + 1}</span>
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        ${index + 1}
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Nombre de voix -->
                            <div>
                                    <label for="votes_${candidate.id}" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre de voix obtenues *
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                               id="votes_${candidate.id}" 
                                               name="candidates[${index}][votes_received]" 
                                               data-candidate-id="${candidate.id}"
                                           required min="0"
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 candidate-votes text-lg font-semibold transition-all duration-200"
                                           placeholder="Ex: 150"
                                               value="${window.existingCandidateVotes && window.existingCandidateVotes[candidate.id] ? window.existingCandidateVotes[candidate.id] : ''}">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <i class="fas fa-hashtag text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pourcentage -->
                            <div class="bg-purple-50 p-4 rounded-xl border border-purple-200">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700">% Pourcentage</span>
                                        <span id="percentage_${candidate.id}" class="text-2xl font-bold text-purple-900">0.00%</span>
                                </div>
                                <p class="text-xs text-gray-600 mt-1">des suffrages exprimés</p>
                            </div>
                            
                            <!-- Barre de progression -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">Progression</span>
                                        <span id="progress_text_${candidate.id}" class="text-sm font-medium text-gray-600">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div id="progress_bar_${candidate.id}" class="bg-purple-500 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    `).join('')}
                </div>
                
                <!-- Enregistrement du PV -->
                <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-file-upload text-green-600 mr-2"></i>
                        Enregistrement du Procès-Verbal (PV)
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Upload du fichier PV -->
                        <div>
                            <label for="pv_photo" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-camera text-blue-500 mr-1"></i>
                                Photo du PV *
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="pv_photo" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="mb-2 text-sm text-gray-500">
                                            <span class="font-semibold">Cliquez pour télécharger</span> ou glissez-déposez
                                        </p>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF (MAX. 2MB)</p>
                                    </div>
                                    <input id="pv_photo" name="pv_photo" type="file" class="hidden" accept="image/*" />
                                </label>
                            </div>
                            <div id="pv_preview" class="mt-3 hidden">
                                <img id="pv_preview_img" src="" alt="Aperçu du PV" class="max-w-full h-32 object-contain rounded-lg border border-gray-200">
                                <button type="button" onclick="removePvPreview()" class="mt-2 text-red-600 hover:text-red-800 text-sm">
                                    <i class="fas fa-trash mr-1"></i>Supprimer
                                </button>
                            </div>
                        </div>
                        
                        <!-- Notes du PV -->
                        <div>
                            <label for="pv_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sticky-note text-yellow-500 mr-1"></i>
                                Notes du PV
                            </label>
                            <textarea id="pv_notes" name="pv_notes" rows="3" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                      placeholder="Ajoutez des notes ou observations concernant le PV..."></textarea>
                            <p class="text-xs text-gray-500 mt-1">Maximum 1000 caractères</p>
                        </div>
                        
                        <!-- Informations sur le PV -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="text-sm font-semibold text-blue-900 mb-1">Instructions pour le PV</h4>
                                    <ul class="text-sm text-blue-700 space-y-1">
                                        <li>• Prenez une photo claire du procès-verbal</li>
                                        <li>• Assurez-vous que tous les chiffres sont lisibles</li>
                                        <li>• Le fichier doit être au format image (PNG, JPG, GIF)</li>
                                        <li>• Taille maximale : 2MB</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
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
                                <span id="validVotesFromSummary" class="text-xl font-bold text-green-600">0</span>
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
                            <span class="text-yellow-800 font-medium">Vérifiez la cohérence des votes</span>
                        </div>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-4">
                    <button type="button" id="resetCandidatesBtn" 
                            class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                        <i class="fas fa-undo mr-2"></i>Réinitialiser
                    </button>
                    
                    <button type="button" id="saveCandidatesBtn" 
                            class="px-6 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed transition-colors" 
                            disabled>
                        <i class="fas fa-exclamation-triangle mr-2"></i>Aucune voix attribuée
                    </button>
                </div>
            </form>
        `;
        
        // Ajouter les événements aux nouveaux éléments
        addCandidateEvents();
        
    } catch (error) {
        console.error('Erreur lors du chargement des candidats:', error);
    }
}

// Fonction pour ajouter les événements aux candidats
function addCandidateEvents() {
    // Événements sur les champs de voix
    document.querySelectorAll('.candidate-votes').forEach(input => {
        input.addEventListener('input', () => {
            updateCandidateCalculations();
        });
    });
    
    // Bouton réinitialiser candidats
    const resetBtn = document.getElementById('resetCandidatesBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les résultats des candidats ?')) {
                document.querySelectorAll('.candidate-votes').forEach(input => {
                    input.value = '';
                });
                updateCandidateCalculations();
            }
        });
    }
    
    // Bouton enregistrer candidats
    const saveBtn = document.getElementById('saveCandidatesBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', saveCandidateResults);
    }
}

// Fonction pour mettre à jour les calculs des candidats
function updateCandidateCalculations() {
    const validVotes = parseInt(document.getElementById('validVotes').value) || 0;
    let totalAttributed = 0;
    
    document.querySelectorAll('.candidate-votes').forEach(input => {
        const votes = parseInt(input.value) || 0;
        const candidateId = input.dataset.candidateId;
        
        totalAttributed += votes;
        
        // Calculer le pourcentage
        const percentage = validVotes > 0 ? (votes / validVotes * 100) : 0;
        
        // Mettre à jour l'affichage
        const percentageElement = document.getElementById(`percentage_${candidateId}`);
        const progressBar = document.getElementById(`progress_bar_${candidateId}`);
        const progressText = document.getElementById(`progress_text_${candidateId}`);
        
        if (percentageElement) {
            percentageElement.textContent = percentage.toFixed(2) + '%';
        }
        
        if (progressBar && progressText) {
            const progressPercent = Math.min(percentage, 100);
            progressBar.style.width = progressPercent + '%';
            progressText.textContent = progressPercent.toFixed(1) + '%';
        }
    });
    
    // Mettre à jour le résumé
    const totalAttributedElement = document.getElementById('totalVotesAttributed');
    const validVotesElement = document.getElementById('validVotesFromSummary');
    const differenceElement = document.getElementById('votesDifference');
    
    if (totalAttributedElement) totalAttributedElement.textContent = totalAttributed;
    if (validVotesElement) validVotesElement.textContent = validVotes;
    if (differenceElement) {
        const difference = validVotes - totalAttributed;
        differenceElement.textContent = difference;
        differenceElement.className = difference === 0 ? 'text-xl font-bold text-green-600' : 'text-xl font-bold text-red-600';
    }
    
    // Afficher l'alerte de validation si nécessaire
    const validationAlert = document.getElementById('validationAlert');
    const votesValidation = document.getElementById('votesValidation');
    
    if (validationAlert && votesValidation) {
        if (totalAttributed > validVotes) {
            validationAlert.classList.remove('hidden');
            votesValidation.classList.remove('hidden');
        } else {
            validationAlert.classList.add('hidden');
            votesValidation.classList.add('hidden');
        }
    }
    
    // Gérer l'état du bouton d'enregistrement
    const saveCandidatesBtn = document.getElementById('saveCandidatesBtn');
    if (saveCandidatesBtn) {
        const difference = validVotes - totalAttributed;
        console.log('🔘 État du bouton:', { difference, totalAttributed, validVotes });
        
        if (difference === 0 && totalAttributed > 0) {
            // Différence = 0 et des voix attribuées : bouton actif
            console.log('✅ Bouton activé - Différence = 0');
            saveCandidatesBtn.disabled = false;
            saveCandidatesBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
            saveCandidatesBtn.classList.add('bg-green-600', 'hover:bg-green-700', 'cursor-pointer');
            saveCandidatesBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Enregistrer les résultats';
        } else {
            // Différence ≠ 0 ou aucune voix : bouton désactivé
            console.log('❌ Bouton désactivé - Différence:', difference);
            saveCandidatesBtn.disabled = true;
            saveCandidatesBtn.classList.remove('bg-green-600', 'hover:bg-green-700', 'cursor-pointer');
            saveCandidatesBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
            
            if (difference !== 0) {
                saveCandidatesBtn.innerHTML = `<i class="fas fa-exclamation-triangle mr-2"></i>Différence: ${difference}`;
            } else {
                saveCandidatesBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Aucune voix attribuée';
            }
        }
    }
}

// Fonction pour sauvegarder les résultats des candidats
async function saveCandidateResults() {
    const form = document.getElementById('candidateResultsForm');
    const formData = new FormData();
    
    // Ajouter le token CSRF
    formData.append('_token', '{{ csrf_token() }}');
    
    // Ajouter les données générales
    const voters = parseInt(document.getElementById('totalVoters').value) || 0;
    const blank = parseInt(document.getElementById('blankVotes').value) || 0;
    const invalid = parseInt(document.getElementById('invalidVotes').value) || 0;
    const valid = parseInt(document.getElementById('validVotes').value) || 0;
    
    formData.append('total_registered_voters', registeredVoters);
    formData.append('total_voters', voters);
    formData.append('blank_votes', blank);
    formData.append('invalid_votes', invalid);
    formData.append('valid_votes', valid);
    
    // Ajouter le fichier PV s'il existe
    const pvPhotoInput = document.getElementById('pv_photo');
    if (pvPhotoInput && pvPhotoInput.files[0]) {
        formData.append('pv_photo', pvPhotoInput.files[0]);
        console.log('📷 Fichier PV ajouté:', pvPhotoInput.files[0].name);
    }
    
    // Ajouter les notes du PV
    const pvNotes = document.getElementById('pv_notes');
    if (pvNotes) {
        formData.append('notes', pvNotes.value);
        console.log('📝 Notes PV:', pvNotes.value);
    }
    
    // Ajouter les candidats
    const candidates = [];
                document.querySelectorAll('.candidate-votes').forEach(input => {
        const candidateId = input.dataset.candidateId;
        const votes = parseInt(input.value) || 0;
        
        if (candidateId && votes > 0) {
            candidates.push({
                candidate_id: candidateId,
                votes_received: votes
            });
        }
    });
    
    formData.append('candidates', JSON.stringify(candidates));
    
    const saveBtn = document.getElementById('saveCandidatesBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
    
    try {
        const response = await fetch('{{ route("elections.store-office-results", [$election, $votingOffice]) }}', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Résultats des candidats enregistrés avec succès', 'success');
        } else {
            showNotification(result.message || 'Erreur lors de l\'enregistrement', 'error');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showNotification('Erreur de connexion', 'error');
    } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Enregistrer les résultats';
    }
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
    
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        warning: 'bg-yellow-500 text-white',
        info: 'bg-blue-500 text-white'
    };
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle'
    };
    
    notification.classList.add(...colors[type].split(' '));
    notification.innerHTML = `<i class="${icons[type]} mr-2"></i>${message}`;
    
    document.body.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Suppression automatique
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 4000);
}

// Fonctions pour la gestion du PV
function previewPvPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('pv_preview_img').src = e.target.result;
            document.getElementById('pv_preview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

function removePvPreview() {
    document.getElementById('pv_photo').value = '';
    document.getElementById('pv_preview').classList.add('hidden');
    document.getElementById('pv_preview_img').src = '';
}

// Fonction pour charger les données existantes
function loadExistingData() {
    // Charger les statistiques générales si elles existent
    if (generalStatsSaved && existingStats.totalVoters > 0) {
        document.getElementById('totalVoters').value = existingStats.totalVoters;
        document.getElementById('blankVotes').value = existingStats.blankVotes;
        document.getElementById('invalidVotes').value = existingStats.invalidVotes;
        document.getElementById('validVotes').value = existingStats.validVotes;
        
        console.log('Données existantes chargées:', existingStats);
    }
    
    // Charger les votes des candidats si ils existent
    @if(!empty($candidateVotes))
        window.existingCandidateVotes = {!! json_encode($candidateVotes) !!};
        console.log('Votes candidats existants:', window.existingCandidateVotes);
    @endif
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔴 DOMContentLoaded déclenché');
    console.log('Page de saisie des résultats chargée');
    
    // Charger les données existantes en premier
    loadExistingData();
    
    // Événements
    document.getElementById('totalVoters').addEventListener('input', () => {
        calculateValidVotes();
        validateCoherence();
        updateCandidateCalculations();
    });
    
    document.getElementById('blankVotes').addEventListener('input', () => {
        calculateValidVotes();
        validateCoherence();
        updateCandidateCalculations();
    });
    
    document.getElementById('invalidVotes').addEventListener('input', () => {
        calculateValidVotes();
        validateCoherence();
        updateCandidateCalculations();
    });
    
    document.getElementById('calculateBtn').addEventListener('click', () => {
        calculateValidVotes();
        validateCoherence();
    });
    
    document.getElementById('resetBtn').addEventListener('click', resetForm);
    document.getElementById('saveBtn').addEventListener('click', function() {
        console.log('🟢 Bouton Enregistrer cliqué');
        saveGeneralStats();
    });
    
    // Événement pour l'upload du PV
    const pvPhotoInput = document.getElementById('pv_photo');
    if (pvPhotoInput) {
        pvPhotoInput.addEventListener('change', previewPvPhoto);
    }
    
    // Calcul initial
    setTimeout(() => {
        calculateValidVotes();
        validateCoherence();
    }, 100);
    
    // Si les stats sont déjà sauvegardées, afficher les candidats
    if (generalStatsSaved) {
        document.getElementById('candidateSection').classList.remove('hidden');
        document.getElementById('infoMessage').classList.add('hidden');
        loadCandidates();
    }
    
    // Déclencher les calculs après le chargement des données
    setTimeout(() => {
        calculateValidVotes();
        validateCoherence();
        updateCandidateCalculations();
    }, 500);
});
</script>
@endpush

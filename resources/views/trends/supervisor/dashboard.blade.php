@extends('layouts.dashboard-v2')

@section('title', 'Dashboard Tendances')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <!-- En-tête avec bannière -->
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4 animate-pulse">
                        <i class="fas fa-chart-line text-3xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Tableau de Bord - Tendances</h1>
                        <p class="text-blue-100">Gérez les demandes de tendances pour vos lieux de vote</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('dashboard.v2') }}" 
                       class="hidden md:flex px-6 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 items-center backdrop-blur-sm">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour au Dashboard
                    </a>
                    <a href="{{ route('trends.supervisor.history') }}" 
                       class="hidden md:flex px-6 py-3 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 items-center backdrop-blur-sm">
                        <i class="fas fa-history mr-2"></i>
                        Historique complet
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Modal de notification temps réel -->
        <div id="trendNotificationModal" class="fixed inset-0 bg-black bg-opacity-60 overflow-y-auto h-full w-full z-50 hidden backdrop-blur-sm">
            <div class="relative top-20 mx-auto p-6 border-0 w-full max-w-md shadow-2xl rounded-2xl bg-white transform transition-all">
                <div class="text-center">
                    <!-- Icône animée -->
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-gradient-to-br from-red-500 to-orange-500 mb-6 shadow-lg animate-bounce">
                        <i class="fas fa-bell text-white text-3xl"></i>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-3" id="notificationTitle">
                        Nouvelle Demande Urgente !
                    </h3>
                    
                    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-4 mb-6">
                        <p class="text-sm text-gray-700 font-medium" id="notificationMessage">
                            Vous avez reçu une nouvelle demande de tendances d'affluence.
                        </p>
                    </div>
                    
                    <div class="flex items-center justify-center space-x-4">
                        <button id="acceptNotification" 
                                class="flex-1 bg-gradient-to-r from-red-600 to-orange-600 text-white px-6 py-3 rounded-xl hover:from-red-700 hover:to-orange-700 transition-all duration-200 flex items-center justify-center gap-2 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-check-circle"></i>
                            Enregistrer Maintenant
                        </button>
                        <button id="dismissNotification" 
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 font-medium">
                            Plus tard
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages de succès -->
        @if(session('success'))
        <div class="mb-6 animate-fade-in">
            <div class="metro-card bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500">
                <div class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Demandes urgentes -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-red-500 to-orange-500 px-6 py-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-exclamation-circle text-4xl"></i>
                            @if($notifications->count() > 0)
                            <span class="animate-ping absolute h-3 w-3 rounded-full bg-white opacity-75 right-6"></span>
                            @endif
                        </div>
                        <p class="text-white text-opacity-90 text-sm font-medium mb-2">Demandes Urgentes</p>
                        <p class="text-4xl font-bold">{{ $notifications->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Lieux de vote -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-500 px-6 py-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-map-marker-alt text-4xl"></i>
                        </div>
                        <p class="text-white text-opacity-90 text-sm font-medium mb-2">Lieux Assignés</p>
                        <p class="text-4xl font-bold">{{ $votingOffices->groupBy('votingPlace.name')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Bureaux de vote -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-purple-500 to-pink-500 px-6 py-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-building text-4xl"></i>
                        </div>
                        <p class="text-white text-opacity-90 text-sm font-medium mb-2">Bureaux de Vote</p>
                        <p class="text-4xl font-bold">{{ $votingOffices->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications urgentes -->
        @if($notifications->count() > 0)
        <div class="mb-8 animate-slide-down">
            <div class="metro-card overflow-hidden border-2 border-red-200">
                <div class="bg-gradient-to-r from-red-500 to-orange-500 px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3 animate-pulse">
                            <i class="fas fa-bell text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Demandes Urgentes à Traiter</h3>
                        <span class="ml-auto bg-white text-red-600 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $notifications->count() }}
                        </span>
                    </div>
                </div>
                
                <div class="p-6 bg-gradient-to-br from-red-50 to-orange-50">
                    <div class="space-y-4">
                        @foreach($notifications as $notification)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden border border-red-100 transform hover:-translate-y-1">
                            <div class="p-5">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <div class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $notification->title }}</h4>
                                        </div>
                                        <p class="text-gray-700 mb-3 leading-relaxed">{{ $notification->message }}</p>
                                        <div class="flex items-center text-sm text-gray-500">
                                            <i class="fas fa-clock mr-2"></i>
                                            Reçu le {{ $notification->sent_at->format('d/m/Y à H:i') }}
                                        </div>
                                    </div>
                                    <div class="ml-6">
                                        <a href="{{ route('trends.supervisor.create-record', $notification->request) }}" 
                                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-orange-600 text-white rounded-xl hover:from-red-700 hover:to-orange-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-medium whitespace-nowrap">
                                            <i class="fas fa-edit mr-2"></i>
                                            Enregistrer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Grille principale -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Vos lieux de vote -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        Mes Lieux de Vote
                    </h3>
                </div>
                
                <div class="p-6 max-h-96 overflow-y-auto">
                    @if($votingOffices->count() > 0)
                    <div class="space-y-4">
                        @foreach($votingOffices->groupBy('votingPlace.name') as $placeName => $offices)
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-map-pin text-white text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 mb-3">{{ $placeName }}</h4>
                                    <div class="space-y-2">
                                        @foreach($offices as $office)
                                        <div class="flex items-center justify-between bg-white rounded-lg px-3 py-2 shadow-sm">
                                            <span class="text-gray-700 font-medium text-sm">{{ $office->name }}</span>
                                            <span class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                                #{{ $office->id }}
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-3 flex items-center text-sm text-gray-600">
                                        <i class="fas fa-building mr-2 text-blue-500"></i>
                                        <span class="font-semibold">{{ $offices->count() }}</span>&nbsp;bureau{{ $offices->count() > 1 ? 'x' : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-map-marker-alt text-gray-400 text-3xl"></i>
                        </div>
                        <p class="text-gray-500 font-medium">Aucun lieu de vote assigné</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Derniers enregistrements -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-10 h-10 bg-purple-500 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            Récents
                        </h3>
                        <a href="{{ route('trends.supervisor.history') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                            Tout voir →
                        </a>
                    </div>
                </div>
                
                <div class="p-6 max-h-96 overflow-y-auto">
                    @if($records->count() > 0)
                    <div class="space-y-3">
                        @foreach($records as $record)
                        <div class="bg-white rounded-xl p-4 border border-gray-100 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-chart-bar text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $record->votingOffice->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $record->votingOffice->votingPlace->name }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-purple-600">{{ $record->voters_count }}</p>
                                    <p class="text-xs text-gray-500">votants</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-gray-500 pt-3 border-t border-gray-100">
                                <span>
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $record->recorded_at->format('d/m/Y à H:i') }}
                                </span>
                                <span>
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $record->request->target_hour->format('H:i') }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-gray-400 text-3xl"></i>
                        </div>
                        <p class="text-gray-500 font-medium mb-2">Aucun enregistrement</p>
                        <p class="text-gray-400 text-sm">Les tendances enregistrées apparaîtront ici</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('trendNotificationModal');
    const acceptBtn = document.getElementById('acceptNotification');
    const dismissBtn = document.getElementById('dismissNotification');
    let currentRequestId = null;

    // Fonction pour vérifier les nouvelles notifications
    function checkForNewNotifications() {
        fetch('/api/trends/notifications/unread', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.notifications && data.notifications.length > 0) {
                const notification = data.notifications[0];
                showNotificationModal(notification);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
    }

    // Fonction pour afficher le modal de notification
    function showNotificationModal(notification) {
        currentRequestId = notification.request_id;
        
        document.getElementById('notificationTitle').textContent = notification.title;
        document.getElementById('notificationMessage').textContent = notification.message;
        
        modal.classList.remove('hidden');
        
        // Son de notification
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
            audio.play().catch(() => {});
        } catch (e) {}
    }

    // Fonction pour masquer le modal
    function hideNotificationModal() {
        modal.classList.add('hidden');
        currentRequestId = null;
    }

    // Événements des boutons
    acceptBtn.addEventListener('click', function() {
        if (currentRequestId) {
            window.location.href = `/trends/supervisor/record/${currentRequestId}`;
        }
    });

    dismissBtn.addEventListener('click', hideNotificationModal);

    // Fermer le modal en cliquant à l'extérieur
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideNotificationModal();
        }
    });

    // Vérifier les notifications toutes les 5 secondes
    setInterval(checkForNewNotifications, 5000);
    checkForNewNotifications();
});
</script>
@endpush
@endsection


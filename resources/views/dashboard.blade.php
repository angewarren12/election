@extends('layouts.dashboard-v2')

@section('title', 'Dashboard - Election CI')
@section('page-title', 'Dashboard')

@section('content')
<div class="min-h-screen">

    <!-- Modal de notification temps réel pour les tendances -->
    @if(!auth()->user()->isAdmin())
    <div id="trendNotificationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border-2 border-red-500 w-96 shadow-2xl rounded-lg bg-white animate-pulse">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4 animate-bounce">
                    <i class="fas fa-bell text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2" id="notificationTitle">
                    Nouvelle Demande de Tendances
                </h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-600 mb-4 whitespace-pre-line" id="notificationMessage">
                        Vous avez reçu une nouvelle demande de tendances d'affluence.
                    </p>
                    <div class="flex items-center justify-center space-x-4">
                        <button id="acceptNotification" 
                                class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center gap-2 font-semibold shadow-lg">
                            <i class="fas fa-check"></i>
                            Enregistrer les Tendances
                        </button>
                        <button id="dismissNotification" 
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                            Plus tard
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- User Info Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-600">{{ auth()->user()->getPrimaryRole() }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Connecté depuis</p>
                <p class="text-sm font-medium text-gray-900">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- Hero Section -->
    <div class="gradient-bg rounded-2xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold mb-2">Bienvenue, {{ Auth::user()->name }} !</h1>
                <p class="text-blue-100 text-xl">Gérez vos élections avec efficacité et transparence</p>
                
                @php
                    $assignedElections = auth()->user()->getAssignedElections();
                    $election = $assignedElections->first();
                    $primaryRole = $election ? auth()->user()->getPrimaryRole($election->id) : null;
                @endphp
                
                @if($primaryRole && !auth()->user()->isAdmin())
                    <div class="mt-3">
                        <p class="text-blue-200 text-sm">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Vous supervisez : {{ auth()->user()->getAssignedZoneName($election->id) }}
                        </p>
                    </div>
                @endif
            </div>
            <div class="hidden md:block">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-vote-yea text-4xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
                
    <!-- Stats Grid Adaptatif -->
    <x-role-based-stats :user="auth()->user()" />

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-2">
            <div class="metro-card">
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900">Actions Rapides</h3>
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-blue-600"></i>
                    </div>
                </div>
                
                <div class="p-6">
                    <x-quick-actions :user="auth()->user()" />
                </div>
                </div>
            </div>

        <!-- Recent Activity -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Activité Récente</h3>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-green-600"></i>
                </div>
            </div>
            
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Système initialisé</p>
                            <p class="text-xs text-gray-500">Il y a 2 heures</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Base de données configurée</p>
                            <p class="text-xs text-gray-500">Il y a 3 heures</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Hiérarchie géographique chargée</p>
                            <p class="text-xs text-gray-500">Il y a 4 heures</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-6 mb-6">
        <!-- Election Status Chart -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Statut des Élections</h3>
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-pie text-indigo-600"></i>
                </div>
                        </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="electionStatusChart"></canvas>
                    </div>
                </div>
            </div>

        <!-- Activity Timeline -->
        <div class="metro-card">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Timeline d'Activité</h3>
                <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-timeline text-pink-600"></i>
                </div>
                        </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
(function() {
    'use strict';
    
    // Election Status Chart
    const electionStatusElement = document.getElementById('electionStatusChart');
    if (electionStatusElement) {
        const electionStatusCtx = electionStatusElement.getContext('2d');
        new Chart(electionStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Brouillons', 'Actives', 'Terminées', 'Archivées'],
            datasets: [{
                data: [2, 1, 0, 0],
                backgroundColor: [
                    '#94a3b8',
                    '#3b82f6',
                    '#10b981',
                    '#ef4444'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
        });
    }

    // Activity Chart
    const activityElement = document.getElementById('activityChart');
    if (activityElement) {
        const activityCtx = activityElement.getContext('2d');
        new Chart(activityCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
            datasets: [{
                label: 'Élections',
                data: [0, 0, 0, 0, 0, 1],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
        });
    }

    // ===== SYSTÈME DE NOTIFICATIONS TEMPS RÉEL =====
    @if(!auth()->user()->isAdmin())
    const trendModal = document.getElementById('trendNotificationModal');
    const trendAcceptBtn = document.getElementById('acceptNotification');
    const trendDismissBtn = document.getElementById('dismissNotification');
    let currentTrendRequestId = null;

    // Fonction pour vérifier les nouvelles notifications
    function checkForNewNotifications() {
        // API non implémentée - désactivé pour éviter les erreurs 404
        console.log('Vérification des notifications désactivée - API non implémentée');
        return;
        /*fetch('/api/trends/notifications/unread', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.notifications && data.notifications.length > 0) {
                const notification = data.notifications[0]; // Prendre la plus récente
                showNotificationModal(notification);
            }
        })
        .catch(error => {
            console.error('Erreur lors de la vérification des notifications:', error);
        });*/
    }

    // Fonction pour afficher le modal de notification
    function showNotificationModal(notification) {
        currentRequestId = notification.request_id;
        
        // Mettre à jour le titre avec urgence si nécessaire
        let title = notification.title;
        if (notification.is_urgent) {
            title = '🚨 URGENT - ' + title;
        }
        
        document.getElementById('notificationTitle').textContent = title;
        
        // Mettre à jour le message avec le compte à rebours
        let message = notification.message;
        if (notification.minutes_left > 0) {
            message += `\n\n⏰ Temps restant: ${notification.minutes_left} minute(s) avant ${notification.target_time}`;
        } else {
            message += `\n\n⏰ C'est maintenant l'heure ! (${notification.target_time})`;
        }
        
        document.getElementById('notificationMessage').textContent = message;
        
        modal.classList.remove('hidden');
        
        // Son de notification (plus fort si urgent)
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
            audio.play().catch(() => {}); // Ignore les erreurs de lecture audio
        } catch (e) {
            // Ignore les erreurs audio
        }
    }

    // Fonction pour masquer le modal
    function hideNotificationModal() {
        modal.classList.add('hidden');
        currentRequestId = null;
    }

    // Événements des boutons
    acceptBtn.addEventListener('click', function() {
        if (currentRequestId) {
            // Rediriger vers le formulaire d'enregistrement
            window.location.href = `/trends/supervisor/record/${currentRequestId}`;
        }
    });

    dismissBtn.addEventListener('click', function() {
        hideNotificationModal();
    });

    // Fermer le modal en cliquant à l'extérieur
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideNotificationModal();
        }
    });

    // Vérifier les notifications toutes les 5 secondes
    setInterval(checkForNewNotifications, 5000);
    
    // Vérifier immédiatement au chargement
    checkForNewNotifications();
    @endif
</script>
@endpush
@endsection
(function() {
    let updateInterval;

    // Fonction pour l'ajout rapide (+1, +5, +10, +25, +50) - Sauvegarde automatique
    window.quickIncrement = function(officeId, value) {
        const currentTotal = parseInt(document.getElementById(`officeTotal_${officeId}`).textContent);
        
        // Vider le champ de saisie directe
        document.getElementById(`directInput_${officeId}`).value = '';
        
        // Animation du bouton
        const button = event.target;
        button.classList.add('bg-blue-800');
        button.textContent = `+${value} ✓`;
        button.disabled = true;
        
        // Désactiver temporairement tous les boutons rapides
        const quickButtons = document.querySelectorAll(`[onclick*="quickIncrement(${officeId}"]`);
        quickButtons.forEach(btn => btn.disabled = true);
        
        // Appel AJAX direct pour sauvegarder immédiatement
        fetch(`/counting/increment/${officeId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                count_value: value,
                notes: '',
                total_type: 'increment'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'affichage immédiatement
                document.getElementById(`officeTotal_${officeId}`).textContent = data.total_today;
                document.getElementById(`lastCount_${officeId}`).textContent = 
                    `Mis à jour: ${data.last_count_time}`;
                
                // Mettre à jour le taux de participation avec les données du serveur
                updateParticipationRate(officeId, data.total_today, data.registered_voters);
                
                // Mettre à jour le minimum pour la saisie directe
                document.getElementById(`minTotal_${officeId}`).textContent = data.total_today;
                document.getElementById(`directInput_${officeId}`).min = data.total_today;
                
                // Mettre à jour les statistiques globales
                updateGlobalStats();
                
                // Animation de succès
                button.classList.remove('bg-blue-800');
                button.classList.add('bg-green-600');
                button.textContent = `+${value} ✓`;
                
                // Réactiver tous les boutons rapides après 1 seconde
                setTimeout(() => {
                    quickButtons.forEach(btn => {
                        btn.disabled = false;
                        btn.classList.remove('bg-green-600');
                        btn.textContent = btn.textContent.replace(' ✓', '');
                    });
                }, 1000);
                
                // Message de succès discret
                showMessage(officeId, `✅ +${value} vote ajouté`, 'success');
            } else {
                // Erreur
                button.classList.remove('bg-blue-800');
                button.classList.add('bg-red-600');
                button.textContent = `+${value} ✗`;
                
                // Réactiver les boutons
                setTimeout(() => {
                    quickButtons.forEach(btn => {
                        btn.disabled = false;
                        btn.classList.remove('bg-red-600');
                        btn.textContent = btn.textContent.replace(' ✗', '');
                    });
                }, 2000);
                
                showMessage(officeId, `❌ Erreur: ${data.error}`, 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            button.classList.remove('bg-blue-800');
            button.classList.add('bg-red-600');
            button.textContent = `+${value} ✗`;
            
            setTimeout(() => {
                quickButtons.forEach(btn => {
                    btn.disabled = false;
                    btn.classList.remove('bg-red-600');
                    btn.textContent = btn.textContent.replace(' ✗', '');
                });
            }, 2000);
            
            showMessage(officeId, '❌ Erreur de connexion', 'error');
        });
    };

    // Fonction pour mettre à jour le taux de participation
    function updateParticipationRate(officeId, totalVotes, registeredVoters = null) {
        const participationRateElement = document.getElementById(`participationRate_${officeId}`);
        const progressBarElement = document.getElementById(`progressBar_${officeId}`);
        const progressTextElement = document.getElementById(`progressText_${officeId}`);
        
        if (!participationRateElement || !progressBarElement || !progressTextElement) {
            return;
        }
        
        // Utiliser registeredVoters si fourni, sinon le récupérer depuis le DOM
        let populationElectorale = registeredVoters;
        if (!populationElectorale) {
            try {
                populationElectorale = parseInt(document.querySelector(`#participationRate_${officeId}`).parentElement.parentElement.querySelector('.bg-white:last-child .text-lg').textContent);
            } catch (e) {
                console.warn('Impossible de récupérer la population électorale depuis le DOM');
                return;
            }
        }
        
        if (populationElectorale > 0) {
            const participationRate = Math.round((totalVotes / populationElectorale) * 100 * 10) / 10; // Arrondi à 1 décimale
            const progressPercentage = Math.min((totalVotes / populationElectorale) * 100, 100);
            
            // Mettre à jour l'affichage
            participationRateElement.textContent = participationRate + '%';
            progressTextElement.textContent = participationRate + '%';
            
            // Mettre à jour la barre de progression
            progressBarElement.style.width = progressPercentage + '%';
            
            // Changer la couleur de la barre selon le taux
            if (participationRate < 30) {
                progressBarElement.className = 'bg-gradient-to-r from-red-500 to-orange-500 h-2 rounded-full transition-all duration-500';
            } else if (participationRate < 70) {
                progressBarElement.className = 'bg-gradient-to-r from-yellow-500 to-orange-500 h-2 rounded-full transition-all duration-500';
            } else {
                progressBarElement.className = 'bg-gradient-to-r from-green-500 to-blue-500 h-2 rounded-full transition-all duration-500';
            }
        }
    }

    // Fonction pour sauvegarder le comptage (SEULEMENT pour la saisie directe)
    window.saveCount = function(officeId) {
        const saveBtn = document.getElementById(`saveBtn_${officeId}`);
        const saveBtnText = document.getElementById(`saveBtnText_${officeId}`);
        
        // Désactiver le bouton
        saveBtn.disabled = true;
        saveBtnText.textContent = 'Enregistrement...';
        
        // Récupérer les données
        const directInput = document.getElementById(`directInput_${officeId}`);
        const notes = document.getElementById(`notes_${officeId}`).value;
        
        // Vérifier qu'il y a une saisie directe
        if (!directInput.value || directInput.value === '') {
            showMessage(officeId, 'Veuillez saisir un nombre dans le champ "Nouveau total"', 'error');
            saveBtn.disabled = false;
            saveBtnText.textContent = 'Enregistrer';
            return;
        }
        
        const countValue = parseInt(directInput.value);
        const totalType = 'set_total';

        // Validation
        const currentTotal = parseInt(document.getElementById(`officeTotal_${officeId}`).textContent);
        if (totalType === 'set_total' && countValue < currentTotal) {
            showMessage(officeId, `Le nouveau total (${countValue}) ne peut pas être inférieur au total actuel (${currentTotal})`, 'error');
            saveBtn.disabled = false;
            saveBtnText.textContent = 'Enregistrer';
            return;
        }

        // Appel AJAX
        fetch(`/counting/increment/${officeId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                count_value: countValue,
                notes: notes,
                total_type: totalType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'affichage
                document.getElementById(`officeTotal_${officeId}`).textContent = data.total_today;
                document.getElementById(`lastCount_${officeId}`).textContent = 
                    `Mis à jour: ${data.last_count_time}`;
                
                // Mettre à jour le taux de participation avec les données du serveur
                updateParticipationRate(officeId, data.total_today, data.registered_voters);
                
                // Mettre à jour le minimum
                document.getElementById(`minTotal_${officeId}`).textContent = data.total_today;
                
                // Vider les champs
                document.getElementById(`directInput_${officeId}`).value = '';
                document.getElementById(`notes_${officeId}`).value = '';
                document.getElementById(`directInput_${officeId}`).min = data.total_today;
                
                // Mettre à jour les statistiques globales
                updateGlobalStats();
                
                // Message de succès
                showMessage(officeId, `✅ ${data.value_added} vote(s) ajouté(s) avec succès`, 'success');
                
                // Animation de succès
                saveBtn.classList.add('bg-green-800');
                saveBtnText.textContent = 'Enregistré !';
                
                setTimeout(() => {
                    saveBtn.classList.remove('bg-green-800');
                    saveBtn.disabled = false;
                    saveBtnText.textContent = 'Enregistrer';
                }, 2000);
            } else {
                showMessage(officeId, `❌ Erreur: ${data.error}`, 'error');
                saveBtn.disabled = false;
                saveBtnText.textContent = 'Enregistrer';
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showMessage(officeId, '❌ Erreur de connexion', 'error');
            saveBtn.disabled = false;
            saveBtnText.textContent = 'Enregistrer';
        });
    };

    // Fonction pour afficher les messages
    function showMessage(officeId, message, type) {
        const messageDiv = document.getElementById(`message_${officeId}`);
        messageDiv.textContent = message;
        messageDiv.className = `mt-2 text-center text-sm ${type === 'success' ? 'text-green-600' : 'text-red-600'}`;
        messageDiv.classList.remove('hidden');
        
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }

    // Fonction pour afficher l'historique
    window.showOfficeHistory = function(officeId) {
        const modal = document.getElementById('historyModal');
        const modalContent = document.getElementById('historyModalContent');
        const content = document.getElementById('historyContent');
        const officeName = document.getElementById('historyOfficeName');
        
        // Afficher le modal
        modal.classList.remove('hidden');
        
        // Animation
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        
        // Charger l'historique
        content.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-2xl text-blue-600"></i><p class="mt-2">Chargement de l\'historique...</p></div>';
        
        fetch(`/counting/history/${officeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    officeName.textContent = data.office_name;
                    
                    if (data.history.length > 0) {
                        content.innerHTML = `
                            <div class="space-y-4">
                                ${data.history.map(item => `
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-semibold text-gray-900">+${item.count_value} vote(s)</span>
                                            <span class="text-sm text-gray-500">${item.counted_at}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Par: ${item.counted_by}</span>
                                            ${item.notes ? `<span class="text-sm text-blue-600 italic">"${item.notes}"</span>` : ''}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                    } else {
                        content.innerHTML = '<div class="text-center py-8 text-gray-500"><i class="fas fa-history text-4xl mb-3"></i><p>Aucun historique disponible</p></div>';
                    }
                } else {
                    content.innerHTML = '<div class="text-center py-8 text-red-500"><i class="fas fa-exclamation-triangle text-4xl mb-3"></i><p>Erreur lors du chargement de l\'historique</p></div>';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                content.innerHTML = '<div class="text-center py-8 text-red-500"><i class="fas fa-exclamation-triangle text-4xl mb-3"></i><p>Erreur de connexion</p></div>';
            });
    };

    // Fonction pour fermer le modal
    window.closeHistoryModal = function() {
        const modal = document.getElementById('historyModal');
        const modalContent = document.getElementById('historyModalContent');
        
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    };

    // Fonction pour mettre à jour les statistiques globales
    function updateGlobalStats() {
        fetch('/counting/supervisor-stats')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalToday').textContent = data.total_today;
                    document.getElementById('totalCurrentHour').textContent = data.total_current_hour;
                    document.getElementById('totalOffices').textContent = data.total_offices;
                    document.getElementById('avgPerOffice').textContent = data.avg_per_office;
                }
            })
            .catch(error => console.error('Erreur stats:', error));
    }

    // Validation en temps réel des champs de saisie
    document.addEventListener('input', function(e) {
        if (e.target.id && e.target.id.startsWith('directInput_')) {
            const officeId = e.target.id.split('_')[1];
            const value = parseInt(e.target.value);
            const minValue = parseInt(e.target.min);
            
            if (value < minValue) {
                e.target.classList.add('border-red-500', 'focus:ring-red-500');
                e.target.classList.remove('border-gray-300', 'focus:ring-blue-500');
            } else {
                e.target.classList.remove('border-red-500', 'focus:ring-red-500');
                e.target.classList.add('border-gray-300', 'focus:ring-blue-500');
            }
        }
    });

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        updateGlobalStats();
        
        // Fermer le modal en cliquant sur le backdrop
        document.getElementById('historyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeHistoryModal();
            }
        });
    });

})();


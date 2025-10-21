// =====================================================
// Analytics Dashboard JavaScript
// =====================================================

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

function initializeDashboard() {
    // Charger les données initiales
    loadDashboardData();
    
    // Démarrer l'auto-refresh
    startAutoRefresh();
    
    // Event listeners
    document.getElementById('refreshBtn').addEventListener('click', function() {
        this.querySelector('i').classList.add('spinner');
        loadDashboardData().finally(() => {
            this.querySelector('i').classList.remove('spinner');
        });
    });
    
    document.getElementById('toggleAutoRefresh').addEventListener('click', toggleAutoRefresh);
    
    document.getElementById('electionSelector').addEventListener('change', function() {
        window.location.href = `/analytics/dashboard/${this.value}`;
    });
}

// =====================================================
// Chargement des données
// =====================================================

async function loadDashboardData() {
    try {
        showLoading();
        
        const response = await fetch(`/analytics/api/data/${electionId}`);
        const data = await response.json();
        
        // Mettre à jour tous les composants
        updateKPIs(data.global_totals);
        updateCandidateChart(data.candidate_results);
        updateRegionalChart(data.regional_participation);
        updateTrendsChart(data.trends);
        updateTopRegions(data.top_regions);
        updateAdditionalStats(data.additional_stats);
        
        // Mettre à jour l'indicateur de refresh
        updateRefreshIndicator(data.last_update);
        
        hideLoading();
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
        hideLoading();
        showNotification('error', 'Erreur lors du chargement des données');
    }
}

// =====================================================
// Mise à jour des KPIs
// =====================================================

function updateKPIs(totals) {
    // Électeurs inscrits
    document.getElementById('kpi-registered').textContent = formatNumber(totals.total_registered_voters || 0);
    
    // Votants
    document.getElementById('kpi-voters').textContent = formatNumber(totals.total_voters || 0);
    
    // Taux de participation
    const participationRate = totals.total_registered_voters > 0 
        ? ((totals.total_voters / totals.total_registered_voters) * 100).toFixed(2)
        : 0;
    document.getElementById('kpi-participation').textContent = participationRate + '%';
    
    // Suffrages exprimés (clé = valid_votes depuis ResultsAggregator)
    document.getElementById('kpi-valid').textContent = formatNumber(totals.valid_votes || 0);
    
    // Bulletins blancs
    document.getElementById('kpi-blank').textContent = formatNumber(totals.blank_votes || 0);
    
    // Bulletins nuls (clé = invalid_votes depuis ResultsAggregator)
    document.getElementById('kpi-invalid').textContent = formatNumber(totals.invalid_votes || 0);
    
    // Mettre à jour les sparklines
    updateSparklines(totals);
}

// =====================================================
// Graphiques ApexCharts
// =====================================================

function updateCandidateChart(candidates) {
    const options = {
        series: [{
            name: 'Votes',
            data: candidates.map(c => c.votes)
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: true
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                horizontal: true,
                distributed: true,
                dataLabels: {
                    position: 'top'
                }
            }
        },
        colors: candidates.map(c => c.color),
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return formatNumber(val);
            },
            offsetX: 30,
            style: {
                fontSize: '12px',
                colors: ['#333']
            }
        },
        xaxis: {
            categories: candidates.map(c => c.name),
            labels: {
                formatter: function(val) {
                    return formatNumber(val);
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        tooltip: {
            y: {
                formatter: function(val, { seriesIndex, dataPointIndex, w }) {
                    const candidate = candidates[dataPointIndex];
                    return `${formatNumber(val)} votes (${candidate.percentage}%)`;
                }
            }
        },
        legend: {
            show: false
        }
    };

    if (candidateChart) {
        candidateChart.updateOptions(options);
    } else {
        candidateChart = new ApexCharts(document.querySelector('#candidateResultsChart'), options);
        candidateChart.render();
    }
}

function updateRegionalChart(regional) {
    const sortedRegions = regional.sort((a, b) => b.participation_rate - a.participation_rate);
    
    const options = {
        series: [{
            name: 'Taux de participation',
            data: sortedRegions.map(r => r.participation_rate)
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: true
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '60%',
                distributed: false
            }
        },
        colors: ['#10b981'],
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val.toFixed(1) + '%';
            },
            style: {
                fontSize: '11px',
                colors: ['#fff']
            }
        },
        xaxis: {
            categories: sortedRegions.map(r => r.name),
            labels: {
                rotate: -45,
                style: {
                    fontSize: '11px'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Taux de participation (%)'
            },
            labels: {
                formatter: function(val) {
                    return val.toFixed(0) + '%';
                }
            }
        },
        tooltip: {
            y: {
                formatter: function(val, { dataPointIndex }) {
                    const region = sortedRegions[dataPointIndex];
                    return `${val.toFixed(2)}% (${formatNumber(region.total_voters)} / ${formatNumber(region.total_registered)})`;
                }
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: 'vertical',
                shadeIntensity: 0.5,
                gradientToColors: ['#84fab0'],
                opacityFrom: 0.9,
                opacityTo: 0.7,
            }
        }
    };

    if (regionalChart) {
        regionalChart.updateOptions(options);
    } else {
        regionalChart = new ApexCharts(document.querySelector('#regionalParticipationChart'), options);
        regionalChart.render();
    }
}

function updateTrendsChart(trends) {
    if (!trends || trends.length === 0) {
        document.getElementById('trendsChart').innerHTML = '<div class="text-center text-gray-500 py-20">Aucune donnée temporelle disponible</div>';
        return;
    }
    
    const options = {
        series: [{
            name: 'Taux de participation',
            data: trends.map(t => ({
                x: new Date(t.timestamp).getTime(),
                y: t.participation_rate
            }))
        }],
        chart: {
            type: 'area',
            height: 350,
            toolbar: {
                show: true
            },
            zoom: {
                enabled: true
            }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
            }
        },
        colors: ['#6366f1'],
        dataLabels: {
            enabled: false
        },
        xaxis: {
            type: 'datetime',
            labels: {
                datetimeFormatter: {
                    year: 'yyyy',
                    month: 'MMM yyyy',
                    day: 'dd MMM',
                    hour: 'HH:mm'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Taux de participation (%)'
            },
            labels: {
                formatter: function(val) {
                    return val.toFixed(1) + '%';
                }
            }
        },
        tooltip: {
            x: {
                format: 'dd MMM yyyy HH:mm'
            },
            y: {
                formatter: function(val, { dataPointIndex }) {
                    const trend = trends[dataPointIndex];
                    return `${val.toFixed(2)}% - ${trend.offices_reporting} bureaux`;
                }
            }
        }
    };

    if (trendsChart) {
        trendsChart.updateOptions(options);
    } else {
        trendsChart = new ApexCharts(document.querySelector('#trendsChart'), options);
        trendsChart.render();
    }
}

function updateSparklines(totals) {
    // Sparkline simple pour voter
    const votersSparklineOptions = {
        series: [{
            data: [totals.total_voters || 0]
        }],
        chart: {
            type: 'line',
            width: 96,
            height: 48,
            sparkline: {
                enabled: true
            }
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        colors: ['#10b981'],
        tooltip: {
            enabled: false
        }
    };
    
    // Créer ou mettre à jour les sparklines
    if (!sparklines.voters) {
        sparklines.voters = new ApexCharts(document.querySelector('#sparkline-voters'), votersSparklineOptions);
        sparklines.voters.render();
    }
}

// =====================================================
// Tableaux et Stats
// =====================================================

function updateTopRegions(topRegions) {
    const container = document.getElementById('topRegionsTable');
    
    if (!topRegions.top5 || topRegions.top5.length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500 py-4">Aucune donnée disponible</div>';
        return;
    }
    
    let html = '';
    topRegions.top5.forEach((region, index) => {
        const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '';
        html += `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                <div class="flex items-center space-x-3">
                    <span class="text-lg">${medal || (index + 1)}</span>
                    <div>
                        <p class="font-medium text-gray-900">${region.name}</p>
                        <p class="text-sm text-gray-600">${formatNumber(region.total_voters)} votants</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-green-600">${region.participation_rate}%</p>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateAdditionalStats(stats) {
    const container = document.getElementById('additionalStats');
    
    const html = `
        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <i class="fas fa-map-marker-alt text-blue-600"></i>
                <span class="text-gray-700">Lieux de vote</span>
            </div>
            <span class="font-bold text-gray-900">${formatNumber(stats.total_voting_places)}</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <i class="fas fa-inbox text-purple-600"></i>
                <span class="text-gray-700">Bureaux de vote</span>
            </div>
            <span class="font-bold text-gray-900">${formatNumber(stats.total_voting_offices)}</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle text-green-600"></i>
                <span class="text-gray-700">Bureaux ayant rapporté</span>
            </div>
            <span class="font-bold text-gray-900">${formatNumber(stats.offices_with_results)}</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-indigo-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <i class="fas fa-percentage text-indigo-600"></i>
                <span class="text-gray-700">Taux de remontée</span>
            </div>
            <span class="font-bold text-gray-900">${stats.reporting_rate}%</span>
        </div>
        <div class="flex items-center justify-between p-3 bg-pink-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <i class="fas fa-user-tie text-pink-600"></i>
                <span class="text-gray-700">Candidats</span>
            </div>
            <span class="font-bold text-gray-900">${formatNumber(stats.total_candidates)}</span>
        </div>
    `;
    
    container.innerHTML = html;
}

// =====================================================
// Auto-refresh et Countdown
// =====================================================

function startAutoRefresh() {
    if (!autoRefreshEnabled) return;
    
    // Refresh toutes les 30 secondes
    refreshInterval = setInterval(loadDashboardData, 30000);
    
    // Countdown
    startCountdown();
}

function stopAutoRefresh() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }
    if (countdownInterval) {
        clearInterval(countdownInterval);
        countdownInterval = null;
    }
}

function startCountdown() {
    countdownSeconds = 30;
    updateCountdownDisplay();
    
    countdownInterval = setInterval(() => {
        countdownSeconds--;
        updateCountdownDisplay();
        
        if (countdownSeconds <= 0) {
            countdownSeconds = 30;
        }
    }, 1000);
}

function updateCountdownDisplay() {
    document.getElementById('countdown').textContent = countdownSeconds + 's';
}

function toggleAutoRefresh() {
    autoRefreshEnabled = !autoRefreshEnabled;
    const btn = document.getElementById('toggleAutoRefresh');
    const status = document.getElementById('autoRefreshStatus');
    
    if (autoRefreshEnabled) {
        btn.textContent = 'Désactiver';
        status.innerHTML = '<div class="w-2 h-2 bg-green-500 rounded-full mr-2 pulse"></div><span class="text-sm text-gray-600">Auto-refresh activé</span>';
        startAutoRefresh();
    } else {
        btn.textContent = 'Activer';
        status.innerHTML = '<div class="w-2 h-2 bg-gray-400 rounded-full mr-2"></div><span class="text-sm text-gray-600">Auto-refresh désactivé</span>';
        stopAutoRefresh();
    }
}

function updateRefreshIndicator(lastUpdate) {
    const date = new Date(lastUpdate);
    document.getElementById('lastRefresh').textContent = date.toLocaleTimeString('fr-FR');
}

// =====================================================
// Utilitaires
// =====================================================

function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR').format(num);
}

function showLoading() {
    document.getElementById('loadingOverlay').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.add('hidden');
}

function showNotification(type, message) {
    // Simple notification (peut être amélioré avec une lib comme Toastify)
    alert(message);
}


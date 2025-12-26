@extends('AdminPanel.app')

@section('content')
<style>
/* Enhanced Card Styles */
.stat-card {
    transition: all 0.3s ease;
    border: none;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.stat-card .card-body {
    position: relative;
    z-index: 1;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%);
    z-index: 0;
}

.stat-icon {
    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
}

/* Chart Card Styles */
.chart-card {
    transition: all 0.3s ease;
    border: none;
}

.chart-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.chart-card .card-header {
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

/* Custom Animation */
@keyframes slideIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-slide-in {
    animation: slideIn 0.5s ease forwards;
    opacity: 0;
}

/* Delay animation for each card */
.animate-slide-in:nth-child(1) { animation-delay: 0.1s; }
.animate-slide-in:nth-child(2) { animation-delay: 0.2s; }
.animate-slide-in:nth-child(3) { animation-delay: 0.3s; }
.animate-slide-in:nth-child(4) { animation-delay: 0.4s; }

</style>

<div class="container-fluid px-4 py-5">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0 text-gray-800">{{ __('lang.dashboard') }}</h2>
        <div class="text-muted">{{ now()->format('l, F j, Y') }}</div>
    </div>

    <!-- Summary Cards Row -->
    <div class="row g-4 mb-5">
        <!-- Total Employees Card -->
        <div class="col-xl-3 col-md-6 animate-slide-in">
            <div class="card bg-primary bg-gradient text-white h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-4 fw-bold mb-1">{{ number_format($Employees) }}</div>
                            <div class="d-flex align-items-center">
                                <span>{{ __("lang.total_employees") }}</span>

                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Employees Card -->
        <div class="col-xl-3 col-md-6 animate-slide-in">
            <div class="card bg-success bg-gradient text-white h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-4 fw-bold mb-1">{{ number_format($active_Employees) }}</div>
                            <div class="d-flex align-items-center">
                                <span>{{ __("lang.active_employee") }}</span>

                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-check fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flights Card -->
        <div class="col-xl-3 col-md-6 animate-slide-in">
            <div class="card bg-warning bg-gradient text-white h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-4 fw-bold mb-1">{{ number_format($flights) }}</div>
                            <div class="d-flex align-items-center">
                                <span>{{ __("lang.flights") }}</span>

                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-plane fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cars Card -->
        <div class="col-xl-3 col-md-6 animate-slide-in">
            <div class="card bg-info bg-gradient text-white h-100 stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-4 fw-bold mb-1">{{ number_format($cars) }}</div>
                            <div class="d-flex align-items-center">
                                <span>{{ __("lang.cars") }}</span>

                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-car fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4">
        <!-- Employee Chart -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100 chart-card">
                <div class="card-header bg-light py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-dark">{{ __("lang.employee_stats") }}</h5>
                        <div class="dropdown">

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="employeeChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- General Stats Chart -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100 chart-card">
                <div class="card-header bg-light py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-dark">{{ __("lang.general_stats") }}</h5>
                        <div class="dropdown">

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="generalStatsChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Chart.js Global Configuration
    Chart.defaults.font.family = "'Poppins', 'Helvetica', 'sans-serif'";
    Chart.defaults.font.size = 13;
    Chart.defaults.plugins.legend.position = 'bottom';
    Chart.defaults.plugins.tooltip.padding = 12;
    Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(0,0,0,0.8)';
    Chart.defaults.plugins.tooltip.titleColor = '#fff';
    Chart.defaults.plugins.tooltip.bodyColor = '#fff';
    Chart.defaults.plugins.tooltip.displayColors = false;

    // Employee Chart
    const employeeCtx = document.getElementById('employeeChart').getContext('2d');
    new Chart(employeeCtx, {
        type: 'doughnut',
        data: {
            labels: ['{{ __("lang.active_employee") }}', '{{ __("lang.inactive_employee") }}'],
            datasets: [{
                data: [{{ $active_Employees }}, {{ $inactive_Employees }}],
                backgroundColor: [
                    'rgba(25, 135, 84, 0.9)',
                    'rgba(220, 53, 69, 0.9)'
                ],
                borderColor: '#ffffff',
                borderWidth: 2,
                borderRadius: 5,
                spacing: 5,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed.toLocaleString();
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true,
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });

    // General Stats Chart
    const generalCtx = document.getElementById('generalStatsChart').getContext('2d');
    new Chart(generalCtx, {
        type: 'bar',
        data: {
            labels: [
                '{{ __("lang.admins") }}',
                '{{ __("lang.flights") }}',
                '{{ __("lang.cars") }}',
                '{{ __("lang.cities") }}',
                '{{ __("lang.airports") }}',
                '{{ __("lang.airlines") }}'
            ],
            datasets: [{
                label: '{{ __("lang.total_count") }}',
                data: [
                    {{ $users }},
                    {{ $flights }},
                    {{ $cars }},
                    {{ $cities }},
                    {{ $airports }},
                    {{ $airlines }}
                ],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.85)',  // Primary
                    'rgba(25, 135, 84, 0.85)',   // Success
                    'rgba(255, 193, 7, 0.85)',   // Warning
                    'rgba(220, 53, 69, 0.85)',   // Danger
                    'rgba(13, 202, 240, 0.85)',  // Info
                    'rgba(108, 117, 125, 0.85)'  // Secondary
                ],
                borderColor: 'white',
                borderWidth: 2,
                borderRadius: 8,
                maxBarThickness: 50
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });
});
</script>
@endsection

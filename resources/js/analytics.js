// Advanced Analytics with Chart.js
// This file contains all chart configurations for the admin dashboard

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all charts when DOM is loaded
    initRevenueChart();
    initBookingsChart();
    initUsersChart();
    initOfficesChart();
    initServicesChart();
});

// Revenue Chart (Income vs Expense)
function initRevenueChart() {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;

    const chartData = getChartData('revenue');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'الدخل',
                    data: chartData.income,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'المصروفات',
                    data: chartData.expense,
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    rtl: true
                },
                title: {
                    display: true,
                    text: 'الدخل والمصروفات (آخر 6 أشهر)',
                    rtl: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' ر.س';
                        }
                    }
                }
            }
        }
    });
}

// Bookings Chart (by status)
function initBookingsChart() {
    const ctx = document.getElementById('bookingsChart');
    if (!ctx) return;

    const chartData = getChartData('bookings');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['معلق', 'مؤكد', 'مكتمل', 'ملغي'],
            datasets: [{
                data: chartData,
                backgroundColor: [
                    '#F59E0B',
                    '#3B82F6',
                    '#10B981',
                    '#EF4444'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    rtl: true
                },
                title: {
                    display: true,
                    text: 'حجوزات حسب الحالة',
                    rtl: true
                }
            }
        }
    });
}

// Users Chart (by role)
function initUsersChart() {
    const ctx = document.getElementById('usersChart');
    if (!ctx) return;

    const chartData = getChartData('users');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['شركات', 'موظفين', 'مديرين'],
            datasets: [{
                label: 'عدد المستخدمين',
                data: chartData,
                backgroundColor: [
                    '#3B82F6',
                    '#10B981',
                    '#8B5CF6'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'المستخدمين حسب الدور',
                    rtl: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Offices Chart (most booked)
function initOfficesChart() {
    const ctx = document.getElementById('officesChart');
    if (!ctx) return;

    const chartData = getChartData('offices');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'عدد الحجوزات',
                data: chartData.values,
                backgroundColor: '#6366F1',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'أكثر المكاتب حجزاً',
                    rtl: true
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Services Chart (most used)
function initServicesChart() {
    const ctx = document.getElementById('servicesChart');
    if (!ctx) return;

    const chartData = getChartData('services');
    
    new Chart(ctx, {
        type: 'polarArea',
        data: {
            labels: chartData.labels,
            datasets: [{
                data: chartData.values,
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    rtl: true
                },
                title: {
                    display: true,
                    text: 'الخدمات الأكثر استخداماً',
                    rtl: true
                }
            }
        }
    });
}

// Helper function to get chart data from server or use default data
function getChartData(type) {
    // Try to get data from window.chartData (passed from server)
    if (window.chartData && window.chartData[type]) {
        console.log('Chart data for', type, ':', window.chartData[type]);
        return window.chartData[type];
    }
    
    // Try to get data from data attributes on the canvas element
    const canvas = document.getElementById(type + 'Chart');
    if (canvas && canvas.dataset.chartData) {
        return JSON.parse(canvas.dataset.chartData);
    }
    
    console.warn('No chart data found for:', type, 'Using default data');
    
    // Return default data if no data available
    switch(type) {
        case 'revenue':
            return {
                labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'],
                income: [15000, 20000, 18000, 25000, 22000, 30000],
                expense: [8000, 10000, 9000, 12000, 11000, 15000]
            };
        case 'bookings':
            return [15, 45, 80, 10];
        case 'users':
            return [25, 50, 3];
        case 'offices':
            return {
                labels: ['مكتب الرياض الرئيسي', 'مكتب جدة التجاري', 'مكتب الدمام', 'قاعة الاجتماعات الكبرى'],
                values: [45, 38, 25, 20]
            };
        case 'services':
            return {
                labels: ['استقبال', 'طباعة', 'إنترنت', 'تموين', 'دعم فني', 'نقل'],
                values: [35, 28, 45, 20, 15, 10]
            };
        default:
            return {};
    }
}

// Refresh chart data (can be called periodically)
function refreshCharts() {
    // Fetch new data from server
    fetch('/api/analytics/data')
        .then(response => response.json())
        .then(data => {
            // Update all charts with new data
            // This would need to be implemented based on your API structure
            console.log('Charts refreshed with new data:', data);
        })
        .catch(error => {
            console.error('Error refreshing charts:', error);
        });
}

// Auto-refresh charts every 5 minutes (optional)
// setInterval(refreshCharts, 300000);

import Chart from 'chart.js/auto';

/**
 * Admin dashboard charts.
 * Chart.js ab local bundle se aata hai (CDN par depend nahi karta),
 * is liye "Chart is not defined" wala error nahi aayega — internet
 * na ho tab bhi charts render honge.
 * Data dashboard view ke #dashboard-chart-data JSON se milta hai.
 */
function chartData() {
    const el = document.getElementById('dashboard-chart-data');
    if (!el) return null;

    try {
        return JSON.parse(el.textContent);
    } catch (e) {
        return null;
    }
}

const data = chartData();

if (data) {
    // ===== Sales vs Purchases (7 Days) =====
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        const salesData = data.salesChart || [];
        const purchasesData = data.purchasesChart || [];

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: salesData.map(d => d.label),
                datasets: [
                    {
                        label: 'Sales',
                        data: salesData.map(d => d.amount),
                        borderColor: '#22d3ee',
                        backgroundColor: 'rgba(34, 211, 238, 0.1)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#22d3ee',
                        pointBorderColor: '#0f0d14',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                    },
                    {
                        label: 'Purchases',
                        data: purchasesData.map(d => d.amount),
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#f97316',
                        pointBorderColor: '#0f0d14',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { color: '#94a3b8', font: { size: 11 }, usePointStyle: true, pointStyle: 'circle' },
                    },
                    tooltip: {
                        backgroundColor: '#0f0d14',
                        borderColor: '#22d3ee',
                        borderWidth: 1,
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        callbacks: {
                            label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString(),
                        },
                    },
                },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => 'Rs ' + v.toLocaleString() },
                    },
                },
            },
        });
    }

    // ===== Monthly Sales vs Purchases =====
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        const monthly = data.monthlyChart || [];

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: monthly.map(d => d.label),
                datasets: [
                    {
                        label: 'Sales',
                        data: monthly.map(d => d.sales),
                        backgroundColor: 'rgba(34, 211, 238, 0.7)',
                        borderColor: '#22d3ee',
                        borderWidth: 2,
                        borderRadius: 6,
                    },
                    {
                        label: 'Purchases',
                        data: monthly.map(d => d.purchases),
                        backgroundColor: 'rgba(249, 115, 22, 0.7)',
                        borderColor: '#f97316',
                        borderWidth: 2,
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { color: '#94a3b8', font: { size: 11 }, usePointStyle: true, pointStyle: 'circle' },
                    },
                    tooltip: {
                        backgroundColor: '#0f0d14',
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString(),
                        },
                    },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => 'Rs ' + v.toLocaleString() },
                    },
                },
            },
        });
    }

    // ===== Category Doughnut =====
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const categories = data.categoryChart || [];
        const colors = ['#8b5cf6', '#22d3ee', '#10b981', '#f59e0b', '#ef4444', '#ec4899'];

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categories.map(d => d.label),
                datasets: [{
                    data: categories.map(d => d.count),
                    backgroundColor: colors.slice(0, categories.length),
                    borderColor: '#0f0d14',
                    borderWidth: 3,
                    hoverOffset: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94a3b8', font: { size: 11 }, padding: 10,
                            usePointStyle: true, pointStyle: 'circle',
                        },
                    },
                    tooltip: {
                        backgroundColor: '#0f0d14',
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
                        padding: 12,
                    },
                },
            },
        });
    }
}

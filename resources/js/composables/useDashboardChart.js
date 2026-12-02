import { computed } from 'vue';
import {
    BarController,
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

// Register required controllers and elements explicitly so Vite tree-shaking keeps mixed Bar+Line charts working.
ChartJS.register(
    CategoryScale,
    LinearScale,
    BarController,
    BarElement,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
    Legend,
);

/**
 * Build reactive Chart.js data and dual-axis options for daily ad spend vs. acquired leads.
 *
 * @param {import('vue').Ref<Array<{date: string, label: string, spend_cents: number, leads_count: number}>>} seriesRef
 */
export function useDashboardChart(seriesRef) {
    const chartData = computed(() => {
        const items = seriesRef.value ?? [];

        return {
            labels: items.map((item) => item.label),
            datasets: [
                {
                    type: 'bar',
                    label: 'Advertentiebudget (€)',
                    data: items.map((item) => Number((item.spend_cents / 100).toFixed(2))),
                    backgroundColor: 'rgba(79, 70, 229, 0.25)',
                    borderColor: 'rgb(79, 70, 229)',
                    borderWidth: 1,
                    borderRadius: 4,
                    yAxisID: 'ySpend',
                    order: 2,
                },
                {
                    type: 'line',
                    label: 'Kandidaten',
                    data: items.map((item) => item.leads_count),
                    borderColor: 'rgb(16, 185, 129)',
                    backgroundColor: 'rgb(16, 185, 129)',
                    borderWidth: 2.5,
                    tension: 0.3,
                    pointRadius: 3,
                    yAxisID: 'yLeads',
                    order: 1,
                },
            ],
        };
    });

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label(context) {
                        if (context.dataset.yAxisID === 'ySpend') {
                            const formatted = new Intl.NumberFormat('nl-BE', {
                                style: 'currency',
                                currency: 'EUR',
                            }).format(context.parsed.y ?? 0);

                            return `${context.dataset.label}: ${formatted}`;
                        }

                        return `${context.dataset.label}: ${context.parsed.y ?? 0}`;
                    },
                },
            },
        },
        scales: {
            ySpend: {
                type: 'linear',
                position: 'left',
                beginAtZero: true,
                ticks: {
                    callback: (value) => `€${value}`,
                },
            },
            yLeads: {
                type: 'linear',
                position: 'right',
                beginAtZero: true,
                grid: {
                    drawOnChartArea: false,
                },
                ticks: {
                    precision: 0,
                },
            },
        },
    };

    return {
        chartData,
        chartOptions,
    };
}
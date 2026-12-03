import { computed } from 'vue';
import {
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

ChartJS.register(
    CategoryScale,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
    Legend,
);

/**
 * Build reactive Chart.js data and options for daily GA4 website users and sessions.
 *
 * @param {import('vue').Ref<Array<{date: string, label: string, users: int, sessions: int, conversions: int}>>} seriesRef
 */
export function useAnalyticsChart(seriesRef) {
    const analyticsChartData = computed(() => {
        const items = seriesRef.value ?? [];

        return {
            labels: items.map((item) => item.label),
            datasets: [
                {
                    label: 'Bezoekers (Users)',
                    data: items.map((item) => item.users),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 2.5,
                },
                {
                    label: 'Sessies',
                    data: items.map((item) => item.sessions),
                    borderColor: 'rgb(168, 85, 247)',
                    backgroundColor: 'rgba(168, 85, 247, 0.15)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 2.5,
                },
            ],
        };
    });

    const analyticsChartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                },
            },
        },
    };

    return {
        analyticsChartData,
        analyticsChartOptions,
    };
}
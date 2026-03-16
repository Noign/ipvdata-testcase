<div x-data="chartComponent(@js($chartData))" x-init="initChart()">
    <div id="chart-container" style="height: 400px;"></div>
</div>
<script>
    function chartComponent(initialData) {
        return {
            chart: null,
            categories: initialData.categories || [],
            seriesData: initialData.series || [],

            initChart() {
                this.chart = Highcharts.chart('chart-container', {
                    chart: { type: 'column' },
                    title: { text: 'Omzet per week' },
                    xAxis: { categories: this.categories },
                    yAxis: { title: { text: '€ Omzet' } },
                    plotOptions: { series: { stacking: 'normal' } },
                    accessibility: {
                        enabled: false,
                    },
                    series: this.seriesData
                });
            },

            updateData() {
                if (this.chart) this.chart.reflow();
            }
        }
    }
</script>

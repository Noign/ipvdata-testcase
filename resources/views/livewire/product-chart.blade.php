<div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">
    <h1 class="text-2xl font-bold">Test case IPV Data</h1>


    <div class="border-1 rounded-2xl grid p-4 grid-cols-3 gap-4 my-4">
        <div>
            <label>Kies je product:</label>
            <div class="mt-2 grid grid-cols-1">
                <select wire:model.live="productId"  id="productId" name="productId" class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-1.5 pl-3 pr-8 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-600 sm:text-sm/6 ">
                    <option value="1">Coca Cola Regular</option>
                    <option value="2">Coca Cola Zero</option>
                    <option value="3">Fanta</option>
                    <option value="4">Fanta Zero</option>
                </select>
                <svg viewBox="0 0 16 16" fill="currentColor" data-slot="icon" aria-hidden="true" class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end text-gray-500 sm:size-4 dark:text-gray-400">
                    <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                </svg>
            </div>
{{--            <select wire:model.live="productId" class="ml-2 p-2 border">--}}
{{--                <option value="1">Coca Cola Regular</option>--}}
{{--                <option value="2">Coca Cola Zero</option>--}}
{{--                <option value="3">Fanta</option>--}}
{{--                <option value="4">Fanta Zero</option>--}}
{{--            </select>--}}
        </div>

        <div class="d-flex col-span-2 grid grid-cols-2 gap-4">
            <div>
                <label for="dateFrom" class="block text-sm/6 font-medium text-gray-900 ">Van</label>
                <div class="mt-2">
                    <input id="dateFrom" type="date" wire:model.live="dateFrom" name="vanaf" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 " />
                </div>
            </div>

            <div>
                <label for="dateTo" class="block text-sm/6 font-medium text-gray-900 ">Tot</label>
                <div class="mt-2">
                    <input id="dateTo" type="date" wire:model.live="dateTo" name="tot" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 " />
                </div>
            </div>
        </div>

        <div class="col-span-3">
            <button wire:click="setDefaultDateRange" type="button" class="w-full rounded bg-indigo-600 p-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Filteren</button>
        </div>
    </div>

{{--    <button wire:click="refreshData" class="btn btn-primary mb-3">--}}
{{--        Data vernieuwen--}}
{{--    </button>--}}

    <div x-data="chartComponent(@js($chartData))" wire:ignore.self x-init="initChart()">
        <div id="chart-container" style="height: 400px;"></div>
    </div>
</div>

<script src="https://code.highcharts.com/highcharts.js"></script>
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
                    series: this.seriesData
                });
            },

            updateData() {
                if (this.chart) this.chart.reflow();
            }
        }
    }
</script>

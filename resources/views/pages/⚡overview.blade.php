<?php

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

new class extends Component
{
    public int $productId = 1;

    public ?string $dateTo = null;
    public ?string $dateFrom = null;

    public array $chartData = [];

    public function mount(int $productId = 1): void
    {
        $this->productId = $productId;
        $this->setDefaultDateRange();
    }

    public function setDefaultDateRange($from = null, $to = null): void
    {
        if ($from === null){
            $from = Carbon::now()->subDays(7)->format('Y-m-d');
        }

        if ($to === null){
            $to = Carbon::now()->format('Y-m-d');
        }

        $this->dateTo = $to;
        $this->dateFrom = $from;
    }

    public function loadChartData(): void
    {
        $format = '%Y-%m-%d';
        $query = DB::table('scraped_products')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '$format') as period_label"),
                DB::raw('SUM(basic_sales) as basic_total'),
                DB::raw('SUM(bonus_sales) as bonus_total')
            )
            ->where('product_id', $this->productId);

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $query->groupBy('period_label')
            ->orderBy('period_label')
            ->get()
            ->keyBy('period_label')
            ->map(function ($row) {
                return [
                    'basic' => (int)$row->basic_total,
                    'bonus' => (int)$row->bonus_total
                ];
            })
            ->toArray();

        $rows = $query->get();

        $this->chartData = [
            'categories' => $rows->pluck('period_label')->toArray(),
            'series' => [
                [
                    'name' => 'Basic Sales',
                    'data' => $rows->pluck('basic_total')->map(fn($v) => intval($v) / 100)->toArray()
                ],
                [
                    'name' => 'Bonus Sales',
                    'data' => $rows->pluck('bonus_total')->map(fn($v) => intval($v) / 100)->toArray()
                ]

            ]
        ];
    }
};
?>
<div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">
    <div>
        <h1 class="text-2xl font-bold">Test case IPV Data</h1>

        <div class="border-1 rounded-2xl grid p-4 grid-cols-3 gap-4 my-4">
            <div>
                <label>Kies je product:</label>
                <div class="mt-2 grid grid-cols-1">
                    <select wire:model.live="productId" id="productId" name="productId" class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-1.5 pl-3 pr-8 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-600 sm:text-sm/6 ">
                        <option value="1">Coca Cola Regular 1.5L</option>
                        <option value="2">Coca Cola Zero 1.5L</option>
                        <option value="3">Fanta 1.5L</option>
                        <option value="4">Fanta Zero 1.5L</option>
                    </select>
                    <svg viewBox="0 0 16 16" fill="currentColor" data-slot="icon" aria-hidden="true" class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end text-gray-500 sm:size-4 dark:text-gray-400">
                        <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                    </svg>
                </div>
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

            <div class="col-span-3 ">
                <button wire:click="loadChartData()" type="button" class="w-full rounded bg-indigo-600 p-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer">Filteren</button>
            </div>
        </div>

        <livewire:product-chart />
    </div>
</div>

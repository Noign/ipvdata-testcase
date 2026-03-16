<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ProductChart extends Component
{
    public int $productId = 1;
    public string $period = 'week';

    public ?string $dateTo = null;
    public ?string $dateFrom = null;

    protected array $chartData = [];  // Niet public!

    public function mount(int $productId = 1): void
    {
        $this->productId = $productId;
        $this->setDefaultDateRange();
        $this->loadChartData();
    }

    protected function setDefaultDateRange(): void
    {
        $today = Carbon::now();

        $this->dateTo = $today->format('Y-m-d');
        $this->dateFrom = $today->subDays(7)->format('Y-m-d');
    }

    public function updatedDateFrom(): void
    {
        $this->loadChartData();
    }

    public function updatedDateTo(): void
    {
        $this->loadChartData();
    }

    public function updatedProductId(): void
    {
        $this->loadChartData();
    }

    public function updatedPeriod(): void
    {
        $this->loadChartData();
    }

    public function refreshData(): void
    {
        $this->loadChartData();
    }

    protected function loadChartData(): void
    {
        $format = '%Y-%m-%d';
        $query = DB::table('scraped_products')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '$format') as period_label"),
                DB::raw('SUM(basic_sales) as basic_total'),
                DB::raw('SUM(bonus_sales) as bonus_total')
            )
            ->where('product_id', $this->productId);

        // Datum range filter
        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $rawData = $query->groupBy('period_label')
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
                    'data' => $rows->pluck('basic_total')->map(fn($v) => intval($v))->toArray()
                ],
                [
                    'name' => 'Bonus Sales',
                    'data' => $rows->pluck('bonus_total')->map(fn($v) => intval($v))->toArray()
                ]
            ]
        ];


    }

    public function render()
    {
        return view('livewire.product-chart', [
            'chartData' => $this->chartData  // Alleen via render!
        ]);
    }
}

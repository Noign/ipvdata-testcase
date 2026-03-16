<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ProductChart extends Component
{
    public int $productId = 1;

    public ?string $dateTo = null;
    public ?string $dateFrom = null;

    public array $chartData = [];

    public function mount(int $productId = 1): void
    {
        $this->productId = $productId;
        $this->setDefaultDateRange();
        $this->loadChartData();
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

    public function refreshData(): void
    {
        $this->loadChartData();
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
            'series' => [
                [
                    'name' => 'Basic Sales',
                    'data' => $rows->pluck('basic_total')->map(fn($v) => intval($v) / 100)->toArray()
                ],
                [
                    'name' => 'Bonus Sales',
                    'data' => $rows->pluck('bonus_total')->map(fn($v) => intval($v) / 100)->toArray()
                ]
            ],
            'productId' => $this->productId,
            'categories' => $rows->pluck('period_label')->toArray()
        ];
    }

    public function render()
    {
        return view('livewire.product-chart', [
            'chartData' => $this->chartData
        ]);
    }
}

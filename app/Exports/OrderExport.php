<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrderExport implements FromCollection, WithHeadings, WithMapping 
{
    private $orders;

    public function __construct($orders) {
        $this->orders = $orders;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        
        return $this->orders;
    }
    public function headings(): array {
        // colum name
        
        return [
            "ID",
            "Customer name",
            "Address",
            "Total price",
            "Status"
        ];
    }
    public function map($order): array {
        return [
            $order->id,
            $order->customer_name,
            $order->address,
            $order->total_price,
            $order->status
        ];
    }
}

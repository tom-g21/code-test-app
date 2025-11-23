<?php

namespace App\Exports;

use App\Models\SystemWideParts;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

class SystemWidePartsExport implements FromCollection, WithHeadings, WithMapping, WithCustomCsvSettings
{
    public function collection()
    {
        return SystemWideParts::all();
    }

    public function headings(): array
    {
        return [
            'Active',
            'Part Type',
            'Manufacturer',
            'Model Number',
            'List Price',
        ];
    }

    public function map($part): array
    {
        return [
            $part->active,
            $part->part_type,
            $part->manufacturer,
            $part->model_number,
            $part->list_price,
        ];
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ',',
            'enclosure' => '"',
            'line_ending' => "\r\n",
            'use_bom' => false,
            'include_separator_line' => false,
        ];
    }
}

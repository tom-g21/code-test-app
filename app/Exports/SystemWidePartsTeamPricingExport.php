<?php

namespace App\Exports;

use App\Models\SystemWideParts;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

class SystemWidePartsTeamPricingExport implements FromCollection, WithHeadings, WithMapping, WithCustomCsvSettings
{

    protected $teamId;
    public function __construct($teamId)
    {
        $this->teamId = $teamId;
    }

    public function collection()
    {
        return SystemWideParts::with(['teamPricing' => fn($query) =>
            $query->where('team_id', $this->teamId)
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Part Type',
            'Manufacturer',
            'Model Number',
            'List Price',
            'Multiplier',
            'Static Price',
        ];
    }

    public function map($part): array
    {
        return [
            $part->part_type,
            $part->manufacturer,
            $part->model_number,
            $part->list_price,
            $part->teamPricing?->multiplier ?? null,
            $part->teamPricing?->static_price ?? null,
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

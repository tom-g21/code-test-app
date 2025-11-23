<?php

namespace App\Imports;

use App\Models\SystemWideParts;
use App\Models\TeamPricing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class SystemWidePartsTeamPricingImport implements ToCollection, WithHeadingRow, WithChunkReading, WithBatchInserts, ShouldQueue
{

    protected $teamId;
    public function __construct($teamId)
    {
        $this->teamId = $teamId;
    }
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $systemWidePart = SystemWideParts::where('manufacturer', $row['manufacturer'])
                ->where('model_number', $row['model_number'])
                ->first();

            if ($systemWidePart) {
                TeamPricing::updateOrCreate(
                    [
                        'system_wide_part_id' => $systemWidePart->id,
                        'team_id' => $this->teamId,
                    ],
                    [
                        'multiplier' => $row['multiplier'],
                        'static_price' => $row['static_price'],
                        'team_price' => $row['multiplier'] ? $row['list_price'] * $row['multiplier'] : $row['static_price'],
                    ]
                );
            }
        }
    }


    public function chunkSize(): int
    {
        return 500;
    }

    public function batchSize(): int
    {
        return 500;
    }
}

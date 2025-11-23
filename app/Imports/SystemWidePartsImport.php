<?php

namespace App\Imports;

use App\Models\SystemWideParts;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class SystemWidePartsImport implements ToCollection, WithHeadingRow, WithChunkReading, WithBatchInserts, ShouldQueue
{
    public function collection(Collection $rows)
    {
        $data = $rows->map(fn($row) => [
            'active' => $row['active'],
            'part_type' => $row['part_type'],
            'manufacturer' => $row['manufacturer'],
            'model_number' => $row['model_number'],
            'list_price' => $row['list_price'],
        ])->toArray();

        if (!empty($data)) {
            SystemWideParts::upsert(
                $data,
                ['manufacturer', 'model_number'],
                ['active', 'part_type', 'list_price']
            );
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

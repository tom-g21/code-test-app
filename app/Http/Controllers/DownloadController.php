<?php

namespace App\Http\Controllers;

use App\Exports\SystemWidePartsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function systemWideParts()
    {
        $fileName = 'system-wide-parts-' . now()->format('Y-m-d-His') . '.csv';
        $filePath = 'exports/' . $fileName;

        // Save the CSV to storage
        Excel::store(
            new SystemWidePartsExport,
            $filePath,
            'local',
            \Maatwebsite\Excel\Excel::CSV
        );

        return response()->json(['filename' => $fileName]);
    }

    public function downloadFile($filename) {

        $filePath = 'exports/' . $filename;

        return response()->download(
            Storage::disk('local')->path($filePath),
            $filename,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        )->deleteFileAfterSend(true);
    }
}

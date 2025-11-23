<?php

namespace App\Http\Controllers;

use App\Exports\SystemWidePartsTeamPricingExport;
use App\Imports\SystemWidePartsTeamPricingImport;
use App\Models\AssignParts;
use App\Models\SystemWideParts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class TeamAdminController extends Controller
{
    public function assignParts(Request $request)
    {
        $userId = $request->member;
        $partIds = $request->parts;

        collect($partIds)->each(function ($partId) use ($userId) {
            AssignParts::updateOrCreate(
                [
                    'user_id' => $userId,
                    'system_wide_part_id' => $partId,
                ],
                [
                    'updated_at' => now(),
                ]
            );
        });

        return response()->json(['message' => 'Parts assigned successfully']);
    }

    public function updatePartPricing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {

            Excel::import(new SystemWidePartsTeamPricingImport(auth()->user()->team_id), $request->file('file'));

            return response()->json(['message' => 'File uploaded successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to upload file: ' . $e->getMessage()], 500);
        }
    }

    public function downloadTeamPrice()
    {
        $teamId = auth()->user()->team_id;

        $fileName = 'system-wide-parts-' . now()->format('Y-m-d-His') . '.csv';
        $filePath = 'exports/' . $fileName;

        // Save the CSV to storage
        Excel::store(
            new SystemWidePartsTeamPricingExport($teamId),
            $filePath,
            'local',
            \Maatwebsite\Excel\Excel::CSV
        );

        return response()->json(['filename' => $fileName]);
    }

}

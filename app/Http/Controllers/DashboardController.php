<?php

namespace App\Http\Controllers;

use App\Models\SystemWideParts;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $authUser = auth()->user();

        $isSysAd = $authUser->roles()->whereIn('name', ['system_admin'])->exists();

        if ($isSysAd) {
            $teams = Team::all();
            return response()->json(['teams' => $teams]);
        }

        $isTeamAd = $authUser->roles()->whereIn('name', ['team_admin'])->exists();

        if ($isTeamAd) {
            $systemWideParts = SystemWideParts::get();
            $teamMember = Team::whereId($authUser->team_id)
                ->with(['members' => function ($query) {
                    $query->whereHas('roles', function ($roleQuery) {
                        $roleQuery->where('name', 'team_member');
                    });
                }])
                ->first();


            return response()->json([
                'systemWideParts' => $systemWideParts,
                'team' => $teamMember->members,
            ]);
        }

        $memberParts = $authUser->assignParts()
            ->with([
                'systemWidePart',
                'systemWidePart.teamPricing' => function ($query) use ($authUser) {
                    $query->where('team_id', $authUser->team_id);
                }
            ])
            ->get()
            ->map(function ($assignPart) {
                return [
                    'part_type' => $assignPart->systemWidePart->part_type,
                    'manufacturer' => $assignPart->systemWidePart->manufacturer,
                    'model_number' => $assignPart->systemWidePart->model_number,
                    'list_price' => $assignPart->systemWidePart->list_price,
                    'multiplier' => $assignPart->systemWidePart->teamPricing?->multiplier ?? null,
                    'static_price' => $assignPart->systemWidePart->teamPricing?->static_price ?? null,
                    'team_price' => $assignPart->systemWidePart->teamPricing?->team_price ?? null,
                ];
            });

        return response()->json(['memberParts' => $memberParts]);

    }
}

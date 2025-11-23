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
            $teamMember = Team::whereId($authUser->team_id)->with('members')->first();

            return response()->json([
                'systemWideParts' => $systemWideParts,
                'team' => $teamMember->members,
            ]);
        }

        $memberParts = $authUser->assignParts()->get();

        return response()->json(['memberParts' => $memberParts]);

    }
}

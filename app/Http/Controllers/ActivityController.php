<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Team;
use App\Models\User;

class ActivityController extends Controller
{
    public function index()
    {
        $hackathons = Hackathon::orderBy('start_time', 'desc')->get();
        $teams = Team::with('members')->orderBy('created_at', 'desc')->get();
        $participantsCount = User::where('role', 'participant')->count();

        return view('activity', compact('hackathons', 'teams', 'participantsCount'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $hackathons = Hackathon::where('status', '!=', 'draft')->orderBy('start_time')->get();
        $stats = [
            'active_hackathons' => Hackathon::where('status', 'in_progress')->count(),
            'archived'          => Hackathon::where('status', 'finished')->count(),
            'participants'      => User::where('role', 'participant')->count(),
            'teams'             => Team::count(),
        ];
        return view('home', compact('hackathons', 'stats'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.hackathons');
        }
        if ($user && $user->isJury()) {
            return redirect()->route('jury.index');
        }
        if ($user && $user->isParticipant()) {
            return redirect()->route('team.index');
        }
        return redirect()->route('home');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:participant')->only(['index', 'store', 'join', 'kick']);
    }

    public function index()
    {
        $user = Auth::user();
        $team = $user->team;
        $isCaptain = $team && $team->captain_id === $user->id;
        $members = $team ? $team->members : collect();
        return view('team.index', compact('team', 'isCaptain', 'members'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->team) {
            return back()->withErrors(['name' => 'Вы уже состоите в команде.']);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('teams', 'name')],
        ]);

        $inviteCode = strtoupper(substr(sha1(uniqid('', true)), 0, 6));

        DB::transaction(function () use ($user, $request, $inviteCode) {
            $team = Team::create([
                'name'       => $request->name,
                'invite_code'=> $inviteCode,
                'captain_id' => $user->id,
            ]);
            $user->update(['team_id' => $team->id]);
        });

        return redirect()->route('team.index')->with('success', 'Команда «'.$request->name.'» создана. Код приглашения: <strong>'.$inviteCode.'</strong>');
    }

    public function join(Request $request)
    {
        $user = Auth::user();
        if ($user->team) {
            return back()->withErrors(['invite_code' => 'Вы уже состоите в команде.']);
        }

        $request->validate([
            'invite_code' => ['required', 'string', 'size:6'],
        ]);

        // Защита от перебора инвайт-кодов: не больше 10 попыток в минуту
        $throttleKey = 'team-join:'.$user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['invite_code' => 'Слишком много попыток ввода кода. Попробуйте через '.$seconds.' сек.']);
        }
        RateLimiter::hit($throttleKey, 60);

        $team = Team::where('invite_code', strtoupper($request->invite_code))
            ->where('is_disqualified', false)
            ->first();

        if (!$team) {
            return back()->withErrors(['invite_code' => 'Команда с таким кодом не найдена или дисквалифицирована.']);
        }

        // Максимальный размер команды берём из активного хакатона (по ТЗ MaxTeamSize задаётся у хакатона)
        $maxTeamSize = Hackathon::whereIn('status', ['registration_open', 'in_progress'])
            ->orderByDesc('start_time')
            ->value('max_team_size') ?? 4;

        if ($team->memberCount() >= $maxTeamSize) {
            return back()->withErrors(['invite_code' => 'Команда уже заполнена (максимум '.$maxTeamSize.' человека).']);
        }

        $user->update(['team_id' => $team->id]);
        RateLimiter::clear($throttleKey);

        return redirect()->route('team.index')->with('success', 'Вы вступили в команду «'.$team->name.'».');
    }

    public function kick(Request $request, User $user)
    {
        $authUser = Auth::user();
        $team = $authUser->team;

        if (!$team || $team->captain_id !== $authUser->id) {
            abort(403);
        }

        if ($user->id === $authUser->id) {
            return back()->withErrors(['kick' => 'Капитан не может исключить себя.']);
        }

        if (!$user->team || $user->team_id !== $team->id) {
            return back()->withErrors(['kick' => 'Пользователь не состоит в вашей команде.']);
        }

        // Капитан может исключить участника только до начала хакатона
        $hackathonId = Submission::where('team_id', $team->id)->latest('started_at')->value('hackathon_id');
        if ($hackathonId) {
            $hackathon = Hackathon::find($hackathonId);
            if ($hackathon && Carbon::now()->gte($hackathon->start_time)) {
                return back()->withErrors(['kick' => 'Нельзя исключать участников после начала хакатона.']);
            }
        }

        $user->update(['team_id' => null]);

        return back()->with('success', 'Участник исключён из команды.');
    }
}

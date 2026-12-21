<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Score;
use App\Models\Submission;
use App\Models\EvaluationCriteria;
use App\Models\JuryFeedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JuryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:jury');
    }

    public function index()
    {
        $hackathons = Hackathon::orderBy('start_time')->get();
        return view('jury.index', compact('hackathons'));
    }

    public function submissions(Hackathon $hackathon)
    {
        if ($hackathon->status !== 'evaluating') {
            return redirect()->route('jury.index')
                ->with('error', 'Оценка работ доступна только в статусе «Оценка». Текущий статус хакатона: «'.__('hackathon.status.'.$hackathon->status).'». Переключите статус на странице жюри.');
        }

        $submissions = Submission::with(['team.members', 'scores', 'juryFeedback'])
            ->where('hackathon_id', $hackathon->id)
            ->whereNotNull('submitted_at')
            ->get();

        $juryUser = Auth::id();
        $ratedSubmissionIds = Score::where('jury_user_id', $juryUser)
            ->whereHas('submission', fn($q) => $q->where('hackathon_id', $hackathon->id))
            ->pluck('submission_id')
            ->merge(
                JuryFeedback::where('jury_user_id', $juryUser)
                    ->whereHas('submission', fn($q) => $q->where('hackathon_id', $hackathon->id))
                    ->pluck('submission_id')
            )
            ->unique();

        $criteria = $hackathon->criteria;

        return view('jury.submissions', compact('hackathon', 'submissions', 'ratedSubmissionIds', 'criteria', 'juryUser'));
    }

    public function evaluate(Submission $submission)
    {
        $hackathon = $submission->hackathon;
        if ($hackathon->status !== 'evaluating') {
            return redirect()->route('jury.index')
                ->with('error', 'Оценка работ доступна только в статусе «Оценка». Текущий статус хакатона: «'.__('hackathon.status.'.$hackathon->status).'».');
        }

        $criteria = $hackathon->criteria;
        $existingScores = Score::where('submission_id', $submission->id)
            ->where('jury_user_id', Auth::id())
            ->get()
            ->keyBy('criterion_id');
        $feedback = JuryFeedback::where('submission_id', $submission->id)
            ->where('jury_user_id', Auth::id())->first();

        return view('jury.evaluate', compact('submission', 'hackathon', 'criteria', 'existingScores', 'feedback'));
    }

    public function downloadArchive(Submission $submission)
    {
        abort_unless($submission->archive_file_path, 404, 'Архив не найден.');
        abort_unless(\Illuminate\Support\Facades\Storage::disk('public')->exists($submission->archive_file_path), 404, 'Архив не найден на сервере.');

        return \Illuminate\Support\Facades\Storage::disk('public')->download($submission->archive_file_path);
    }

    public function storeScore(Request $request, Submission $submission)
    {
        $hackathon = $submission->hackathon;
        if ($hackathon->status !== 'evaluating') {
            return redirect()->route('jury.index')
                ->with('error', 'Оценка работ доступна только в статусе «Оценка». Текущий статус хакатона: «'.__('hackathon.status.'.$hackathon->status).'».');
        }

        $criteria = $hackathon->criteria;
        $rules = [];
        foreach ($criteria as $c) {
            $rules['points_'.$c->id] = ['required', 'integer', 'min:0', 'max:'.$c->max_score];
        }

        $request->validate($rules);

        \Illuminate\Support\Facades\DB::transaction(function () use ($submission, $request, $criteria) {
            foreach ($criteria as $c) {
                $points = (int) $request->input('points_'.$c->id);
                Score::updateOrCreate(
                    ['submission_id' => $submission->id, 'jury_user_id' => Auth::id(), 'criterion_id' => $c->id],
                    ['points' => $points]
                );
            }
        });

        return redirect()->route('jury.submissions', $hackathon->id)
            ->with('success', 'Оценки сохранены.');
    }
}

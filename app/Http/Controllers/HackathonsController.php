<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Submission;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class HackathonsController extends Controller
{
    public function index()
    {
        $hackathons = Hackathon::when(!Auth::check() || !Auth::user()->isAdmin(), function ($q) {
            $q->where('status', '!=', 'draft');
        })->orderBy('start_time')->get();
        return view('hackathons.index', compact('hackathons'));
    }

    public function show(Hackathon $hackathon)
    {
        $user = Auth::user();
        $submission = null;
        $canSubmit = false;
        $timerEndsAt = null;

        if ($user && $user->isParticipant()) {
            $team = $user->team;
            if ($team) {
                $submission = Submission::where('hackathon_id', $hackathon->id)
                    ->where('team_id', $team->id)->first();
                $canSubmit = $hackathon->status === 'in_progress'
                    && $team->is_disqualified === false
                    && Carbon::now()->between($hackathon->start_time, $hackathon->end_time);
                $timerEndsAt = $hackathon->end_time;
            }
        }

        return view('hackathons.show', compact('hackathon', 'submission', 'canSubmit', 'timerEndsAt', 'user'));
    }

    public function workspace(Hackathon $hackathon, Request $request)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->isParticipant(), 403);

        $team = $user->team;
        abort_if(!$team, 403, 'Вы не состоите в команде.');
        abort_if($team->is_disqualified, 403, 'Ваша команда дисквалифицирована.');

        $now = Carbon::now();
        if ($hackathon->status !== 'in_progress') {
            abort(403, 'Хакатон не в статусе «Идёт». Текущий статус: «'.__('hackathon.status.'.$hackathon->status).'».');
        }
        if ($now->lt($hackathon->start_time)) {
            abort(403, 'Хакатон ещё не начался. Старт: '.$hackathon->start_time->format('d.m.Y H:i').' UTC.');
        }
        if ($now->gt($hackathon->end_time)) {
            abort(403, 'Время приёма решений истекло. Финиш был: '.$hackathon->end_time->format('d.m.Y H:i').' UTC.');
        }

        $submission = Submission::firstOrCreate(
            ['hackathon_id' => $hackathon->id, 'team_id' => $team->id],
            ['started_at' => $now]
        );

        return view('hackathons.workspace', compact('hackathon', 'team', 'submission', 'now'));
    }

    public function submit(Request $request, Hackathon $hackathon)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->isParticipant(), 403);

        $team = $user->team;
        abort_if(!$team, 403);
        abort_if($team->is_disqualified, 403);

        $now = Carbon::now();
        abort_if($hackathon->status !== 'in_progress', 403, 'Хакатон не в статусе «Идёт».');
        abort_if($now->lt($hackathon->start_time), 400, 'Хакатон ещё не начался.');
        abort_if(!$now->lte($hackathon->end_time), 400, 'Время приема решений истекло.');

        $submission = Submission::where('hackathon_id', $hackathon->id)
            ->where('team_id', $team->id)->firstOrFail();

        $data = $request->validate([
            'repository_url' => 'nullable|url|max:500',
            'team_comment'   => 'nullable|string|max:2000',
            'archive'        => 'nullable|file|max:20480|mimes:zip', // 20 МБ
        ]);

        // Максимум 5 команд в одном хакатоне (повторная перезагрузка решения той же командой не блокируется)
        $otherTeamsCount = Submission::where('hackathon_id', $hackathon->id)
            ->whereNotNull('submitted_at')
            ->where('team_id', '!=', $team->id)
            ->distinct()
            ->count('team_id');
        if ($otherTeamsCount >= 5) {
            return back()->withErrors(['archive' => 'В одном хакатоне разрешено максимум 5 команд.']);
        }

        if ($request->hasFile('archive')) {
            $file = $request->file('archive');

            // Проверка размера
            if ($file->getSize() > 20 * 1024 * 1024) {
                return back()->withErrors(['archive' => 'Размер файла не должен превышать 20 МБ.']);
            }

            // Проверка расширения
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext !== 'zip') {
                return back()->withErrors(['archive' => 'Разрешено загружать только файлы .zip.']);
            }

            // Проверка Magic Bytes (ZIP: 0x50 0x4B 0x03 0x04)
            $handle = fopen($file->getRealPath(), 'rb');
            $header = fread($handle, 4);
            fclose($handle);
            if ($header !== "\x50\x4b\x03\x04") {
                return back()->withErrors(['archive' => 'Неверный формат архива (некорректная сигнатура ZIP).']);
            }

            $path = 'submissions/'.Str::uuid().'.zip';
            $file->storeAs('public', $path);
            if ($submission->archive_file_path) {
                // удаляем старый архив перед загрузкой нового
                Storage::delete('public/'.$submission->archive_file_path);
            }
            $submission->archive_file_path = $path;
            $file->storeAs('public', $path);
        }

        $submission->repository_url = $data['repository_url'] ?? $submission->repository_url;
        $submission->team_comment = $data['team_comment'] ?? $submission->team_comment;
        $submission->submitted_at = $now;
        $submission->save();

        return back()->with('success', 'Решение успешно отправлено.');
    }

    public function leaderboard(Hackathon $hackathon)
    {
        if ($hackathon->status !== 'finished') {
            abort(403, 'Турнирная таблица открыта только после завершения хакатона.');
        }

        $submissions = Submission::with(['team.members', 'scores.criterion'])
            ->where('hackathon_id', $hackathon->id)
            ->whereNotNull('submitted_at')
            ->whereHas('team', fn($q) => $q->where('is_disqualified', false))
            ->get();

        $leaderboard = $submissions->map(function ($submission) {
            $total = $submission->scores->sum('points');
            // средний балл по каждому критерию (между всеми членами жюри)
            $byCriterion = $submission->scores->groupBy('criterion_id')->map(function ($scores) {
                return round($scores->avg('points'), 2);
            })->mapWithKeys(function ($avg, $criterionId) use ($submission) {
                $name = optional($submission->scores->firstWhere('criterion_id', $criterionId)->criterion)->name ?? ('Критерий #'.$criterionId);
                return [$name => $avg];
            });
            return [
                'team'      => $submission->team,
                'members'   => $submission->team->members,
                'total'     => $total,
                'byCriterion'=> $byCriterion,
            ];
        })->sortByDesc('total');

        $places = $leaderboard->values()->map(function ($item, $index) {
            $item['place'] = $index + 1;
            return $item;
        });

        return view('hackathons.leaderboard', compact('hackathon', 'places'));
    }

    // ---- Административные методы (перенесены из AdminController для удобства) ----

    public function adminCreate()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        return view('admin.edit', ['hackathon' => new Hackathon()]);
    }

    public function adminIndex()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $hackathons = Hackathon::orderBy('created_at', 'desc')->get();
        return view('admin.hackathons', compact('hackathons'));
    }

    public function adminStore(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'task_md'       => 'nullable|string',
            'start_time'    => 'required|date',
            'end_time'      => 'required|date|after:start_time',
            'max_team_size' => 'nullable|integer|min:1|max:20',
            'status'        => ['required', Rule::in(['draft','registration_open','in_progress','evaluating','finished'])],
            'criteria'      => 'nullable|array',
            'criteria.*.name' => 'required_with:criteria|string|max:100',
            'criteria.*.max_score' => 'required_with:criteria|integer|min:1|max:100',
        ]);

        $hackathon = Hackathon::create([
            'title'         => $data['title'],
            'description'   => $data['description'] ?? null,
            'task_md'       => $data['task_md'] ?? null,
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'max_team_size' => $data['max_team_size'] ?? 4,
            'status'        => $data['status'],
        ]);

        if (!empty($data['criteria'])) {
            foreach ($data['criteria'] as $c) {
                $hackathon->criteria()->create([
                    'name'     => $c['name'],
                    'max_score'=> $c['max_score'] ?? 10,
                ]);
            }
        }

        return redirect()->route('admin.hackathons')->with('success', 'Хакатон создан.');
    }

    public function adminEdit(Hackathon $hackathon)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        return view('admin.edit', compact('hackathon'));
    }

    public function adminUpdate(Request $request, Hackathon $hackathon)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'task_md'       => 'nullable|string',
            'start_time'    => 'required|date',
            'end_time'      => 'required|date|after:start_time',
            'max_team_size' => 'nullable|integer|min:1|max:20',
            'status'        => ['required', Rule::in(['draft','registration_open','in_progress','evaluating','finished'])],
            'criteria'      => 'nullable|array',
            'criteria.*.name' => 'required_with:criteria|string|max:100',
            'criteria.*.max_score' => 'required_with:criteria|integer|min:1|max:100',
        ]);

        $hackathon->update([
            'title'         => $data['title'],
            'description'   => $data['description'] ?? null,
            'task_md'       => $data['task_md'] ?? null,
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'max_team_size' => $data['max_team_size'] ?? 4,
            'status'        => $data['status'],
        ]);

        if ($request->has('criteria_present')) {
            $keptIds = [];
            foreach ((array) ($data['criteria'] ?? []) as $key => $c) {
                if (is_numeric($key) && $hackathon->criteria()->whereKey($key)->exists()) {
                    $criterion = $hackathon->criteria()->find($key);
                    $criterion->update(['name' => $c['name'], 'max_score' => $c['max_score']]);
                    $keptIds[] = $criterion->id;
                } else {
                    $criterion = $hackathon->criteria()->create([
                        'name'      => $c['name'],
                        'max_score' => $c['max_score'],
                    ]);
                    $keptIds[] = $criterion->id;
                }
            }
            // Удаляем критерии, убранные из формы, только если по ним ещё нет оценок
            $hackathon->criteria()->whereNotIn('id', $keptIds)->get()->each(function ($criterion) {
                if (!$criterion->scores()->exists()) {
                    $criterion->delete();
                }
            });
        }

        return redirect()->route('admin.hackathons')->with('success', 'Хакатон обновлён.');
    }

    public function adminChangeStatus(Request $request, Hackathon $hackathon)
    {
        $user = Auth::user();
        abort_unless($user && ($user->isAdmin() || $user->isJury()), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['draft','registration_open','in_progress','evaluating','finished'])],
        ]);

        $hackathon->update(['status' => $data['status']]);

        // Жюри после смены статуса возвращаем в раздел жюри, а не на страницу оценки,
        // которая может быть уже недоступна в новом статусе.
        if ($user->isJury()) {
            return redirect()->route('jury.index')
                ->with('success', 'Статус хакатона «'.$hackathon->title.'» изменён на «'.__('hackathon.status.'.$data['status']).'».');
        }

        return back()->with('success', 'Статус изменён на «'.__('hackathon.status.'.$data['status']).'».');
    }

    public function adminLaunch(Hackathon $hackathon)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $now = Carbon::now();

        // Сохраняем исходную длительность хакатона (или берём 7 дней по умолчанию)
        $duration = 7 * 24 * 3600;
        if ($hackathon->start_time && $hackathon->end_time && $hackathon->end_time->gt($hackathon->start_time)) {
            $duration = $hackathon->start_time->diffInSeconds($hackathon->end_time);
        }
        if ($duration < 24 * 3600) {
            $duration = 24 * 3600;
        }

        $hackathon->update([
            'status'     => 'in_progress',
            'start_time' => $now,
            'end_time'   => $now->copy()->addSeconds($duration),
        ]);

        return back()->with('success', 'Хакатон «'.$hackathon->title.'» запущен: старт сейчас, финиш '.$hackathon->end_time->format('d.m.Y H:i').' UTC.');
    }

    public function adminTeams()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $teams = Team::with('members','captain')->orderBy('created_at', 'desc')->get();
        return view('admin.teams', compact('teams'));
    }

    public function adminDisqualify(Request $request, Team $team)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $team->update(['is_disqualified' => true]);
        // исключаем участников из команды (сбрасываем team_id)
        $team->members->each(function ($member) {
            $member->update(['team_id' => null]);
        });

        return back()->with('success', 'Команда дисквалифицирована.');
    }

    public function adminExport(Hackathon $hackathon)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        abort_if($hackathon->status !== 'finished', 403);

        $submissions = Submission::with(['team.members', 'scores.criterion'])
            ->where('hackathon_id', $hackathon->id)
            ->whereNotNull('submitted_at')
            ->whereHas('team', fn($q) => $q->where('is_disqualified', false))
            ->get();

        // Члены жюри, которые уже выставили оценки
        $juryUsers = User::whereIn('id', $submissions->flatMap(fn($s) => $s->scores->pluck('jury_user_id'))->unique())
            ->orderBy('id')
            ->get();

        $leaderboard = $submissions->map(function ($submission) use ($juryUsers) {
            $total = $submission->scores->sum('points');
            $juryTotals = [];
            foreach ($juryUsers as $jury) {
                $juryTotals[$jury->id] = $submission->scores->where('jury_user_id', $jury->id)->sum('points');
            }
            $juryWhoScored = $submission->scores->groupBy('jury_user_id')->count();
            return [
                'team'  => $submission->team->name,
                'members'=> $submission->team->members->map(fn($m) => $m->full_name.' ('.$m->group_or_organization.')')->implode(', '),
                'juryTotals' => $juryTotals,
                'avg'   => $juryWhoScored ? round($total / $juryWhoScored, 2) : 0,
                'total' => $total,
            ];
        })->sortByDesc('total');

        // ---- Реальный .xlsx (Office Open XML / SpreadsheetML) ----
        $fileName = 'hackarena_'.$hackathon->id.'_results.xlsx';
        $path = storage_path('app/exports/'.$fileName);
        @mkdir(dirname($path), 0777, true);

        // Строки: первая строка — заголовки, далее места
        $headerRow = ['Место', 'Команда', 'Участники'];
        foreach ($juryUsers as $jury) {
            $headerRow[] = 'Жюри: '.($jury->full_name ?: $jury->name);
        }
        $headerRow[] = 'Итоговый балл';
        $headerRow[] = 'Средний балл жюри';

        $sheetRows = [$headerRow];
        $place = 1;
        foreach ($leaderboard as $item) {
            $row = [(string)$place++, (string)$item['team'], (string)$item['members']];
            foreach ($juryUsers as $jury) {
                $row[] = (string)($item['juryTotals'][$jury->id] ?? 0);
            }
            $row[] = (string)$item['total'];
            $row[] = (string)$item['avg'];
            $sheetRows[] = $row;
        }

        // Преобразуем индексы ячеек в буквы (A, B, ..., Z, AA, AB, ...)
        $colLetter = function ($n) {
            $s = '';
            $n++;
            while ($n > 0) {
                $n--;
                $s = chr(65 + ($n % 26)) . $s;
                $n = intdiv($n, 26);
            }
            return $s;
        };

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n" .
            '  <sheetData>';

        foreach ($sheetRows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetXml .= '<row r="'.$rowNum.'">';
            foreach ($row as $cIdx => $value) {
                $ref = $colLetter($cIdx) . $rowNum;
                $esc = htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
                if (is_numeric($value)) {
                    $sheetXml .= '<c r="'.$ref.'"><v>'.$value.'</v></c>';
                } else {
                    $sheetXml .= '<c r="'.$ref.'" t="inlineStr"><is><t xml:space="preserve">'.$esc.'</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '  </sheetData>' . "\n" . '</worksheet>';

        $zip = new \ZipArchive();
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/officeDocument/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Results" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return response()->download($path, $fileName)->deleteFileAfterSend(true);
    }
}

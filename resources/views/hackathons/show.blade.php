@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('hackathons.index') }}" class="btn ghost small">← К хакатонам</a>
        @auth
            @if (auth()->user()->isJury())
                <a href="{{ $hackathon->status === 'evaluating' ? route('jury.submissions', $hackathon) : route('jury.index') }}"
                   class="btn orange small" style="margin-left:auto;">
                    Оценка работ →
                </a>
            @endif
        @endauth
    </div>

    <div class="card">
        <div class="card-body">
            <div class="card-tag">{{ __('hackathon.status.'.$hackathon->status) }}</div>
            <h1 class="card-title" style="margin-bottom:6px;">{{ $hackathon->title }}</h1>
            <p class="card-desc">{{ $hackathon->description ?? '' }}</p>

            <div style="margin:16px 0; font-size:0.9rem; color:var(--muted); border-top:1px solid var(--border); border-bottom:1px solid var(--border); padding:12px 0;">
                <div><strong>Старт:</strong> {{ \Carbon\Carbon::parse($hackathon->start_time)->format('d.m.Y H:i') }} UTC</div>
                <div><strong>Финиш:</strong> {{ \Carbon\Carbon::parse($hackathon->end_time)->format('d.m.Y H:i') }} UTC</div>
                <div><strong>Максимум в команде:</strong> {{ $hackathon->max_team_size }}</div>
                @auth
                    @if (auth()->user()->isParticipant())
                        <div>
                            @if (!auth()->user()->team)
                                <p style="margin-top:10px;">Вы ещё не состоите в команде.</p>
                                <a href="{{ route('team.index') }}" class="btn orange small" style="margin-top:6px;">Создать команду или вступить →</a>
                            @elseif ($canSubmit && $timerEndsAt)
                                <div id="timer" class="timer" style="margin-top:10px;"></div>
                                <div class="timer-labels" id="timerLabels">ЧЧ : ММ : СС</div>
                                <p class="workspace-hint">Задание доступно до окончания хакатона.</p>
                                <a href="{{ route('hackathon.workspace', $hackathon) }}" class="btn orange small" style="margin-top:10px;">Перейти к заданию →</a>
                            @elseif ($submission && $submission->submitted_at)
                                <p>Решение отправлено: {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d.m.Y H:i') }} UTC</p>
                                @if ($hackathon->status === 'in_progress' && \Carbon\Carbon::now()->lte($hackathon->end_time))
                                    <a href="{{ route('hackathon.workspace', $hackathon) }}" class="btn ghost small" style="margin-top:6px;">Перезалить решение →</a>
                                @endif
                            @elseif (in_array($hackathon->status, ['draft', 'registration_open']))
                                <p>Идёт регистрация: собирайте команду. Задание откроется, когда организатор запустит хакатон.</p>
                            @elseif ($hackathon->status === 'evaluating' || $hackathon->status === 'finished')
                                <p>Приём решений завершён.</p>
                            @elseif (\Carbon\Carbon::now()->lt($hackathon->start_time))
                                <p>Хакатон ещё не начался. Старт: {{ \Carbon\Carbon::parse($hackathon->start_time)->format('d.m.Y H:i') }} UTC.</p>
                            @elseif (\Carbon\Carbon::now()->gt($hackathon->end_time))
                                <p>Время приёма решений истекло. Финиш был: {{ \Carbon\Carbon::parse($hackathon->end_time)->format('d.m.Y H:i') }} UTC.</p>
                            @else
                                <p>Задание недоступно.</p>
                            @endif
                        </div>
                    @elseif (auth()->user()->isJury())
                        @if ($hackathon->status === 'evaluating')
                            <p>Оценивание открыто — кнопка «Оценка работ» в шапке страницы.</p>
                        @else
                            <p>Оценивание откроется после перевода хакатона в статус «Оценка».</p>
                        @endif
                    @elseif (auth()->user()->isAdmin())
                        <a href="{{ route('admin.hackathons.edit', $hackathon) }}" class="btn small">Редактировать →</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn small">Войти для участия →</a>
                @endauth
            </div>

            <div style="margin-top:20px;">
                <h3 style="font-size:1.1rem;margin-bottom:8px;">Задание</h3>
                @if (\Carbon\Carbon::now()->gte($hackathon->start_time) || (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isJury())))
                    <div style="background:#fff;border:1px solid var(--border);border-radius:8px;padding:16px;white-space:pre-wrap;color:var(--muted);font-size:0.95rem;">
                        {{ $hackathon->task_md ?? 'Организатор ещё не опубликовал задание.' }}
                    </div>
                @else
                    <div style="background:#fff;border:1px solid var(--border);border-radius:8px;padding:16px;color:var(--muted);font-size:0.95rem;">
                        Задание скрыто до начала хакатона.
                    </div>
                @endif
            </div>

            @if ($hackathon->status === 'finished')
                <div style="margin-top:24px;">
                    <a href="{{ route('hackathons.leaderboard', $hackathon) }}" class="btn orange">Турнирная таблица →</a>
                </div>
            @endif
        </div>
    </div>
@endsection

@if ($timerEndsAt)
@push('scripts')
<script>
    const end = new Date("{{ \Carbon\Carbon::parse($timerEndsAt)->format('Y-m-d\TH:i:s\Z') }}").getTime();
    const el = document.getElementById('timer');
    function tick(){
        const now = Date.now();
        let diff = end - now;
        if (diff < 0) diff = 0;
        const h = Math.floor(diff / 1000 / 60 / 60);
        const m = Math.floor(diff / 1000 / 60) % 60;
        const s = Math.floor(diff / 1000) % 60;
        if (el) el.innerHTML = String(h).padStart(2,'0') + ' <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> ' + String(m).padStart(2,'0') + ' <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> ' + String(s).padStart(2,'0');
    }
    setInterval(tick, 1000); tick();
</script>
@endpush
@endif

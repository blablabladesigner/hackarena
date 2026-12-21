@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('home') }}" class="btn ghost small">← На главную</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Моя команда</h2>
    </div>

    @if (!$team)
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Вы не состоите в команде</h3>
                <p class="card-desc">Создайте команду или вступайте в существующую по коду приглашения.</p>

                <div class="form-grid" style="margin-top:20px;">
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Название команды</label>
                        <form action="{{ route('team.store') }}" method="POST" style="display:flex; gap:10px; align-items:end;">
                            @csrf
                            <input type="text" name="name" class="form-control" placeholder="Название" required>
                            <button type="submit" class="btn orange small">Создать</button>
                        </form>
                        <p class="workspace-hint">Капитаном команды становитесь вы. Сгенерируется 6-значный код приглашения.</p>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Код приглашения (6 символов)</label>
                        <form action="{{ route('team.join') }}" method="POST" style="display:flex; gap:10px; align-items:end;">
                            @csrf
                            <input type="text" name="invite_code" class="form-control" placeholder="HACK92" maxlength="6" required>
                            <button type="submit" class="btn ghost small">Вступить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                    <div>
                        <h3 class="card-title">{{ $team->name }}</h3>
                        <p style="color:var(--muted); font-size:0.9rem;">Код приглашения: <strong>{{ $team->invite_code }}</strong></p>
                    </div>
                    @if ($isCaptain)
                        <span class="role-pill role-admin">Капитан</span>
                    @endif
                </div>

                <h4 style="font-size:1rem; margin-bottom:10px; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em;">Участники ({{ $members->count() }})</h4>
                <div style="border:1px solid var(--border); border-radius:8px; overflow:hidden;">
                    @if ($members->count())
                    @foreach ($members as $m)
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid var(--border);">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <span class="avatar">{{ Str::upper(Str::substr($m->name, 0, 1)) }}</span>
                            <div>
                                <div style="font-weight:600;">{{ $m->full_name }}</div>
                                <div style="font-size:0.8rem;color:var(--muted);">{{ $m->group_or_organization ?? '-' }}</div>
                            </div>
                        </div>
                        @if ($isCaptain && $m->id !== auth()->id())
                            <form action="{{ route('team.kick', $m) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn ghost small" style="color:#dc2626;">Исключить</button>
                            </form>
                        @else
                            <span style="font-size:0.75rem;color:var(--muted);">{{ $m->id === $team->captain_id ? 'Капитан' : 'Участник' }}</span>
                        @endif
                    </div>
                    @endforeach
                    @else
                    <p style="padding:12px 16px; color:var(--muted);">Участников пока нет.</p>
                    @endif
                </div>

                @if ($isCaptain)
                <div style="margin-top:20px; padding-top:20px; border-top:1px solid var(--border);">
                    <p class="workspace-hint">Вы можете исключить участников до начала хакатона.</p>
                </div>
                @endif
            </div>
        </div>
    @endif
@endsection

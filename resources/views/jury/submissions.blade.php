@extends('layouts.app')

@section('content')
    <div class="section-header" style="flex-wrap:wrap; gap:10px;">
        <a href="{{ route('jury.index') }}" class="btn ghost small">Назад</a>
        <form action="{{ route('jury.hackathons.status', $hackathon) }}" method="POST" style="margin:0; display:flex; align-items:center; gap:8px;">
            @csrf
            <span style="font-size:0.8rem; color:var(--muted);">Статус:</span>
            <select name="status" onchange="this.form.submit()" class="form-control" style="width:auto; padding:4px 8px; font-size:0.85rem;">
                <option value="draft" {{ $hackathon->status === 'draft' ? 'selected' : '' }}>Черновик</option>
                <option value="registration_open" {{ $hackathon->status === 'registration_open' ? 'selected' : '' }}>Регистрация</option>
                <option value="in_progress" {{ $hackathon->status === 'in_progress' ? 'selected' : '' }}>Идёт</option>
                <option value="evaluating" {{ $hackathon->status === 'evaluating' ? 'selected' : '' }}>Оценка</option>
                <option value="finished" {{ $hackathon->status === 'finished' ? 'selected' : '' }}>Завершён</option>
            </select>
        </form>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Работы на оценке</h2>
    </div>

    @if ($hackathon->status !== 'evaluating')
        <div class="alert alert-error">Оценка работ доступна только в статусе «Оценка работ».</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Команда</th>
                    <th style="width:170px;">Участники</th>
                    <th style="width:150px;">Репозиторий</th>
                    <th style="width:120px;">Статус вами</th>
                    <th style="width:140px;">Действие</th>
                </tr>
            </thead>
            <tbody>
                @if ($submissions->count())
                @foreach ($submissions as $s)
                <tr>
                    <td>
                        <div style="font-weight:700;">{{ $s->team->name }}</div>
                        <div style="font-size:0.8rem;color:var(--muted);">{{ $s->team->invite_code }}</div>
                    </td>
                    <td style="font-size:0.85rem;">
                        @foreach ($s->team->members as $m)
                            <div>{{ $m->full_name }}</div>
                        @endforeach
                    </td>
                    <td style="font-size:0.85rem;">
                        @if ($s->repository_url)
                            <a href="{{ $s->repository_url }}" target="_blank">{{ \Illuminate\Support\Str::limit($s->repository_url, 30) }}</a>
                        @else
                            <span style="color:var(--muted);">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($ratedSubmissionIds->contains($s->id))
                            <span style="color:#166534; font-weight:600;">Оценено вами</span>
                        @else
                            <span style="color:#ca8a04; font-weight:600;">Ожидает оценки</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('jury.evaluate', $s) }}" class="btn small">{{ $ratedSubmissionIds->contains($s->id) ? 'Корректировать' : 'Оценить' }}</a>
                    </td>
                </tr>
                @endforeach
                @else
                <tr><td colspan="5" style="text-align:center;color:var(--muted);">Работ пока нет.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <div style="margin-top:24px; font-size:0.85rem; color:var(--muted);">
        Подсказка: оценки ставятся по каждому критерию (0 до максимума). Сумма считается автоматически.
    </div>
@endsection

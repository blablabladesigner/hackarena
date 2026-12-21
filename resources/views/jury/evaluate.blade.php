@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('jury.submissions', $hackathon) }}" class="btn ghost small">← К оценке</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="card-tag">Этап оценки работ</div>
            <h1 class="card-title">Оценка: {{ $submission->team->name }}</h1>
            <p class="card-desc">
                @if ($submission->team->members->count())
                    {{ $submission->team->members->map(fn($m) => $m->full_name . ($m->group_or_organization ? ' (' . $m->group_or_organization . ')' : ''))->implode(', ') }}
                @endif
            </p>

            <div style="margin:12px 0; display:flex; gap:14px; flex-wrap:wrap; align-items:center; font-size:0.9rem;">
                @if ($submission->repository_url)
                    <span><strong>Репозиторий:</strong> <a href="{{ $submission->repository_url }}" target="_blank">{{ $submission->repository_url }}</a></span>
                @endif
                @if ($submission->archive_file_path)
                    <a href="{{ route('jury.archive', $submission) }}" class="btn ghost small">Скачать архив с решением (.zip)</a>
                @endif
            </div>

            @if ($submission->team_comment)
                <p style="font-size:0.9rem; margin:10px 0;"><strong>Комментарий команды:</strong> {{ $submission->team_comment }}</p>
            @endif

            <form method="POST" action="{{ route('jury.evaluate.store', $submission) }}" style="margin-top:20px;" id="evaluateForm">
                @csrf

                @if ($criteria->isEmpty())
                    <div class="alert alert-error" style="margin-bottom:16px;">
                        У хакатона не заданы критерии оценки — баллы выставить нельзя, можно оставить только общий отзыв.
                        Попросите организатора добавить критерии в настройках хакатона.
                    </div>
                @else
                    <h4 style="font-size:1rem; margin-bottom:10px; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em;">Критерии оценки</h4>
                    @foreach ($criteria as $c)
                        <div style="margin-bottom:14px;">
                            <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:6px;">
                                <label class="form-label" for="crit_{{ $c->id }}" style="margin:0;">{{ $c->name }}</label>
                                <span>0 – {{ $c->max_score }}</span>
                            </div>
                            <input type="number" id="crit_{{ $c->id }}" name="points_{{ $c->id }}" class="form-control score-input"
                                   min="0" max="{{ $c->max_score }}" placeholder="0" required
                                   value="{{ old('points_'.$c->id, $existingScores[$c->id]->points ?? '') }}" style="max-width:120px;">
                        </div>
                    @endforeach

                    <p class="workspace-hint" style="margin:10px 0 16px; font-size:0.95rem;">
                        Предварительная сумма: <strong id="liveTotal">0</strong> из {{ $criteria->sum('max_score') }}
                    </p>
                @endif

                <div style="margin-top:14px;">
                    <button type="submit" class="btn orange">Сохранить оценку</button>
                    <a href="{{ route('jury.submissions', $hackathon) }}" class="btn ghost small">Назад</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const scoreInputs = document.querySelectorAll('.score-input');
    const liveTotal = document.getElementById('liveTotal');
    function recalcTotal() {
        if (!liveTotal) return;
        let sum = 0;
        scoreInputs.forEach(function (input) {
            const max = parseInt(input.getAttribute('max') || '0', 10);
            let val = parseInt(input.value || '0', 10);
            if (isNaN(val)) val = 0;
            if (val < 0) val = 0;
            if (val > max) { val = max; input.value = max; }
            sum += val;
        });
        liveTotal.textContent = sum;
    }
    scoreInputs.forEach(function (input) {
        input.addEventListener('input', recalcTotal);
        input.addEventListener('change', recalcTotal);
    });
    recalcTotal();
</script>
@endpush

@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('hackathons.show', $hackathon) }}" class="btn ghost small">← К хакатону</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="card-tag">Кабинет участника</div>
            <h1 class="card-title">{{ $hackathon->title }}</h1>
            <p class="card-desc">{{ $hackathon->description ?? '' }}</p>

            <div id="timer" class="timer"></div>
            <div class="timer-labels">ЧЧ : ММ : СС</div>

            <h3 style="margin:20px 0 10px; font-size:1.1rem;">Задание</h3>
            <div style="background:#fff;border:1px solid var(--border);border-radius:8px;padding:16px;white-space:pre-wrap;color:var(--muted);font-size:0.95rem; margin-bottom:16px;">
                {{ $hackathon->task_md ?? 'Текущее задание будет опубликовано организатором ближе к старту.' }}
            </div>

            @if ($submission && $submission->submitted_at)
                <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:16px;margin-bottom:20px;">
                    <h3 style="color:#166534;margin-bottom:6px;">Решение отправлено</h3>
                    <p style="color:#166534;font-size:0.9rem; margin:0;">
                        Отправлено: {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d.m.Y H:i') }} UTC<br>
                        @if ($submission->repository_url) Ссылка на репозиторий: <a href="{{ $submission->repository_url }}" target="_blank">{{ $submission->repository_url }}</a><br>@endif
                        @if ($submission->archive_file_path) Архив: {{ $submission->archive_file_path }}<br>@endif
                        @if ($submission->team_comment) Комментарий команды: {{ $submission->team_comment }}@endif
                    </p>
                    <p style="color:#166534;font-size:0.8rem; margin-top:8px;">Можно перезалить решение до окончания хакатона.</p>
                </div>
            @endif

            <form action="{{ route('hackathon.submit', $hackathon) }}" method="POST" enctype="multipart/form-data" id="submitForm">
                @csrf
                <div class="form-grid">
                    <div>
                        <label class="form-label">Ссылка на Git-репозиторий</label>
                        <input type="url" name="repository_url" class="form-control" placeholder="https://github.com/team/repo" value="{{ old('repository_url', $submission->repository_url ?? '') }}">
                    </div>
                    <div>
                        <label class="form-label">Загрузка решения (.zip, до 20 МБ)</label>
                        <input type="file" name="archive" accept=".zip" class="form-control">
                        <p class="workspace-hint" style="margin:4px 0 0;">Принимается только настоящий ZIP-архив (проверяется сигнатура файла).</p>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Комментарий команды (необязательно)</label>
                        <textarea name="team_comment" class="form-control" placeholder="Инструкция по запуску, что сделано в решении...">{{ old('team_comment', $submission->team_comment ?? '') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn orange" id="submitBtn" style="margin-top:16px;">{{ $submission && $submission->submitted_at ? 'Перезалить решение' : 'Отправить решение' }}</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const end = new Date("{{ \Carbon\Carbon::parse($hackathon->end_time)->format('Y-m-d\TH:i:s\Z') }}").getTime();
    const el = document.getElementById('timer');
    const form = document.getElementById('submitForm');
    const btn = document.getElementById('submitBtn');
    function tick(){
        const now = Date.now();
        const diff = end - now;
        if (diff <= 0) {
            el.innerHTML = '00 <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> 00 <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> 00';
            if (form) {
                form.querySelectorAll('input, select, textarea, button').forEach(f => f.disabled = true);
            }
            if (btn) btn.disabled = true;
            return;
        }
        const h = Math.floor(diff / 1000 / 60 / 60);
        const m = Math.floor(diff / 1000 / 60) % 60;
        const s = Math.floor(diff / 1000) % 60;
        el.innerHTML = String(h).padStart(2,'0') + ' <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> ' + String(m).padStart(2,'0') + ' <span style="font-weight:400;font-size:0.9em;color:var(--muted);">:</span> ' + String(s).padStart(2,'0');
    }
    setInterval(tick, 1000); tick();
</script>
@endpush

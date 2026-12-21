@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('admin.hackathons') }}" class="btn ghost small">← К списку хакатонов</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h2>{{ $hackathon->exists ? 'Редактировать хакатон' : 'Создать хакатон' }} — {{ $hackathon->exists ? $hackathon->title : '' }}</h2>

            <form method="POST" action="{{ $hackathon->exists ? route('admin.hackathons.update', $hackathon) : route('admin.hackathons.store') }}" class="form-grid" style="grid-template-columns:1fr; max-width:none;">
                @csrf

                <div>
                    <label class="form-label">Название</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $hackathon->title) }}" required style="grid-column:1/-1;">
                </div>

                <div>
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" style="grid-column:1/-1;" placeholder="Краткое описание хакатона">{{ old('description', $hackathon->description) }}</textarea>
                </div>

                <div>
                    <label class="form-label">Задание (Markdown/HTML)</label>
                    <textarea name="task_md" class="form-control" style="grid-column:1/-1;" placeholder="Текст задания...">{{ old('task_md', $hackathon->task_md) }}</textarea>
                </div>

                <div>
                    <label class="form-label">Начало. Старт (UTC)</label>
                    <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', $hackathon->start_time ? \Carbon\Carbon::parse($hackathon->start_time)->format('Y-m-d\TH:i') : '') }}" required>
                </div>

                <div>
                    <label class="form-label">Окончание. Финиш (UTC)</label>
                    <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', $hackathon->end_time ? \Carbon\Carbon::parse($hackathon->end_time)->format('Y-m-d\TH:i') : '') }}" required>
                </div>

                <p class="workspace-hint" style="grid-column: 1 / -1; margin:0;">
                    Время указывается в UTC. Москва = UTC+3: например, 23:17 UTC — это 02:17 следующего дня по Москве.
                </p>

                <div>
                    <label class="form-label">Максимум в команде</label>
                    <input type="number" name="max_team_size" class="form-control" value="{{ old('max_team_size', $hackathon->max_team_size ?? 4) }}" min="1" max="20" style="max-width:140px;">
                </div>

                <div>
                    <label class="form-label">Статус</label>
                    <select name="status" class="form-control" style="max-width:220px;">
                        <option value="draft" {{ old('status', $hackathon->status ?? 'draft')==='draft'?'selected':'' }}>Черновик</option>
                        <option value="registration_open" {{ old('status', $hackathon->status ?? 'draft')==='registration_open'?'selected':'' }}>Регистрация</option>
                        <option value="in_progress" {{ old('status', $hackathon->status ?? 'draft')==='in_progress'?'selected':'' }}>Идёт</option>
                        <option value="evaluating" {{ old('status', $hackathon->status ?? 'draft')==='evaluating'?'selected':'' }}>Оценка</option>
                        <option value="finished" {{ old('status', $hackathon->status ?? 'draft')==='finished'?'selected':'' }}>Завершён</option>
                    </select>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label class="form-label">Критерии оценки</label>
                    <input type="hidden" name="criteria_present" value="1">
                    <div id="criteriaRows">
                        @if ($hackathon->criteria && $hackathon->criteria->count())
                            @foreach ($hackathon->criteria as $c)
                                <div class="criterion-row" style="display:flex; gap:10px; margin-bottom:10px; align-items:center;">
                                    <input type="text" name="criteria[{{ $c->id }}][name]" class="form-control" placeholder="Название критерия" value="{{ $c->name }}" style="flex:1;">
                                    <input type="number" name="criteria[{{ $c->id }}][max_score]" min="1" max="100" class="form-control" placeholder="Макс. балл" value="{{ $c->max_score }}" style="width:110px;">
                                    <button type="button" class="btn ghost small" onclick="this.closest('.criterion-row').remove()">Удалить</button>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button type="button" class="btn small" style="margin-top:10px;" onclick="addCriterion()">+ Добавить критерий</button>
                </div>

                <div style="grid-column: 1 / -1; margin-top:10px;">
                    <button type="submit" class="btn orange">{{ $hackathon->exists ? 'Сохранить' : 'Создать' }}</button>
                    <a href="{{ route('admin.hackathons') }}" class="btn ghost small">Назад</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let newCriterionIndex = 0;
    function addCriterion() {
        newCriterionIndex++;
        const rows = document.getElementById('criteriaRows');
        const row = document.createElement('div');
        row.className = 'criterion-row';
        row.style.cssText = 'display:flex; gap:10px; margin-bottom:10px; align-items:center;';
        row.innerHTML =
            '<input type="text" name="criteria[new_' + newCriterionIndex + '][name]" class="form-control" placeholder="Название критерия" style="flex:1;">' +
            '<input type="number" name="criteria[new_' + newCriterionIndex + '][max_score]" min="1" max="100" class="form-control" placeholder="Макс. балл" style="width:110px;">' +
            '<button type="button" class="btn ghost small" onclick="this.closest(\'.criterion-row\').remove()">Удалить</button>';
        rows.appendChild(row);
    }
</script>
@endpush

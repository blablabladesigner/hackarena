@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('home') }}" class="btn ghost small">На главную</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Управление хакатонами</h2>
    </div>

    <div style="margin-bottom:20px; display:flex; gap:10px;">
        <a href="{{ route('admin.hackathons.create') }}" class="btn orange small">+ Создать хакатон</a>
        <a href="{{ route('admin.users') }}" class="btn ghost small">Пользователи и роли</a>
        <a href="{{ route('admin.teams') }}" class="btn ghost small">Команды</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th style="width:140px;">Статус</th>
                    <th style="width:160px;">Старт (UTC)</th>
                    <th style="width:160px;">Финиш (UTC)</th>
                    <th style="width:200px;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @if ($hackathons->count())
                @foreach ($hackathons as $h)
                <tr>
                    <td style="font-weight:700;">{{ $h->title }}</td>
                    <td>
                        <form action="{{ route('admin.hackathons.status', $h) }}" method="POST" style="display:inline-block; margin:0;">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="form-control" style="width:auto; display:inline-block; padding:4px 8px; font-size:0.85rem;">
                                <option value="draft" {{ $h->status==='draft'?'selected':'' }}>Черновик</option>
                                <option value="registration_open" {{ $h->status==='registration_open'?'selected':'' }}>Регистрация</option>
                                <option value="in_progress" {{ $h->status==='in_progress'?'selected':'' }}>Идёт</option>
                                <option value="evaluating" {{ $h->status==='evaluating'?'selected':'' }}>Оценка</option>
                                <option value="finished" {{ $h->status==='finished'?'selected':'' }}>Завершён</option>
                            </select>
                        </form>
                        @if ($h->status === 'in_progress' && (\Carbon\Carbon::now()->lt($h->start_time) || \Carbon\Carbon::now()->gt($h->end_time)))
                            <div style="color:#dc2626; font-size:0.72rem; margin-top:4px;">
                                ⚠ окно дат неактивно — {{ \Carbon\Carbon::now()->lt($h->start_time) ? 'ещё не начался' : 'финиш прошёл' }}
                            </div>
                        @endif
                    </td>
                    <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($h->start_time)->format('d.m.Y H:i') }}</td>
                    <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($h->end_time)->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.hackathons.edit', $h) }}" class="btn ghost small">Редактировать</a>
                        @if ($h->status === 'finished')
                            <a href="{{ route('hackathons.leaderboard', $h) }}" class="btn ghost small">Таблица</a>
                            <a href="{{ route('admin.hackathons.export', $h) }}" class="btn ghost small">Экспорт Excel</a>
                        @endif
                        @if (in_array($h->status, ['draft', 'registration_open']) || ($h->status === 'in_progress' && \Carbon\Carbon::now()->gt($h->end_time)))
                            <form action="{{ route('admin.hackathons.launch', $h) }}" method="POST" style="display:inline;" onsubmit="return confirm('Запустить хакатон сейчас? Старт станет текущим временем, финиш — старт плюс прежняя длительность.');">
                                @csrf
                                <button type="submit" class="btn orange small">Запустить сейчас</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
                @else
                <tr><td colspan="5" style="text-align:center;color:var(--muted);">Хакатоны не найдены.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection

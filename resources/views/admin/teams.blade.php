@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('admin.hackathons') }}" class="btn ghost small">Назад к хакатонам</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Модерация команд</h2>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Команда</th>
                    <th style="width:140px;">Капитан</th>
                    <th style="width:120px;">Участников</th>
                    <th style="width:120px;">Статус</th>
                    <th style="width:170px;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @if ($teams->count())
                @foreach ($teams as $t)
                <tr>
                    <td style="font-weight:700;">{{ $t->name }}</td>
                    <td style="font-size:0.85rem;">{{ $t->captain?->full_name ?? '-' }}</td>
                    <td style="font-size:0.85rem;">{{ $t->memberCount() }}</td>
                    <td>
                        <span style="font-weight:600; {{ $t->is_disqualified ? 'color:#dc2626;' : 'color:#166534;' }};">
                            {{ $t->is_disqualified ? 'Дисквалифицирована' : 'Активна' }}
                        </span>
                    </td>
                    <td>
                        @if (!$t->is_disqualified)
                            <form action="{{ route('admin.teams.disqualify', $t) }}" method="POST" style="display:inline-block; margin:0;">
                                @csrf
                                <button type="submit" class="btn ghost small" style="color:#dc2626;" onclick="return confirm('Дисквалифицировать команду? Участники будут выведены из команды.')">Дисквалифицировать</button>
                            </form>
                        @else
                            <span style="color:var(--muted); font-size:0.85rem;">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @else
                <tr><td colspan="5" style="text-align:center;color:var(--muted);">Команд не найдено.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection

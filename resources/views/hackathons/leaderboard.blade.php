@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('hackathons.show', $hackathon) }}" class="btn ghost small">Назад к хакатону</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Турнирная таблица</h2>
    </div>

    <p style="color:var(--muted); margin-bottom:20px;">Результаты после завершения хакатона (сортировка по убыванию итогового балла).</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:60px;">Место</th>
                    <th>Команда</th>
                    <th style="width:170px;">Участники</th>
                    <th style="width:140px;">Итоговый балл</th>
                </tr>
            </thead>
            <tbody>
                @if ($places->count())
                @foreach ($places as $item)
                <tr>
                    <td style="font-weight:800;">{{ $item['place'] }}</td>
                    <td>
                        <div style="font-weight:700;">{{ $item['team']->name }}</div>
                        <div style="font-size:0.8rem;color:var(--muted);">{{ $item['team']->invite_code }}</div>
                    </td>
                    <td>
                        @foreach ($item['members'] as $m)
                            <div style="font-size:0.9rem;">{{ $m->full_name }}</div>
                        @endforeach
                    </td>
                    <td style="font-weight:700;">{{ $item['total'] }}</td>
                </tr>
                @endforeach
                @else
                <tr><td colspan="4" style="text-align:center;color:var(--muted);">Пока нет сданных работ.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <div style="margin-top:24px;">
        @foreach ($places as $item)
        <div style="border-top:1px solid var(--border); padding-top:14px; margin-top:14px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; font-size:0.9rem;">
                <div>
                    <div style="font-weight:700;">{{ $item['team']->name }}</div>
                    <div style="color:var(--muted);">{{ $item['members']->implode(', ') }}</div>
                </div>
                <div style="font-weight:800;">Итого: {{ $item['total'] }}</div>
            </div>
            <div style="margin-top:6px; font-size:0.85rem; color:var(--muted);">
                @foreach ($item['byCriterion'] as $name => $pts)
                    <span style="margin-right:12px;">{{ $name }}: <strong>{{ $pts }}</strong></span>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
@endsection

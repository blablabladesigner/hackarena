@extends('layouts.app')

@section('content')
<div class="section-header">
    <div class="sh-left">
        <span class="sh-num">04</span>
        <div>
            <div class="sh-kicker">что происходит</div>
            <div class="sh-title">Активность</div>
        </div>
    </div>
</div>

<p class="page-note">Все хакатоны, команды и последние события платформы.</p>

<div class="table-wrap" style="margin-bottom: 32px;">
    <table>
        <thead>
            <tr>
                <th>Событие</th>
                <th style="width:140px;">Статус</th>
                <th style="width:160px;">Старт</th>
                <th style="width:160px;">Финиш</th>
                <th style="width:100px;">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hackathons as $h)
            <tr>
                <td style="font-weight:700;">{{ $h->title }}</td>
                <td><span class="role-pill role-admin">{{ ucfirst($h->status) }}</span></td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($h->start_time)->format('d.m.Y H:i') }}</td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($h->end_time)->format('d.m.Y H:i') }}</td>
                <td><a href="{{ route('hackathons.show', $h) }}" class="btn ghost small">Открыть</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section-header">
    <div class="sh-left">
        <span class="sh-num">02</span>
        <div>
            <div class="sh-kicker">на платформе</div>
            <div class="sh-title">Команды ({{ $teams->count() }})</div>
        </div>
    </div>
</div>

<div class="cards">
    @foreach ($teams as $t)
    <div class="card accent-green">
        <div class="card-body">
            <div class="card-title" style="font-size:1.1rem;">{{ $t->name }}</div>
            <p class="card-desc" style="font-size:0.82rem;">
                Код: <strong>{{ $t->invite_code }}</strong><br>
                Участников: {{ $t->members->count() }}<br>
                Статус: {{ $t->is_disqualified ? 'Дисквалифицирована' : 'Активна' }}
            </p>
        </div>
    </div>
    @endforeach
</div>

<div class="stats">
    <div class="stats-grid">
        <div class="stat"><span class="val">{{ $participantsCount }}</span><span class="lbl">участников</span></div>
        <div class="stat"><span class="val">{{ $teams->count() }}</span><span class="lbl">команд</span></div>
        <div class="stat"><span class="val">{{ $hackathons->count() }}</span><span class="lbl">событий</span></div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('home') }}" class="btn ghost small">← На главную</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Все хакатоны</h2>
    </div>

    <div class="cards">
        @if ($hackathons->count())
        @foreach ($hackathons as $h)
        <article class="card accent-{{ ['orange','green','purple'][$loop->index % 3] }}">
            <div class="card-body">
                <span class="card-tag">{{ __('hackathon.status.'.$h->status) }}</span>
                <h3 class="card-title">{{ $h->title }}</h3>
                <p class="card-desc">{{ $h->description ?? '' }}</p>
                <div style="margin-top:12px; font-size:0.85rem; color:var(--muted);">
                    <strong>Старт:</strong> {{ \Carbon\Carbon::parse($h->start_time)->format('d.m.Y H:i') }} UTC<br>
                    <strong>Финиш:</strong> {{ \Carbon\Carbon::parse($h->end_time)->format('d.m.Y H:i') }} UTC<br>
                    <strong>Макс. в команде:</strong> {{ $h->max_team_size }}
                </div>
            </div>
            <div class="card-footer">
                <span style="font-weight:600;">{{ __('hackathon.status.'.$h->status) }}</span>
                <a href="{{ route('hackathons.show', $h) }}" class="btn small">Открыть →</a>
            </div>
        </article>
        @endforeach
        @else
        <div class="card" style="grid-column:1/-1; justify-content:center; text-align:center;">
            <div class="card-body" style="text-align:center;">
                <p style="color:var(--muted);">Хакатоны пока не созданы.</p>
            </div>
        </div>
        @endif
    </div>
@endsection

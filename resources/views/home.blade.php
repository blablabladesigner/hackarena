@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="kicker">Всероссийские IT-соревнования · 22 ноября</div>
    <h1>Хорошие идеи<br><span class="muted">не садятся</span> <span class="orange">на месте.</span></h1>
    <div class="hero-note">Здесь команды превращают<br>идеи в работающий код.<br><br>Нажми «Смотреть хакатоны»,<br>чтобы увидеть задания.</div>
</section>

<div class="feature-row">
    <article class="feature-card">
        <div class="fc-top">
            <span class="fc-badge"><span class="dot"></span> у каждого есть идея</span>
            <div class="fc-tagline">14 часов · не спят, а создают</div>
            <div class="fc-title">HackArena<br><span>AI Challenge</span></div>
            <p class="fc-desc">Погружение в технологии полезными. Не когда-нибудь — на этих выходных.</p>
            <div class="fc-actions">
                <a href="{{ route('hackathons.index') }}" class="btn-lime">Смотреть хакатоны →</a>
                <span class="meta">12 команд уже участвуют</span>
            </div>
        </div>
        <div class="planet" aria-hidden="true">
            <div class="core"></div>
            <div class="orbit"></div>
            <div class="orbit o2"></div>
            <div class="mini">MINI<br>EVENT</div>
            <div class="star">✳</div>
        </div>
        <div class="fc-footer">
            <span>Организатор: algorithmic · lifetime</span>
            <span>Старт 14 числа, 16:00</span>
            <span>01 — 03</span>
        </div>
    </article>

    <aside class="whatsnew">
        <div class="wn-head">
            <h3>Что нового</h3>
            <span>↘</span>
        </div>
        @php
            $news = [
                ['N', '#e85d2d', 'Neural открыли решение', '11 минут назад'],
                ['M', '#2f7d6e', 'Мария Волкова в команде ByteHub', '18 минут назад'],
                ['J', '#4f6fb0', 'Жюри оценило работу GitHub', '1 час назад'],
            ];
        @endphp
        @foreach ($news as $n)
        <div class="wn-item">
            <span class="wn-avatar" style="background:{{ $n[1] }}">{{ $n[0] }}</span>
            <div>
                <div class="t">{{ $n[2] }}</div>
                <div class="m">{{ $n[3] }}</div>
            </div>
        </div>
        @endforeach
        <div class="wn-more"><span>Все обновления</span><span>→</span></div>
    </aside>
</div>

<div class="section-header">
    <div class="sh-left">
        <span class="sh-num">02</span>
        <div>
            <div class="sh-kicker">найди своё событие</div>
            <div class="sh-title">Скоро на старте</div>
        </div>
    </div>
    <div class="filters">
        <span>{{ $hackathons->count() }} события</span>
        <button class="active">Все</button>
        <button>Идут</button>
        <button>Скоро</button>
    </div>
</div>

<div class="cards">
    @if ($hackathons->count())
        @foreach ($hackathons as $h)
        @php $color = ['peach','lime','lilac'][$loop->index % 3]; @endphp
        <a href="{{ route('hackathons.show', $h) }}" class="hcard {{ $color }}">
            <div>
                <div class="hc-cat">{{ __('hackathon.status.'.$h->status) }}</div>
                <div class="hc-title">{{ $h->title }}</div>
                <div class="hc-arrow">↗</div>
                <div class="hc-ring"></div>
            </div>
            <div class="hc-footer">
                <span>Макс. {{ $h->max_team_size }} чел. в команде</span>
                <span class="date">{{ \Carbon\Carbon::parse($h->start_time)->format('d.m.Y') }}</span>
            </div>
        </a>
        @endforeach
    @else
        <div class="card" style="grid-column: 1 / -1;">
            <div class="card-body">Пока нет опубликованных хакатонов.</div>
        </div>
    @endif
</div>

<div class="stats">
    <div class="stats-grid">
        <div class="stat">
            <span class="val">{{ $stats['active_hackathons'] }}</span>
            <span class="lbl">активных<br>хакатонов</span>
        </div>
        <div class="stat">
            <span class="val">{{ $stats['archived'] }}</span>
            <span class="lbl">хакатонов<br>в архиве</span>
        </div>
        <div class="stat">
            <span class="val">{{ $stats['participants'] }}</span>
            <span class="lbl">ребят<br>в турнире</span>
        </div>
        <a class="stat-link" href="{{ route('activity') }}">Лента событий →</a>
    </div>
</div>
@endsection

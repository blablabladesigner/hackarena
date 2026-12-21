@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('home') }}" class="btn ghost small">На главную</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Жюри — хакатоны</h2>
    </div>

    <div class="cards">
        @if ($hackathons->count())
        @foreach ($hackathons as $h)
        <article class="card accent-{{ ['orange','green','purple'][$loop->index % 3] }}">
            <div class="card-body">
                <span class="card-tag">{{ __('hackathon.status.'.$h->status) }}</span>
                <h3 class="card-title">{{ $h->title }}</h3>
                <p class="card-desc">{{ $h->description ?? '' }}</p>
            </div>
            <div class="card-footer" style="flex-direction:column; align-items:stretch; gap:10px;">
                <form action="{{ route('jury.hackathons.status', $h) }}" method="POST" style="margin:0;">
                    @csrf
                    <label style="font-size:0.75rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em;">Статус хакатона</label>
                    <select name="status" onchange="this.form.submit()" class="form-control" style="width:100%; padding:4px 8px; font-size:0.85rem;">
                        <option value="draft" {{ $h->status === 'draft' ? 'selected' : '' }}>Черновик</option>
                        <option value="registration_open" {{ $h->status === 'registration_open' ? 'selected' : '' }}>Регистрация</option>
                        <option value="in_progress" {{ $h->status === 'in_progress' ? 'selected' : '' }}>Идёт</option>
                        <option value="evaluating" {{ $h->status === 'evaluating' ? 'selected' : '' }}>Оценка</option>
                        <option value="finished" {{ $h->status === 'finished' ? 'selected' : '' }}>Завершён</option>
                    </select>
                </form>
                @if ($h->status === 'evaluating')
                    <a href="{{ route('jury.submissions', $h) }}" class="btn small">Оценить работы →</a>
                @elseif ($h->status === 'finished')
                    <a href="{{ route('hackathons.leaderboard', $h) }}" class="btn small">Турнирная таблица →</a>
                @else
                    <span class="btn ghost small" style="opacity:0.6; cursor:default;">Оценка откроется в статусе «Оценка»</span>
                @endif
            </div>
        </article>
        @endforeach
        @else
        <div class="card" style="grid-column:1/-1; justify-content:center; text-align:center;">
            <div class="card-body" style="text-align:center;">
                <p style="color:var(--muted);">Нет хакатонов для оценки.</p>
            </div>
        </div>
        @endif
    </div>
@endsection

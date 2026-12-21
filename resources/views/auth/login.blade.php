@extends('layouts.app')

@section('content')
<div style="max-width:460px; margin:40px auto;">
    <div class="card">
        <div class="card-body">
            <div class="card-title">Вход в HackArena</div>
            <p class="card-desc" style="margin-bottom:20px;">Войдите, чтобы продолжить работу с хакатоном.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Исправьте ошибки:</strong>
                    <ul style="margin:6px 0 0 20px; padding:0;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="form-grid" style="grid-template-columns: 1fr; max-width: none; gap: 14px;">
                @csrf

                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="password">Пароль</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div style="grid-column: 1 / -1; margin-top:4px;">
                    <button type="submit" class="btn orange" style="width:100%;">Войти</button>
                </div>
            </form>

            <p style="margin-top:18px; text-align:center; font-size:0.9rem; color:var(--muted);">
                Нет аккаунта? <a href="{{ route('register') }}" style="color:var(--orange); font-weight:700;">Зарегистрируйся</a>
            </p>

            <div style="margin-top:18px; padding-top:14px; border-top:1px solid var(--line); font-size:0.75rem; color:var(--muted); text-align:center; line-height:1.7;">
                Тестовые аккаунты:<br>
                <a href="{{ route('login') }}" style="color:var(--orange); font-weight:700;">admin@hackarena.local</a> (Организатор)<br>
                <a href="{{ route('login') }}" style="color:var(--orange); font-weight:700;">jury1@hackarena.local</a> (Жюри)<br>
                <a href="{{ route('login') }}" style="color:var(--orange); font-weight:700;">user1@hackarena.local</a> (Участник) — пароль: <strong>password</strong>
            </div>
        </div>
    </div>
</div>
@endsection

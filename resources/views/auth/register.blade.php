@extends('layouts.app')

@section('content')
<div style="max-width:720px; margin:40px auto;">
    <div class="card">
        <div class="card-body">
            <div class="card-title">Регистрация</div>
            <p class="card-desc" style="margin-bottom:20px;">Создайте аккаунт для участия в хакатонах.</p>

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

            <form method="POST" action="{{ route('register') }}" class="form-grid">
                @csrf

                <div>
                    <label class="form-label" for="name">Имя (отображаемое)</label>
                    <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="full_name">ФИО</label>
                    <input id="full_name" type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" required autocomplete="name">
                    @error('full_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="group_or_organization">Группа / организация</label>
                    <input id="group_or_organization" type="text" name="group_or_organization" class="form-control @error('group_or_organization') is-invalid @enderror" value="{{ old('group_or_organization') }}" placeholder="Например, ИС-41">
                    @error('group_or_organization') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email">
                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="password">Пароль</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="form-label" for="password_confirmation">Подтверждение пароля</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>

                <div style="grid-column: 1 / -1; margin-top:4px;">
                    <button type="submit" class="btn orange" style="width:100%;">Создать аккаунт</button>
                </div>
            </form>

            <p style="margin-top:18px; text-align:center; font-size:0.9rem; color:var(--muted);">
                Уже есть аккаунт? <a href="{{ route('login') }}" style="color:var(--orange); font-weight:700;">Войти</a>
            </p>
        </div>
    </div>
</div>
@endsection

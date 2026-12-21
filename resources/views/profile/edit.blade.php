@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('home') }}" class="btn ghost small">← На главную</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Профиль</h2>
    </div>

    <div class="card" style="max-width:560px; margin:0 auto;">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" class="form-grid">
                @csrf
                <div>
                    <label class="form-label">Имя</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label class="form-label">ФИО</label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name) }}" required>
                </div>
                <div>
                    <label class="form-label">Группа / организация</label>
                    <input type="text" name="group_or_organization" class="form-control" value="{{ old('group_or_organization', $user->group_or_organization) }}">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div>
                    <label class="form-label">Новый пароль (оставьте пустым, если не хотите менять)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div>
                    <label class="form-label">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div style="grid-column: 1 / -1; margin-top:16px;">
                    <button type="submit" class="btn orange">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
@endsection

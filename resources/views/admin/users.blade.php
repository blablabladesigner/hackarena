@extends('layouts.app')

@section('content')
    <div class="section-header">
        <a href="{{ route('admin.hackathons') }}" class="btn ghost small">← К хакатонам</a>
        <h2 style="margin-left:auto; font-size:1.25rem; font-weight:800;">Пользователи и роли</h2>
    </div>

    <p style="color:var(--muted); margin-bottom:16px; font-size:0.9rem;">
        Здесь организатор назначает роли: чтобы пользователь стал жюри или организатором, смените его роль в таблице.
        Самостоятельная регистрация всегда создаёт участника.
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Пользователь</th>
                    <th style="width:200px;">Email</th>
                    <th style="width:160px;">Группа / организация</th>
                    <th style="width:120px;">Команда</th>
                    <th style="width:170px;">Роль</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td>
                        <div style="font-weight:700;">{{ $u->full_name ?: $u->name }}</div>
                        <div style="font-size:0.8rem;color:var(--muted);">{{ $u->name }}</div>
                    </td>
                    <td style="font-size:0.85rem;">{{ $u->email }}</td>
                    <td style="font-size:0.85rem;">{{ $u->group_or_organization ?? '—' }}</td>
                    <td style="font-size:0.85rem;">{{ $u->team?->name ?? '—' }}</td>
                    <td>
                        <form action="{{ route('admin.users.role', $u) }}" method="POST" style="margin:0;">
                            @csrf
                            <select name="role" onchange="this.form.submit()" class="form-control" style="width:auto; display:inline-block; padding:4px 8px; font-size:0.85rem;">
                                <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Организатор</option>
                                <option value="jury" {{ $u->role === 'jury' ? 'selected' : '' }}>Жюри</option>
                                <option value="participant" {{ $u->role === 'participant' ? 'selected' : '' }}>Участник</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

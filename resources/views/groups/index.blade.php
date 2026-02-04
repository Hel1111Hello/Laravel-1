@extends('layouts.app')

@section('title', 'Список групп')
@section('header', 'Список групп')

@section('content')
    <p>
        <a href="{{ route('groups.create') }}">+ Создать группу</a>
    </p>

    @if($groups->isEmpty())
        <p>Групп пока нет.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Дата начала</th>
                <th>Активна</th>
                <th>Создана</th>
                <th>Обновлена</th>
            </tr>
            </thead>
            <tbody>
            @foreach($groups as $group)
                <tr>
                    <td>{{ $group->id }}</td>
                    <td>
                        <a href="{{ route('groups.show', $group) }}">
                            {{ $group->title }}
                        </a>
                    </td>
                    <td>{{ $group->start_from }}</td>
                    <td>{{ $group->is_active ? 'Да' : 'Нет' }}</td>
                    <td>{{ $group->created_at }}</td>
                    <td>{{ $group->updated_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection

@extends('layouts.app')

@section('title', 'Группа')
@section('header', 'Информация о группе')

@section('content')
    <p><a href="{{ route('groups.index') }}">← Назад к списку групп</a></p>

    <h2>{{ $group->title }}</h2>

    <ul>
        <li><strong>ID:</strong> {{ $group->id }}</li>
        <li><strong>Дата начала:</strong> {{ $group->start_from }}</li>
        <li><strong>Активна:</strong> {{ $group->is_active ? 'Да' : 'Нет' }}</li>
        <li><strong>Создана:</strong> {{ $group->created_at }}</li>
        <li><strong>Обновлена:</strong> {{ $group->updated_at }}</li>
    </ul>

    <p>
        <a href="{{ route('groups.students.create', $group) }}">+ Добавить студента</a>
    </p>

    <h3>Студенты группы</h3>

    @if($group->students->isEmpty())
        <p>Студентов пока нет.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
            <tr>
                <th>ID</th>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Создан</th>
                <th>Обновлен</th>
            </tr>
            </thead>
            <tbody>
            @foreach($group->students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>
                        <a href="{{ route('groups.students.show', [$group, $student]) }}">
                            {{ $student->surname }}
                        </a>
                    </td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->created_at }}</td>
                    <td>{{ $student->updated_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection

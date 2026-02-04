@extends('layouts.app')

@section('title', 'Студент')
@section('header', 'Информация о студенте')

@section('content')
    <p><a href="{{ route('groups.show', $group) }}">← Назад к группе</a></p>

    <h2>{{ $student->surname }} {{ $student->name }}</h2>

    <ul>
        <li><strong>ID:</strong> {{ $student->id }}</li>
        <li><strong>Group ID:</strong> {{ $student->group_id }}</li>
        <li><strong>Фамилия:</strong> {{ $student->surname }}</li>
        <li><strong>Имя:</strong> {{ $student->name }}</li>
        <li><strong>Создан:</strong> {{ $student->created_at }}</li>
        <li><strong>Обновлён:</strong> {{ $student->updated_at }}</li>
    </ul>
@endsection

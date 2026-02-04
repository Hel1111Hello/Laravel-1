@extends('layouts.app')

@section('title', 'Добавить студента')
@section('header', 'Добавить студента в группу')

@section('content')
    <p><a href="{{ route('groups.show', $group) }}">← Назад к группе</a></p>

    <h2>{{ $group->title }}</h2>

    <form method="POST" action="{{ route('groups.students.store', $group) }}">
        @csrf

        <div style="margin-bottom:10px;">
            <label>Фамилия</label><br>
            <input type="text" name="surname" value="{{ old('surname') }}" style="width: 100%;">
        </div>

        <div style="margin-bottom:10px;">
            <label>Имя</label><br>
            <input type="text" name="name" value="{{ old('name') }}" style="width: 100%;">
        </div>

        <button type="submit">Сохранить</button>
    </form>
@endsection

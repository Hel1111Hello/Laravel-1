@extends('layouts.app')

@section('title', 'Создать группу')
@section('header', 'Создать группу')

@section('content')
    <p><a href="{{ route('groups.index') }}">← Назад к списку групп</a></p>

    <form method="POST" action="{{ route('groups.store') }}">
        @csrf

        <div style="margin-bottom:10px;">
            <label>Название группы</label><br>
            <input type="text" name="title" value="{{ old('title') }}" style="width: 100%;">
        </div>

        <div style="margin-bottom:10px;">
            <label>Дата начала обучения</label><br>
            <input type="date" name="start_from" value="{{ old('start_from') }}">
        </div>

        <div style="margin-bottom:10px;">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                Группа начала обучение (is_active)
            </label>
        </div>

        <button type="submit">Сохранить</button>
    </form>
@endsection

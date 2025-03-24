@extends('layouts.main')

@section('content')

@if ($errors->any())
<div class="alert alert-danger js-errors">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<h4 class="text-center">Редактирование своей ссылки для левого меню</h4>
<form action="{{ route('useful-links.update', $link->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Название ссылки</label>
        <input type="text" name="name" class="form-control" id="name" placeholder="Яндекс" value="{{ $link->name }}">
    </div>
    <div class="mb-3">
        <label for="name" class="form-label">URL адрес</label>
        <input type="text" name="url" class="form-control" id="url" placeholder="https://ya.ru"  value="{{ $link->url }}">
    </div>
    <input class="btn btn-primary" type="submit" value="Изменить">
</form>

@endsection
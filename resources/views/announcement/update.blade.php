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
<x-head.tinymce-config />

<div class="announcement-container border border-1 rounded p-3 mb-3">
    <h3>Заявка на создание объявления.</h3>
    <form action="{{ route('announcement-change', $announcement->id) }}" enctype="multipart/form-data" method="POST" id="update-announcement">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="title" name="title" placeholder="" value="{{$announcement->title}}">
                <label class="ms-3" for="publ_name">Заголовок</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="ms-3" for="description">Текст объявления</label>
                <!-- <x-forms.tinymce-editor /> -->
                <textarea class="form-control" rows="5" style="height:100%;" type="text" id="description" name="description" placeholder="">{{$announcement->description}}</textarea>

            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4 form-floating">
                <input class="form-control" type="date" name="date" id="date" value="{{ Date::parse($announcement->date)->format('Y-m-d') }}">
                <label class="ms-3" for="date">Дата объявления</label>
            </div>
            <div class="col-6">
                <h6>Файл PDF (если надо заменить или создать)</h6>
                <input type="file" name="announcement_file" size="40" accept=".pdf" class="form-control mb-1">
            </div>
        </div>
        <div class="row mb-5 mt-5">
            <div class="col-md-6 offset-md-4">
                <input type="submit" class="btn btn-primary btn-lg" value="Разместить объявление" />
            </div>
        </div>
    </form>
</div>
@endsection
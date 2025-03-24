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
<x-head.tinymce-config/>
<div class="announcement-container border border-1 rounded p-3 mb-3">
    <h3>Заявка на создание объявления.</h3>
    <form action="{{ route('announcement-make') }}" enctype="multipart/form-data" method="POST" id="create-announcement">
        @csrf
        @method('POST')
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="title" name="title" placeholder="">
                <label class="ms-3" for="publ_name">Заголовок</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
            <x-forms.tinymce-editor/>
                <label class="ms-3" for="annotation">Текст объявления</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4 form-floating">
                <input class="form-control" type="date" name="date" id="date">
                <label class="ms-3" for="date">Дата объявления</label>
            </div>
            <div class="col-6">
                <h6>Файл PDF (если нужен)</h6>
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
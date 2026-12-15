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
<a href="{{ route('publications.index') }}">
    <<< Назад</a>
        <h4 class="text-center">Публикация</h4>
        <div class="container-fluid p-1">
            <div class="row p-2">
                <div class="col-xl-3 border rounded p-2">
                    @if($publication->accessType == 'Внутренний')
                    <img src="{{ $publication->image_path }}" class="w-100" alt="">
                    <div class="text-center mt-4">
                        <a href="{{ $publication->pdf_path }}" target="_blank" class="h5">Скачать PDF для ЕИР</a>
                    </div>
                    <div class="text-center mt-4">
                        <a href="{{ $publication->pdf_path_site }}" target="_blank" class="h5">Скачать PDF для сайта ЦЭПП</a>
                    </div>
                    @else
                    <img src="{{ $publication->image_path }}" class="w-100" alt="">
                    <div class="text-center mt-4">
                        <a href="{{ $publication->pdf_path }}" target="_blank" class="h5">Скачать PDF</a>
                    </div>
                    @endif

                </div>
                <div class="col-xl-9 border rounded p-2">
                    <h5 class="text-center">Краткое наименование</h5>
                    <p>{{ $publication->shortName }}</p>
                    <hr>
                    <h5 class="text-center">Полное наименование</h5>
                    <p>{{ $publication->articleTitle }}</p>
                    <hr>
                    <h5 class="text-center">Название издания</h5>
                    <p>{{ $publication->publicationTitle }}</p>
                    <hr>
                    <h5 class="text-center">Аннотация</h5>
                    <p>{{ $publication->annotation }}</p>
                    <hr>

                    <h5 class="text-center">Авторы</h5>

                    @foreach($publication->authors as $a)
                    <p>{{ $a->name }}</p>
                    @endforeach

                    <hr>
                    <h5>Отрасль промышленности - {{ $publication->industry }}</h5>
                    <hr>
                    <h5>Тип публикации - {{ $publication->publicationType }}</h5>
                    <hr>
                    <h5>Доступ - {{ $publication->accessType }}</h5>

                    <hr>
                    <h5>Год - {{ $publication->publicationYear }}</h5>
                    <hr>
                    <h5 class="text-center">Фильтры</h5>
                    @foreach($publication->filters as $filter)
                    <p>{{ $filter->name }}</p>
                    @endforeach
                    <hr>
                    <h5 class="text-center">Пользователь, добавивший публикацию</h5>
                    <p>{{ $publication->user->name }}</p>
                    <hr>
                </div>
            </div>
            <a class="btn btn-success mb-5" href="{{route('publications.edit', $publication->id)}}">Редактировать</a>
        </div>


        @endsection
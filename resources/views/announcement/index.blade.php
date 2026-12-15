@extends('layouts.main')

@section('content')
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="container">
    <div class="row m-2">
        <div class="col-md-9">
            <h5>Объявления (правый сайдбар)</h5>
        </div>
        <div class="col-md-3">
            <a class="btn btn-info float-end" href="{{ route('announcement-create') }}">Создать новое</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Заголовок</th>
                <th>Описание</th>
                <th>Дата</th>
                <th>Автор</th>
                <th>Файл</th>
                <th colspan="2">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($announcements as $ann)
            <tr @if ($loop->index < 3) style="background-color: #F2F4F4;" @endif>
                    <td>{{ $ann->title }}</td>
                    <td>{!! $ann->description !!}</td>
                    <td>{{ $ann->date }}</td>
                    <td>{{ $ann->user->name }}</td>
                    <td>@isset($ann->file_path)
                        <a href="{{asset($ann->file_path)}}" target="_blank" class="link-primary float-end">Смотреть</a><br>
                        @endisset
                    </td>
                    <td>
                        <a class="btn btn-success" href="{{ route('announcement-update', $ann->id) }}">Изменить</a>
                    </td>
                    <td>
                        <form action="{{ route('announcement-destroy', $ann->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <!-- <input type="hidden" name="chapter_id" value=""> -->
                            <button onclick="return confirm('Вы уверены, что хотите удалить запись?');" type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
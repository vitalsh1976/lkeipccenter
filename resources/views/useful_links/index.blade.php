@extends('layouts.main')

@section('content')

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="m-1 p-1 border border-info rounded">
    <div class="row m-3">
        <a class="btn btn-success float-end col-2" href="{{ route('useful-links.create') }}">Создать ссылку</a>
    </div>
    <table class="table table-bordered mt-3 caption-top">
        <caption class="text-center h5">Список Ваших полезных ссылок</caption>
        <thead>
            <tr>
                <th>Наименование</th>
                <th>URL</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($links as $link)
            <tr>
                <td>{{ $link->name }}</td>
                <td>{{ $link->url }}</td>
                <td>
                    <div class="row">
                        <div class="col">
                            <a class="btn btn-sm btn-info" href="{{ route('useful-links.edit', $link->id) }}">редактировать</a>
                        </div>
                        <div class="col">
                            <form class="" action="{{ route('useful-links.destroy', $link->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Вы уверены, что хотите удалить ссыдку?');" type="submit" class="btn btn-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    </div>
                </td>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>
@endsection
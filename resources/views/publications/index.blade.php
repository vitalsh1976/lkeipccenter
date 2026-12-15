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
        <a class="btn btn-success float-end col-2" href="{{ route('publications.create') }}">Создать публикацию</a>
    </div>
    <table class="table table-bordered mt-3 caption-top">
        <caption class="text-center h5">Список публикаций</caption>
        <thead>
            <tr>
                <th>Наименование</th>
                <th>Создатель</th>
                <th>Дата создания</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($publications as $publ)
            <tr>
                <td>{{ $publ->shortName }}</td>
                <td>{{ $publ->user->name }}</td>
                <td>@format_date($publ->created_at)</td>
                <td>
                    <a href="{{ route('publications.show', $publ->id) }}">Смотреть</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-around">
        {!! $publications->links() !!}
    </div>
</div>
@endsection
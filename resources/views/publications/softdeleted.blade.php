@extends('layouts.main')

@section('content')



<div class="m-1 p-1 border border-info rounded">
    
    <table class="table table-bordered mt-3 caption-top">
        <caption class="text-center h5">Список удаленных публикаций</caption>
        <thead>
            <tr>
                <th>Наименование</th>
                <th>Создатель</th>
                <th>Дата создания</th>
                <th>Дата удаления</th>
            </tr>
        </thead>
        <tbody>
            @foreach($publications as $publ)
            <tr>
                <td>{{ $publ->articleTitle }}</td>
                <td>{{ $publ->user->name }}</td>
                <td>@format_date($publ->created_at)</td>
                <td>@format_date($publ->deleted_at)</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
</div>
@endsection
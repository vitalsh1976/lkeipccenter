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

<table class="table table-bordered">
    <thead>
        <tr>
            <th scope="col">№ п/п</th>
            <th scope="col">Дата новости</th>
            <th scope="col">Название новости</th>
            <th scope="col">Автор новости</th>
            <th>На сайтах</th>
            <th scope="col">Статус</th>
            <!-- <th scope="col">Проверяющий</th> -->
            <th scope="col">Обоснование статуса</th>
            <th scope="col">Действие</th>
        </tr>
    </thead>
    <tbody>
        @foreach($news as $n)
        <tr>
            <td>{{$loop->index + 1}}</td>
            <td>{{$n->created_at}}</td>
            <td>{{$n->title}}</td>
            <td>{{$n->user->name}}</td>
            <td>
                @if($n->cepp)<p>ЦЭПП</p>@endif
                @if($n->buro)<p>БЮРО НДТ</p>@endif
            </td>
            <td>{{$n->status->name}}</td>
            <td>
                <div>
                    <p>{{$n->checker_comment}}</p>
                    @isset($n->checker->name)
                    <span style="float: right; font-size: 12px">{{$n->checker->name}}</span>
                    @endisset
                </div>
            </td>

            <!-- <td>{{$n->checker_comment}}</td> -->
            <td>
                @if($n->news_status_id !== 5 && $n->news_status_id !== 2 && $n->news_status_id !== 6)
                <a href="{{route('news-item-update', $n->id)}}">редактировать</a>
                @else
                <a href="{{route('edit-news-status', $n->id)}}">изменить статус</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
@extends('layouts.main')

@section('content')

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<style>
    .small {
        font-size: 10px;
    }
</style>
<div class="conf-reqs-container border border-1 rounded p-3 mb-3">
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a href="{{route('events.create')}}" class="btn btn-success m-2">Добавить мероприятие</a>
    </div>
    <h3>Мероприятия</h3>
    <table class="table table-bordered small">
        <thead>
            <tr>
                <th>Дата начала</th>
                <th>Дата окончания</th>
                <th>Название события</th>
                <th>Место проведения</th>
                <th>Организатор (Приглашающая сторона)</th>
                <th>Условия участия</th>
                <th>Участники от ЦЭПП</th>
                <th>Резолюция по участию</th>
                <th>Требует освещения в СМИ или соц сетях</th>
                <th>Ссылка на новость</th>
                <th>Добавил мероприятие</th>
                @role('eventchanger')
                <th >Действие</th>
                @endrole
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td>{{$event->begin_date}}</td>
                <td>{{$event->event_end_date}}</td>
                <td>{{$event->event_name}}</td>
                <td>{{$event->event_place}}</td>
                <td>{{$event->organizer}}</td>
                <td>{{$event->conditions}}</td>
                <td>{{$event->cepp_participants}}</td>
                <td>{{$event->resolution}}</td>
                <td>{{$event->media}}</td>
                <td>{{$event->news_link}}</td>
                @isset($event->creator->name)
                <td>{{$event->creator->name}}</td>
                @else
                <td>Неизвестный пользователь</td>
                @endisset
                @role('eventchanger')
                <td><a href="{{route('events.edit', $event->id)}}">изменить</a></td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex">
        {!! $events->links() !!}
    </div>
</div>

@endsection
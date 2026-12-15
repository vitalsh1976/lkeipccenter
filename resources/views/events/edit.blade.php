@extends('layouts.main')

@section('content')
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="conf-container border border-1 rounded p-3 mb-3">
    <h3>Создание мероприятия</h3>
    <form action="{{ route('events.update', $event->id) }}" enctype="multipart/form-data" method="POST" id="create-event">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-4 form-floating">
                <input class="form-control" type="date" id="begin_date" name="begin_date" placeholder="" value="{{old('begin_date', $event->begin_date)}}">
                <label class="ms-3" for="begin_date">Дата начала</label>
            </div>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="date" id="event_end_date" name="event_end_date" placeholder="" value="{{old('event_end_date', $event->event_end_date)}}">
                <label class="ms-3" for="event_end_date">Дата окончания</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="event_name" name="event_name" placeholder="" value="{{old('event_name', $event->event_name)}}">
                <label class="ms-3" for="event_name">Название События</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="event_place" name="event_place" placeholder="" value="{{old('event_place', $event->event_place)}}">
                <label class="ms-3" for="event_place">Место проведения</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="organizer" name="organizer" placeholder="" value="{{old('organizer', $event->organizer)}}">
                <label class="ms-3" for="organizer">Организатор (Приглашающая сторона)</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="conditions" name="conditions" placeholder="" value="{{old('conditions', $event->conditions)}}">
                <label class="ms-3" for="conditions">Условия участия</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="cepp_participants" name="cepp_participants" placeholder="" value="{{old('cepp_participants', $event->cepp_participants)}}">
                <label class="ms-3" for="cepp_participants">Участники от ЦЭПП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="resolution" name="resolution" placeholder="" value="{{old('resolution', $event->resolution)}}">
                <label class="ms-3" for="resolution">Резолюция по участию</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="media" name="media" placeholder="" value="{{old('media', $event->media)}}">
                <label class="ms-3" for="media">Требует освещения в СМИ или соц сетях</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="news_link" name="news_link" placeholder="" value="{{old('news_link', $event->news_link)}}">
                <label class="ms-3" for="news_link">Ссылка на новость</label>
            </div>
        </div>

      
        <div class="row mb-5">
            <div class="col-md-6 offset-md-4">
                <input type="submit" class="btn btn-primary btn-lg" value="Изменить" />
            </div>
        </div>
    </form>
</div>

@endsection
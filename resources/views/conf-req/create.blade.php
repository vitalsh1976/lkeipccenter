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
    <h3>Заявка на проведение конференции</h3>
    <p>(для создания конференции необходимо на позднее, чем за 3 часа до начала, отправить заявку)</p>
    <form action="{{ route('create-conf-req') }}" enctype="multipart/form-data" method="POST" id="create-conf-req">
        @csrf
        @method('POST')
        <div class="row mb-3">
            <div class="col-md-7 form-floating">
                <input class="form-control" type="text" id="conf_name" name="conf_name" placeholder="">
                <label class="ms-3" for="conf_name">Название конференции</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>Формат конференции</h4>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="conf_type" value="Внутренняя конференция" id="conf_type1">
                <label class="form-check-label" for="conf_type1">Внутренняя конференция</label>
            </div>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="conf_type" value="Публичная конференция" id="conf_type2">
                <label class="form-check-label" for="conf_type2">Публичная конференция</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>Режим конференции</h4>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="conf_mode" value="Симметричная" id="conf_mode1">
                <label class="form-check-label" for="conf_mode1">Симметричная (все участники видят и слышат друг друга)</label>
            </div>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="conf_mode" value="Видеоселектор" id="conf_mode2">
                <label class="form-check-label" for="conf_mode2">Видеоселектор (все видят и слышат только докладчиков. Любой может стать докладчиком, для этого он должен быть одобрен ведущим)</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>Дата и время начала конференции, планируемая длительность:</h4>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="date" id="conf_date" name="conf_date" placeholder="">
                <label class="ms-3" for="conf_date">Дата</label>
            </div>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="text" id="conf_time" name="conf_time" placeholder="">
                <label class="ms-3" for="conf_time">Время</label>
            </div>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="text" id="conf_duration" name="conf_duration" placeholder="">
                <label class="ms-3" for="conf_duration">Продолжительность</label>
            </div>
            <div class="col-md-4 form-check m-3">
                <input class="form-check-input" type="checkbox" id="record" name="record" placeholder="">
                <label class="form-check-label" for="record">Запись</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>Выберите зал</h4>
            <div class="col-md-2 form-check m-3">
                <input class="form-check-input" type="checkbox" id="hall1" name="halls[]" value="Конференц-зал СПБ" placeholder="">
                <label class="form-check-label" for="hall1">Конференц-зал СПБ</label>
            </div>
            <div class="col-md-2 form-check m-3">
                <input class="form-check-input" type="checkbox" id="hall2" name="halls[]" value="Конференц-зал Мытищи" placeholder="">
                <label class="form-check-label" for="hall2">Конференц-зал Мытищи</label>
            </div>
            <div class="col-md-2 form-check m-3">
                <input class="form-check-input" type="checkbox" id="hall3" name="halls[]" value="Конференц-зал Москва" placeholder="">
                <label class="form-check-label" for="hall3">Конференц-зал Москва</label>
            </div>
            <div class="col-md-3 form-check m-3">
                <input class="form-check-input" type="checkbox" id="hall4" name="halls[]" value="Переговорная комната Москва" placeholder="">
                <label class="form-check-label" for="hall4">Переговорная комната Москва</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>ФИО и email ответственного лица</h4>
            <div class="col-md-12">
                <!-- <input type="hidden" name="user_id" value="{{$user->id}}"> -->
                <input class="form-control" type="text" id="user_name" name="user_name" placeholder="" value="{{$user->name}}" readonly>
                <input class="form-control mt-1" type="text" id="" name="" placeholder="" value="{{$user->email}}" readonly>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <h4>Если необходимо – материалы для демонстрации на конференции (предоставить не позднее, чем за час до начала мероприятия)</h4>
            <input type="file" name="conf_file">
        </div>
        <hr>
        <div class="row mb-3 ">
            <div class="form-check">
                <label class="form-check-label" for="it_presence">Необходимо ли присутствие сотрудника it отдела на мероприятии</label>
                <input class="form-check-input" type="checkbox" id="it_presence" name="it_presence">
            </div>
        </div>
        <div class="row mb-3">
            <div class="form-check">
                <label class="form-check-label" for="youtube_transl">Необходима ли трансляция на youtube</label>
                <input class="form-check-input" type="checkbox" id="youtube_transl" name="youtube_transl">
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <div class="form-check">
                <label class="form-check-label" for="agreement">В случае непредставления информации в указанные сроки - ответственность за возможные сбои организационного характера, задержки и т.п. происшествия it отдел не несет. Информация о конференции в общем календаре носит информационный характер и не является поводом для создания конференции it отделом</label>
                <input class="form-check-input" type="checkbox" id="agreement" name="agreement">
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-6 offset-md-4">
                <input type="submit" class="btn btn-primary btn-lg" value="Отправить заявку" />
            </div>
        </div>
    </form>
</div>

@endsection
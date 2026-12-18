@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="{{ asset('js/dselect-main/dist/css/dselect.css') }}">
<script src="{{ asset('js/dselect-main/dist/js/dselect.js') }}"></script>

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

<div class="container">
    <div id="change_status_visit">
        <div class="row p-3 border rounded-3">
            <div class="col">
                <h3>Заявка на проход</h3>
                <p>Создал: {{ $visit->creator->name }}</p>
                <p class="h5">Посетитель(и)</p>
                <div class="row justify-content-center">
                    @foreach($visit->guests as $user)
                    <div class="col border rounded p-2 m-1">
                        <p>{{ $user->name }}</p>
                        <p>{{ $user->email }}</p>
                    </div>
                    @endforeach
                </div>
                <p>Дата визита: {{ $visit->visit_date }}</p>
                <p>Время начала: {{ $visit->start_time }}</p>
                <p>Дата окончания: {{ $visit->end_time }}</p>
                <p>Цель визита: {{ $visit->visit_purpose }}</p>
                <p>К кому: {{ $visit->user->name }}</p>
                <p>Статус: @if($visit->status == 1) Проверка @elseif($visit->status == 2) Отклонено @else Утверждено @endif</p>
            </div>
            @isset($visit->transport_id)
            <div class="col">
                <h4>Автомобиль:</h4>
                <p>Гос. номер: {{ $visit->transport->car_number }}</p>
                <p>Модель: {{ $visit->transport->car_model }}</p>
            </div>
            @endisset
        </div>
        <form action="{{ route('change-visit-status', $visit->id) }}" method="POST" class="my-4">
            @csrf
            @method('PUT')
            <div class="form-check">
                <input class="form-check-input" type="radio" name="solution" id="solution1" value="3">
                <label class="form-check-label" for="solution1">
                    Утвердить
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="solution" id="solution2" value="2">
                <label class="form-check-label" for="solution2">
                    Отклонить
                </label>
            </div>
            <div class="mb-3 d-none solution_text my-3">
                <label for="exampleFormControlTextarea1" class="form-label">Укажите причину отклонения заявки</label>
                <textarea class="form-control" name="reason" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
            <button class="btn btn-secondary mt-4" type="submit">Подтвердите решение</button>
        </form>
    </div>
</div>

@endsection
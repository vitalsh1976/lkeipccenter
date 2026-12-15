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
@php
$organization = $visit->guests[0]->organization;
$email = $visit->guests[0]->email;
$phone = $visit->guests[0]->phone;
$guestsArray = $visit->guests->toArray();
$nextIndex = !empty($guestsArray) ? (max(array_keys($guestsArray)) + 1) : 0;
@endphp
<h4 class="text-center">Создание заявки на проход</h4>
<div class="p-3 border rounded">
    <form action="{{ route('visits.update', $visit) }}" method="POST" id="edit-visit-form">
        @csrf
        @method('PUT')
        <div class="row border p-2 m-2 rounded-3" id="visitors-container" data-next-index="{{ $nextIndex }}">
            @foreach ($visit->guests as $index => $visitor)
            <div class="col-8 mt-3 visitor_parent">
                <label class="form-label" for="visitor-0">ФИО гостя</label>
                <div class="d-flex gap-2">
                    <input class="form-control visitors_array" type="text" name="visitors[{{ $index }}][name]" id="visitor-{{ $index }}" placeholder="ФИО гостя" value="{{ $visitor['name'] ?? '' }}">
                    <input class="form-control email_array" type="text" name="visitors[{{ $index }}][email]" id="email-{{ $index }}" placeholder="ФИО гостя" value="{{ $visitor['email'] ?? '' }}">
                    <button type="button" class="remove-visitor btn btn-secondary btn-sm">Удалить</button>
                </div>
            </div>

            @endforeach
            <button type="button" class="btn btn-info addVisitor col-3 mt-5">Добавить гостя</button>
        </div>
        <div class="row">
            <div class="col-6">
                <label class="form-label" for="organization">Организация</label>
                <input class="form-control" type="text" name="organization" id="organization" placeholder="Организация" value="{{ old('organization', $organization) }}">
            </div>

            <div class="col-3">
                <label class="form-label" for="phone">Телефон</label>
                <input class="form-control" type="text" name="phone" id="phone" placeholder="Телефон" value="{{ old('phone', $phone) }}">
            </div>
        </div>
        <div class="row">
            <div class="col-4 my-3">
                <label class="form-label" for="visit_date">Дата посещения</label>
                <input class="form-control" type="date" name="visit_date" id="visit_date" placeholder="Дата посещения" value="{{ old('visit_date', $visit->visit_date) }}">
            </div>
            <div class="col-4 my-3">
                <label class="form-label" for="start_time">Время начала</label>
                <input class="form-control" type="time" name="start_time" id="start_time" placeholder="Время начала" value="{{ old('start_time', $visit->start_time) }}">
            </div>
            <div class="col-4 my-3">
                <label class="form-label" for="end_time">Время окончания</label>
                <input class="form-control" type="time" name="end_time" id="end_time" placeholder="Время окончания" value="{{ old('end_time', $visit->end_time) }}">
            </div>
            <div class="col-5">
                <label class="form-label" for="target_user">К кому пришел</label>
                <select name="target_user" id="target_user">
                    <option value="" selected disabled>Выберите пользователя</option>
                    @foreach($users as $user)
                    <option @if($user->id == old('target_user', $visit->target_user)) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-7">
                <label class="form-label" for="visit_purpose">Цель визита</label>
                <textarea class="form-control" type="text" name="visit_purpose" id="visit_purpose" placeholder="Цель визита">{{ old('visit_purpose', $visit->visit_purpose) }}</textarea>
            </div>
            @php
            $hasTransport = old('_token') !== null
            ? (bool) old('is_transport')
            : (bool) $visit->transport_id;
            @endphp

            <div>
                <div class="col-4 form-check form-check-inline mx-3">
                    <label class="form-check-label" for="is_transport">
                        {{ $visit->transport_id ? 'Автомобиль' : 'Добавить автомобиль' }}
                    </label>
                    <input class="form-check-input" type="checkbox" name="is_transport" id="is_transport" value="1" @checked($hasTransport)>
                </div>

                <div class="car_data row @unless($hasTransport) d-none @endunless">
                    <div class="col-4">
                        <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                        <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number', $visit->transport?->car_number) }}">
                    </div>
                    <div class="col-4">
                        <label class="form-label" for="car_model">Модель автомобиля</label>
                        <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Модель автомобиля" value="{{ old('car_model', $visit->transport?->car_model) }}">
                    </div>
                </div>
            </div>
        </div>

        <input class="btn btn-primary mt-5" type="submit" value="Изменить заявку">
    </form>
</div>

@endsection

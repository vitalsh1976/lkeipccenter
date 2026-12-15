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
<style>
    .nav-tabs .nav-link.active {
        font-weight: bolder;
        cursor: auto;
    }
</style>
<h4 class="text-center">Изменение заявки на автомобиль</h4>
@php $tab = old('access_mode', 'Разовый въезд'); @endphp
<div class="p-3 border rounded">
    <form action="{{ route('transports.update', $transport) }}" method="POST" id="edit-transport-form">
        @csrf
        @method('POST')
        @if($transport->access_mode == 'Разовый въезд')
        <div class="row mt-3">
            <div class="col-3 mt-3">
                <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number', $transport->car_number) }}">
            </div>
            <div class="col-3 mt-3">
                <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model', $transport->car_model) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="target_user">К кому / за кем приехал</label>
                <select name="target_user" id="target_user">
                    @foreach($users as $user)
                    <option @if($user->id == old('target_user', $transport->target_user)) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="date_in">Дата въезда</label>
                <input class="form-control" type="date" name="date_in" id="date_in" placeholder="Выберите дату" value="{{ old('date_in', $transport->date_in) }}">
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="time_in">Время въезда</label>
                <input class="form-control" type="time" name="time_in" id="time_in" placeholder="Выберите время" value="{{ old('time_in', $transport->time_in) }}">
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="long">Разрешение действует (мин)</label>
                <input class="form-control" type="number" name="long" id="long" placeholder="Введите время действия разрешения" value="{{ old('long', $transport->long) }}">
            </div>
        </div>
        @elseif($transport->access_mode == 'Постоянный автомобиль')
        <div class="row">
            <div class="col-6 mt-3">
                <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number', $transport->car_number) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model', $transport->car_model) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="owner_id">Владелец</label>
                <select name="owner_id" id="owner_id">
                    @foreach($users as $user)
                    <option @if($user->id == old('owner_id', $transport->owner_id)) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @elseif($transport->access_mode == 'Погрузка / разгрузка')
        <div class="row mt-3">
            <div class="col-6 mt-3">
                <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number', $transport->car_number) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model', $transport->car_model) }}">
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="date_in">Дата въезда</label>
                <input class="form-control" type="date" name="date_in" id="date_in" placeholder="Выберите дату" value="{{ old('date_in', $transport->date_in) }}">
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="time_in">Время въезда</label>
                <input class="form-control" type="time" name="time_in" id="time_in" placeholder="Выберите время" value="{{ old('time_in', $transport->time_in) }}">
            </div>
            <div class="col-4 mt-3">
                <label class="form-label" for="time_out">Время выезда</label>
                <input class="form-control" type="time" name="time_out" id="time_out" placeholder="Выберите время" value="{{ old('time_out', $transport->time_out) }}">
            </div>
            <div class="col-3 mt-3 ms-3 form-check">
                <label class="form-check-label" for="is_external">Внешний перевозчик</label>
                <input class="form-check-input" type="checkbox" name="is_external" value="1" id="is_external" placeholder="Выберите время" @if(old('is_external')) checked @endif>
            </div>
            <div class="col-8 mt-3">
                <label class="form-label" for="organization">Организация</label>
                <input class="form-control" type="text" name="organization" id="organization" placeholder="Организация" value="{{ old('organization', $transport->organization) }}">
            </div>
            <div class="col-7 mt-3">
                <label class="form-label" for="type_of_cargo">Тип груза</label>
                <input class="form-control" type="text" name="type_of_cargo" id="type_of_cargo" placeholder="Введите тип груза" value="{{ old('type_of_cargo', $transport->type_of_cargo) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="load_zone">Зона погрузки</label>
                <input class="form-control" type="text" name="load_zone" id="load_zone" placeholder="Укажите зону погрузки" value="{{ old('load_zone', $transport->load_zone) }}">
            </div>
            <div class="col-6 mt-3">
                <label class="form-label" for="responsible_employee">Ответственный сотрудник</label>
                <select name="responsible_employee" id="responsible_employee">
                    <option value="" selected disabled>Выберите пользователя</option>
                    @foreach($users as $user)
                    <option @if($user->id == old('responsible_employee', $transport->responsible_employee)) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @else

        @endif
        <input class="btn btn-primary mt-5" type="submit" value="Изменить заявку">
    </form>
</div>

@endsection

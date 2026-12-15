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
<h4 class="text-center">Создание заявки на автомобиль</h4>
@php $tab = old('access_mode', 'Разовый въезд'); @endphp
<div class="p-3 border rounded">

    @csrf
    @method('POST')
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $tab === 'Разовый въезд' ? 'active' : '' }}" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Разовый въезд</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $tab === 'Постоянный автомобиль' ? 'active' : '' }}" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Постоянный автомобиль</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $tab === 'Погрузка / разгрузка' ? 'active' : '' }}" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Погрузка / разгрузка</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">

        <div class="tab-pane fade {{ $tab === 'Разовый въезд' ? 'show active' : '' }}" id="home" role="tabpanel" aria-labelledby="home-tab">
            <form action="{{ route('transports.store') }}" method="POST" id="create-transport-form">
                @csrf
                @method('POST')
                <!-- <input type="hidden" name="active_tab" value="Разовый въезд"> -->
                <div class="row mt-3">
                    <div class="col-3 mt-3">
                        <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                        <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number') }}">
                    </div>
                    <div class="col-3 mt-3">
                        <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                        <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="owner_id">К кому / за кем приехал</label>
                        <select name="target_user" id="target_user">
                            <option value="" selected disabled>Выберите пользователя</option>
                            @foreach($users as $user)
                            <option @if($user->id == auth()->id()) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="date_in">Дата въезда</label>
                        <input class="form-control" type="date" name="date_in" id="date_in" placeholder="Выберите дату" value="{{ old('date_in') }}">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="time_in">Время въезда</label>
                        <input class="form-control" type="time" name="time_in" id="time_in" placeholder="Выберите время" value="{{ old('time_in') }}">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="time_out">Время выезда</label>
                        <input class="form-control" type="time" name="time_out" id="time_out" placeholder="Введите время действия разрешения" value="{{ old('time_out') }}">
                    </div>
                </div>
                <input type="hidden" name="access_mode" id="access_mode" value="Разовый въезд">
                <input class="btn btn-primary mt-5" type="submit" value="Создать заявку">
            </form>
        </div>

        <div class="tab-pane fade {{ $tab === 'Постоянный автомобиль' ? 'show active' : '' }}" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <form action="{{ route('transports.store') }}" method="POST" id="create-transport-form">
                @csrf
                @method('POST')
                <!-- <input type="hidden" name="active_tab" value="Постоянный автомобиль"> -->
                <div class="row">
                    <div class="col-6 mt-3">
                        <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                        <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                        <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="owner_id">Владелец</label>
                        <select name="owner_id" id="owner_id">
                            <option value="" selected disabled>Выберите пользователя</option>
                            @foreach($users as $user)
                            <option @if($user->id == auth()->id()) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <input type="hidden" name="access_mode" id="access_mode" value="Постоянный автомобиль">
                <input class="btn btn-primary mt-5" type="submit" value="Создать заявку">
            </form>
        </div>
        <div class="tab-pane fade {{ $tab === 'Погрузка / разгрузка' ? 'show active' : '' }}" id="contact" role="tabpanel" aria-labelledby="contact-tab">
            <form action="{{ route('transports.store') }}" method="POST" id="create-transport-form">
                @csrf
                @method('POST')
                <!-- <input type="hidden" name="active_tab" value="Погрузка / разгрузка"> -->
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                        <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="car_model">Марка (модель автомобиля)</label>
                        <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Марка" value="{{ old('car_model') }}">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="date_in">Дата въезда</label>
                        <input class="form-control" type="date" name="date_in" id="date_in" placeholder="Выберите дату" value="{{ old('date_in') }}">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="time_in">Время въезда</label>
                        <input class="form-control" type="time" name="time_in" id="time_in" placeholder="Выберите время" value="{{ old('time_in') }}">
                    </div>
                    <div class="col-4 mt-3">
                        <label class="form-label" for="time_out">Время выезда</label>
                        <input class="form-control" type="time" name="time_out" id="time_out" placeholder="Выберите время" value="{{ old('time_out') }}">
                    </div>
                    <div class="col-3 mt-3 ms-3 form-check">
                        <label class="form-check-label" for="is_external">Внешний перевозчик</label>
                        <input class="form-check-input" type="checkbox" name="is_external" value="1" id="is_external" placeholder="Выберите время" @if(old('is_external')) checked @endif>
                    </div>
                    <div class="col-8 mt-3">
                        <label class="form-label" for="organization">Организация</label>
                        <input class="form-control" type="text" name="organization" id="organization" placeholder="Организация" value="{{ old('organization') }}">
                    </div>
                    <div class="col-7 mt-3">
                        <label class="form-label" for="type_of_cargo">Тип груза</label>
                        <input class="form-control" type="text" name="type_of_cargo" id="type_of_cargo" placeholder="Введите тип груза" value="{{ old('type_of_cargo') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="load_zone">Зона погрузки</label>
                        <input class="form-control" type="text" name="load_zone" id="load_zone" placeholder="Укажите зону погрузки" value="{{ old('load_zone') }}">
                    </div>
                    <div class="col-6 mt-3">
                        <label class="form-label" for="responsible_employee">Ответственный сотрудник</label>
                        <select name="responsible_employee" id="responsible_employee">
                            <option value="" selected disabled>Выберите пользователя</option>
                            @foreach($users as $user)
                            <option @if($user->id == auth()->id()) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <input type="hidden" name="access_mode" id="access_mode" value="Погрузка / разгрузка">
                <input class="btn btn-primary mt-5" type="submit" value="Создать заявку">
            </form>
        </div>

    </div>


    </form>
</div>

@endsection

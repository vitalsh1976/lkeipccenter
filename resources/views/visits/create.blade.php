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
<h4 class="text-center">Создание заявки на проход</h4>
<div class="p-3 border rounded">
    <form action="{{ route('visits.store') }}" method="POST" id="create-visit-form">
        @csrf
        @method('POST')
        <div class="row">
            <div class="col-6">
                <label class="form-label" for="visitor">ФИО гостя</label>
                <input class="form-control" type="text" name="visitor" id="visitor" placeholder="ФИО гостя" value="{{ old('visitor') }}">
            </div>
            <div class="col-6">
                <label class="form-label" for="organization">Организация</label>
                <input class="form-control" type="text" name="organization" id="organization" placeholder="Организация" value="{{ old('organization') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-4 my-3">
                <label class="form-label" for="visit_date">Дата посещения</label>
                <input class="form-control" type="date" name="visit_date" id="visit_date" placeholder="Дата посещения" value="{{ old('visit_date') }}">
            </div>
            <div class="col-4 my-3">
                <label class="form-label" for="start_time">Время начала</label>
                <input class="form-control" type="time" name="start_time" id="start_time" placeholder="Время начала" value="{{ old('start_time') }}">
            </div>
            <div class="col-4 my-3">
                <label class="form-label" for="end_time">Время окончания</label>
                <input class="form-control" type="time" name="end_time" id="end_time" placeholder="Время окончания" value="{{ old('end_time') }}">
            </div>
            <div class="col-5">
                <label class="form-label" for="target_user">К кому пришел</label>
                <select name="target_user" id="target_user">
                    <option value="" selected disabled>Выберите пользователя</option>
                    @foreach($users as $user)
                    <option @if($user->id == auth()->id()) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-7">
                <label class="form-label" for="visit_purpose">Цель визита</label>
                <textarea class="form-control" type="text" name="visit_purpose" id="visit_purpose" placeholder="Цель визита" value="{{ old('visit_purpose') }}"></textarea>
            </div>
            <div class="col-2 form-check form-check-inline mx-3">
                <label class="form-check-label" for="is_transport">Автомобиль</label>
                <input class="form-check-input" type="checkbox" name="is_transport" id="is_transport" value="1" @checked(old('is_transport'))>
            </div>
            <div class="car_data row @unless(old('is_transport')) d-none @endunless">
                <div class="col-4">
                    <label class="form-label" for="car_number">Гос. номер автомобиля</label>
                    <input class="form-control" type="text" name="car_number" id="car_number" placeholder="Гос. номер автомобиля" value="{{ old('car_number') }}">
                </div>
                <div class="col-4">
                    <label class="form-label" for="car_model">Модель автомобиля</label>
                    <input class="form-control" type="text" name="car_model" id="car_model" placeholder="Модель автомобиля" value="{{ old('car_model') }}">
                </div>
            </div>
        </div>

        <input class="btn btn-primary mt-5" type="submit" value="Создать заявку">
    </form>
</div>

@endsection

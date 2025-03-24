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
    <h3 class="text-center">Создание заявки на курьерскую доставку</h3>
    <form action="{{ route('store-delivery') }}" enctype="multipart/form-data" method="POST" id="create-delivery">
        @csrf
        @method('POST')
        <div class="row mb-3">
            <div class="col-md-2 form-floating">
                <input class="form-control" type="date" id="request_date" name="request_date" placeholder="" value="{{ old('request_date') }}">
                <label class="ms-3" for="request_date">Дата подачи заявки</label>
            </div>
            <div class="col-md-2 form-floating">
                <input class="form-control" type="time" id="request_time" name="request_time" placeholder="" value="{{ old('request_time') }}">
                <label class="ms-3" for="request_time">Время подачи заявки</label>
            </div>
            <div class="col-md-8 form-floating">
                <input class="form-control" type="text" id="purpose_of_the_trip" name="purpose_of_the_trip" placeholder="" value="{{ old('purpose_of_the_trip') }}">
                <label class="ms-3" for="purpose_of_the_trip">Цель поездки</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-5 form-floating">
                <input class="form-control" type="text" id="letter_number" name="letter_number" placeholder="" value="{{ old('letter_number') }}">
                <label class="ms-3" for="letter_number">Номер исходящего (входящего) письма</label>
            </div>
            <div class="col-md-5 form-floating">
                <input class="form-control" type="text" id="creator" name="creator" placeholder="" disabled value="{{Auth::user()->name}}">
                <label class="ms-3" for="creator">ФИО отправителя</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="department_id" name="department_id">
                    <option selected disabled value="">Выберите отдел</option>
                    @foreach($departments as $dep)
                    <option value="{{ $dep->id }}" @if(old('department_id') == $dep->id) selected @endif>{{ $dep->name }}</option>
                    @endforeach
                </select>
                <label class="ms-3" for="department_id">Отдел</label>
            </div>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="text" id="creator_phone" name="creator_phone" placeholder="" value="{{ old('creator_phone') }}">
                <label class="ms-3" for="creator_phone">Контактный телефон отправителя</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-5 form-floating">
                <input class="form-control" type="text" id="recipient" name="recipient" placeholder="" value="{{ old('recipient') }}">
                <label class="ms-3" for="recipient">Получатель</label>
            </div>
            <div class="col-md-7 form-floating">
                <input class="form-control" type="text" id="delivery_address" name="delivery_address" placeholder="" value="{{ old('delivery_address') }}">
                <label class="ms-3" for="delivery_address">Адрес доставки/забора отправлений/корреспонденции</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 form-floating">
                <input class="form-control" type="text" id="contact_person" name="contact_person" placeholder="" value="{{ old('contact_person') }}">
                <label class="ms-3" for="contact_person">Контактное лицо получателя</label>
            </div>
            <div class="col-md-4 form-floating">
                <input class="form-control" type="text" id="contact_person_phone" name="contact_person_phone" placeholder="" value="{{ old('contact_person_phone') }}">
                <label class="ms-3" for="contact_person_phone">Телефон контактного лица получателя</label>
            </div>
            <div class="col-md-2 form-floating">
                <input class="form-control" type="date" id="delivery_date" name="delivery_date" placeholder="" value="{{ old('delivery_date') }}">
                <label class="ms-3" for="delivery_date">Срок исполнения</label>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-3 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="delivery_type" name="delivery_type" required>
                    <!-- <option selected disabled value="">Выберите отдел</option> -->
                    <option value="Курьерская" @if(old('delivery_type') == "Курьерская") selected @endif>Курьерская</option>
                    <option value="Почтой" @if(old('delivery_type') == "Почтой") selected @endif>Почтой</option>
                </select>
                <label class="ms-3" for="delivery_type">Вид доставки</label>
            </div>
            <div class="col-md-3 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="power_of_attorney" name="power_of_attorney" required>
                    <!-- <option selected disabled value="">Выберите отдел</option> -->
                    <option value="Да" @if(old('power_of_attorney') == "Да") selected @endif>Да</option>
                    <option value="Нет" @if(old('power_of_attorney') == "Нет") selected @endif>Нет</option>
                </select>
                <label class="ms-3" for="power_of_attorney">Доверенность</label>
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
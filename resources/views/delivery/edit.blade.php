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
    <h3 class="text-center">Заявка на доставку</h3>
    <form action="{{ route('update-delivery', $delivery->id) }}" enctype="multipart/form-data" method="POST" id="create-delivery">
        @csrf
        @method('PUT')
        <table class="table table-bordered">
            <tr>
                <td>Дата подачи заявки</td>
                <td>{{ $delivery->request_date }}</td>
            </tr>
            <tr>
                <td>Время подачи заявки</td>
                <td>{{ $delivery->request_time }}</td>
            </tr>
            <tr>
                <td>Цель поездки</td>
                <td>{{ $delivery->purpose_of_the_trip }}</td>
            </tr>
            <tr>
                <td>Номер исходящего (входящего) письма</td>
                <td>{{ $delivery->letter_number }}</td>
            </tr>
            <tr>
                <td>ФИО отправителя</td>
                <td>{{ $delivery->creator->name }}</td>
            </tr>
            <tr>
                <td>Отдел</td>
                <td>{{ $delivery->department->name }}</td>
            </tr>
            <tr>
                <td>Контактный телефон отправителя</td>
                <td>{{ $delivery->creator_phone }}</td>
            </tr>
            <tr>
                <td>Получатель</td>
                <td>{{ $delivery->recipient }}</td>
            </tr>
            <tr>
                <td>Адрес доставки/забора отправлений/корреспонденции</td>
                <td>{{ $delivery->delivery_address }}</td>
            </tr>
            <tr>
                <td>Контактное лицо получателя</td>
                <td>{{ $delivery->contact_person }}</td>
            </tr>
            <tr>
                <td>Телефон контактного лица получателя</td>
                <td>{{ $delivery->contact_person_phone }}</td>
            </tr>
            <tr>
                <td>Срок исполнения</td>
                <td>{{ $delivery->delivery_date }}</td>
            </tr>
            <tr>
                <td>Вид доставки</td>
                <td>{{ $delivery->delivery_type }}</td>
            </tr>
            <tr>
                <td>Доверенность</td>
                <td>{{ $delivery->power_of_attorney }}</td>
            </tr>
        </table>
        
        <div class="row mb-3">
            <div class="col-md-6 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="delivery_status" name="delivery_status" required>
                    <!-- <option selected disabled value="">Выберите отдел</option> -->
                    <option value="На рассмотрении" @if($delivery->delivery_status == "На рассмотрении") selected @endif>На рассмотрении</option>
                    <option value="Исполняется" @if($delivery->delivery_status == "Исполняется") selected @endif>Исполняется</option>
                    <option value="Доставлено" @if($delivery->delivery_status == "Доставлено") selected @endif>Доставлено</option>
                </select>
                <label class="ms-3" for="delivery_status">Статус заявки</label>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-6 offset-md-4">
                <input type="submit" class="btn btn-primary btn-lg" value="Изменить статус" />
            </div>
        </div>
    </form>
</div>

@endsection
@extends('layouts.main')

@section('content')

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<style>
    td.red {
        background-color: #FBCFD0;
    }
    td.blue {
        background-color: #C8EBFA;
    }
    td.green {
        background-color: #C8EFD4;
    }
</style>
<div class="table-responsive">
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a href="{{route('create-delivery')}}" class="btn btn-success m-2">Создать заявку</a>
    </div>
    <table class="table table-bordered caption-top">
    <caption class="h4">Список заявок на доставку</caption>
        <thead>
            <tr>
                <th>Дата подачи заявки</th>
                <th>Время подачи заявки</th>
                <th>Цель поездки</th>
                <!-- <th>Номер исходящего (входящего) письма</th> -->
                <th>ФИО отправителя</th>
                <th>Отдел</th>
                <!-- <th>Контактный телефон отправителя</th> -->
                <th>Получатель</th>
                <!-- <th>Адрес доставки/забора отправлений/корреспонденции</th> -->
                <!-- <th>Контактное лицо получателя</th> -->
                <!-- <th>Телефон контактного лица получателя</th> -->
                <th>Срок исполнения</th>
                <!-- <th>Вид доставки</th> -->
                <!-- <th>Доверенность</th> -->
                <th>Статус</th>
                @role('secretariat')
                <th>Действие</th>
                @endrole
            </tr>
        </thead>
        <tbody>
            @foreach($deliveries as $delivery)
            <tr>
                <td>{{ $delivery->request_date }}</td>
                <td>{{ $delivery->request_time }}</td>
                <td>{{ $delivery->purpose_of_the_trip }}</td>
                <!-- <td>{{ $delivery->letter_number }}</td> -->
                <td>{{ $delivery->creator->name }}</td>
                <td>{{ $delivery->department->name }}</td>
                <!-- <td>{{ $delivery->creator_phone }}</td> -->
                <td>{{ $delivery->recipient }}</td>
                <!-- <td>{{ $delivery->delivery_address }}</td> -->
                <!-- <td>{{ $delivery->contact_person }}</td> -->
                <!-- <td>{{ $delivery->contact_person_phone }}</td> -->
                <td>{{ $delivery->delivery_date }}</td>
                <!-- <td>{{ $delivery->delivery_type }}</td> -->
                <!-- <td>{{ $delivery->power_of_attorney }}</td> -->
                <td class="@if($delivery->delivery_status == 'На рассмотрении') red @elseif($delivery->delivery_status == 'Исполняется') blue @else green @endif" >{{ $delivery->delivery_status }}</td>
                @role('secretariat')
                <td><a class="btn btn-info" href="{{ route('edit-delivery', $delivery->id) }}">Менять Статус</a></td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex">
    {!! $deliveries->links() !!}
</div>

@endsection
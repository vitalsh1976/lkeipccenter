@extends('layouts.main')

@section('content')
<!-- <link rel="stylesheet" href="{{ asset('js/dselect-main/dist/css/dselect.css') }}">
<script src="{{ asset('js/dselect-main/dist/js/dselect.js') }}"></script> -->

@if ($errors->any())
<div class="alert alert-danger js-errors">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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

<div class="container">
    <a href="{{ route('transports.create') }}" class="btn btn-dark my-5">Создать заявку</a>
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Создал</th>
                    <th>Гос. номер</th>
                    <th>Модель</th>
                    <th>Дата визита</th>
                    <th>Начало визита</th>
                    <th>Конец визита</th>
                    <th>Тип</th>
                    <th>Статус</th>
                    <!-- <th>К кому</th>
                    <th>Транспорт</th>
                    <th>Статус</th>
                    <th>Действие</th> -->
                </tr>
            </thead>
            <tbody>
                @foreach($transports as $transport)
                <tr>
                    <td>{{ $transport->creator->name }}</td>
                    <td>{{ $transport->car_number }}</td>
                    <td>{{ $transport->car_model }}</td>
                    <td>{{ $transport->date_in }}</td>
                    <td>{{ $transport->time_in }}</td>
                    <td>{{ $transport->time_out }}</td>
                    <td>{{ $transport->access_mode }}</td>
                    <td>@if($transport->status == 1) <p class="text-warning fw-bold">Проверка</p> @elseif($transport->status == 2) <p class="text-danger fw-bold">Отклонено</p>@else <p class="text-success fw-bold">Утверждено</p> @endif</td>
                    <!-- тут можно сделать ссылку на транспорт -->
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

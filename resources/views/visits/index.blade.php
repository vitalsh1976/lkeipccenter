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
    <a href="{{ route('visits.create') }}" class="btn btn-dark my-5">Создать заявку</a>
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Создал</th>
                    <th>Гость(и)</th>
                    <th>Дата визита</th>
                    <th>Начало визита</th>
                    <th>Конец визита</th>
                    <th>К кому</th>
                    <th>Транспорт</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visits as $visit)
                <tr>
                    <td>{{ $visit->creator->name }}</td>
                    <td>
                        @foreach($visit->guests as $guest)
                        <p>{{ $guest->name }}</p>@if (!$loop->last)@endif
                        @endforeach
                    </td>
                    <td>{{ $visit->visit_date }}</td>
                    <td>{{ $visit->start_time }}</td>
                    <td>{{ $visit->end_time }}</td>
                    <td>{{ $visit->user->name }}</td>
                    <!-- тут можно сделать ссылку на транспорт -->
                    <td>@isset($visit->transport_id) {{$visit->transport->car_number}} <br> {{$visit->transport->car_model}} @else Нет @endisset</td>
                    <td>@if($visit->status == 1) <p class="text-warning fw-bold">Проверка</p> @elseif($visit->status == 2) <p class="text-danger fw-bold">Отклонено</p>
                    @foreach($visit->reasons as $reason)
                    <p class="m-1 p-1 border rounded"><small>{{ $reason->message }}</small></p>
                    @endforeach
                    @else <p class="text-success fw-bold">Утверждено</p> @endif</td>
                    <td>@if($visit->creator->id == auth()->id()) <a href="/visits/{{$visit->id}}/edit">Изменить</a> @else <a href="/visits/{{$visit->id}}">Изменить статус</a> @endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

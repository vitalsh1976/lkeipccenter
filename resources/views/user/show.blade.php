@extends('layouts.main')

@section('content')
<div class="user-show-container row justify-content-center me-5">
    <div class="card mb-3 py-2" style="max-width: 900px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="https://github.com/mdo.png" class="img-fluid rounded-circle" alt="user-logo">
            </div>
            <div class="col-md-8">
                <div class="card-body ms-3">
                    <h5 class="card-title">Информация о сотруднике</h5>
                    <p>ФИО: {{$user->name}}</p>
                    <p>Электронная почта: {{$user->email}}</p>
                    <p>Внутренний номер: {{$user->inner_number}}</p>
                    <p>Корпоративный номер: {{$user->corp_mobile_number}}</p>
                    <p>Отдел: {{$user->department->name}}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
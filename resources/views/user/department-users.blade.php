@extends('layouts.main')

@section('content')

<div class="users-container">
    @if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <p>{{ $message }}</p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <table class="table table-bordered caption-top">
        <caption>Список сотрудников отдела &laquo;{{ $department->name }}&raquo;</caption>
        <thead>
            <tr>
                <th scope="col">№ п/п</th>
                <th scope="col">ФИО</th>
                <th scope="col">Email</th>
                <!-- <th scope="col">Отдел</th> -->
                <th scope="col">Кабинет</th>
                <th scope="col">Моб. тел</th>
                <th scope="col">Внутр. тел</th>
                <th scope="col">Заместитель</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>

                <th scope="row">{{$loop->iteration}}</th>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <!-- <td>@isset($user->department->name){{ $user->department->name }} @endisset</td> -->
                <td>{{ $user->cabinet_number }}</td>
                <td>{{ $user->mobile_phone }}</td>
                <td>{{ $user->inner_phone }}</td>
                <td>
                    @if($user->id != $department->is_boss)
                    <form action="{{ route('change-deputy', [$department, $user->id]) }}" method="POST" class="auto-submit-form">
                        @csrf
                        @method('PATCH')

                        <!-- <input type="hidden" name="is_active" value="0"> -->
                        <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                            name="is_deputy"
                            value="1"
                            @checked(old('is_deputy', $department->is_deputy == $user->id ? $department->is_deputy : false))
                        onchange="this.form.submit()"
                        >
                        </div>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
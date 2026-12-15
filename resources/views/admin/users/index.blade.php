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
    <caption>Список сотрудников</caption>
        <thead>
            <tr>
                <th scope="col">№ п/п</th>
                <th scope="col">ФИО</th>
                <th scope="col">Email</th>
                <th scope="col">Отдел</th>
                <th scope="col">Кабинет</th>
                <th scope="col">Моб. тел</th>
                <th scope="col">Внутр. тел</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>

                <th scope="row">{{$loop->iteration}}</th>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td>@isset($user->department->name){{ $user->department->name }} @endisset</td>
                <td>{{ $user->cabinet_number }}</td>
                <td>{{ $user->mobile_phone }}</td>
                <td>{{ $user->inner_phone }}</td>
                <td>
                    <a href="{{ route('users.edit', $user->id) }}">Редактировать</a>
                </td>
                <td>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <!-- <input type="hidden" name="chapter_id" value=""> -->
                        <button onclick="return confirm('Вы уверены, что хотите удалить сотрудника?');" type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection

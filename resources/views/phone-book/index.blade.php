@extends('layouts.main')

@section('content')
@role('secretariat')
<script>
    var caneditbook = true
</script>
@else
<script>
    var caneditbook = false
</script>
@endrole
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<ul>
    @foreach($towns as $town)
    <li>
        <a href="{{ route('phone-book', $town->slug) }}" class="nav-link text-black">
            <svg class="bi me-2" width="16" height="16">
                <use xlink:href="#people-circle"></use>
            </svg>
            {{$town->name}}
        </a>
    </li>
    @endforeach
</ul>
<h1>Телефонная книга {{ $filial->name}}</h1>

<style>
    .sort {
        /* padding: 8px 30px; */
        border-radius: 6px;
        border: none;
        display: inline-block;
        color: #fff;
        text-decoration: none;
        background-color: #28a8e0;
        height: 30px;
    }

    .sort:hover {
        text-decoration: none;
        background-color: #1b8aba;
    }

    .sort:focus {
        outline: none;
    }

    .sort:after {
        display: inline-block;
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-bottom: 5px solid transparent;
        content: "";
        position: relative;
        top: -10px;
        right: -5px;
    }

    .sort.asc:after {
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 5px solid #fff;
        content: "";
        position: relative;
        top: 4px;
        right: -5px;
    }

    .sort.desc:after {
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-bottom: 5px solid #fff;
        content: "";
        position: relative;
        top: -4px;
        right: -5px;
    }

    .pagination li {
        display: inline-block;
        padding: 5px 10px;
    }
    .pagination li.active {
        border: 2px solid blue;
        border-radius: 3px;
        background-color: blue;
        
    }
    .pagination li.active a {
        color: white;
        font-weight: bold;
    }
    .pagination li a {
        text-decoration: none;
    }
</style>

<div id="phoneBook">
    <div class="row mb-2">
        <div class="search col-8">
            <div class="row">
                <div class="col-6">
                    <input type="text" placeholder="Поиск" id="search_input" class="search_input form-control mt-4">
                </div>
                <div class="col-6">
                    <button class="sort mt-4" data-sort="fio">Сортировать по ФИО</button>
                    <button class="sort mt-4" data-sort="department">Сортировать по отделу</button>
                </div>
                <!-- <div class="col-2"> -->
                <!-- <button id="find_phone_book" class="btn btn-dark mt-4">Искать</button> -->
                <!-- </div> -->
            </div>
        </div>
        @role('secretariat')
        <div class="create-cont col-4">
            <a href="{{ route('phone-book.create') }}" class="btn btn-info mt-4 float-end">Создать новую запись</a>
        </div>
        @endrole
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Должность</th>
                <th scope="col">ФИО</th>
                <th scope="col">Добавочный номер</th>
                <th scope="col">Корпоративный мобильный</th>
                <th scope="col">Отдел</th>

                @role('secretariat')
                <th scope="col" colspan="2">Действие</th>
                @endrole
            </tr>
        </thead>
        <tbody class="list">
            @foreach($phones as $phone)
            <tr>
                <th>{{$phone->job_title}}</th>
                <td class="fio">{{$phone->full_name}}</td>
                <td>{{$phone->dob_number}}</td>
                <td>{{$phone->corp_mobile_number}}</td>
                <td class="department">{{$phone->department->name}}</td>
                @role('secretariat')
                <td>
                    <a class="btn btn-secondary" href="{{ route('phone-book.edit', $phone->id) }}">Изменить</a>
                </td>
                <td>
                    <form action="{{ route('phone-book.destroy', $phone->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <!-- <input type="hidden" name="chapter_id" value=""> -->
                        <button onclick="return confirm('Вы уверены, что хотите удалить запись?');" type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
    <ul class="pagination"></ul>
</div>

<script src="/js/list.js"></script>

@endsection
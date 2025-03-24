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

<div class="conf-reqs-container border border-1 rounded p-3 mb-3">
    <h3>Поданные заявки на видео конференции</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Наименование</th>
                <th>Дата</th>
                <th>Время</th>
                <th>Длительность</th>
                <th>Тип</th>
                <th>Режим</th>
                <th>Запись</th>
                <th>Залы</th>
                <th>Заказчик</th>
                <th>Файл</th>
                <th>IT сотрудник</th>
                <th>Youtube</th>
            </tr>
        </thead>
        <tbody>
            @foreach($confs as $conf)
            <tr>
                <td>{{$conf->conf_name}}</td>
                <td>{{$conf->conf_date}}</td>
                <td>{{$conf->conf_time}}</td>
                <td>{{$conf->conf_duration}}</td>
                <td>{{$conf->conf_type}}</td>
                <td>{{$conf->conf_mode}}</td>
                <td>{{$conf->record ? 'Да' : 'Нет'}}</td>
                <td>{!! $conf->halls !!}</td>
                <td>{{$conf->user->name}}</td>
                <td>
                    @empty($conf->file_path)
                    -
                    @else
                    <a download href="/storage/{{ $conf->file_path }}">Ссылка</a>
                    @endempty
                </td>
                <td>{{$conf->it_presence ? 'Да' : 'Нет'}}</td>
                <td>{{$conf->youtube_transl ? 'Да' : 'Нет'}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex">
        {!! $confs->links() !!}
    </div>
</div>

@endsection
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

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Заявитель</th>
                <th>Наименование ОНВ</th>
                <th>Код ОНВ</th>
                <th>Заявка</th>
                <th>Дата поступления</th>
                <th>Входящий номер</th>
                <th>Основной ИТС</th>
                <th>Дополнительный ИТС</th>
                <th>Исполнитель</th>
                <th>Вид заявки</th>
                <th>Срок ЭП</th>
                <th>Вид ЭП</th>
                <th>ЭП</th>
                <th>ЭП в редактируемом формате</th>
                <th>Дата загрузки ЭП</th>
                <th>Примечание</th>
                <th>Тип заявки</th>
                <th>Праздники</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kers as $ker)
            <tr>
                <td>{{ $ker->applicant }}</td>
                <td>{{ $ker->onv_name }}</td>
                <td>{{ $ker->onv_code }}</td>
                <td>{{ $ker->application }}</td>
                <td>{{ $ker->receipt_date }}</td>
                <td>{{ $ker->inner_number }}</td>
                <td>{{ $ker->main_its }}</td>
                <td>{{ $ker->submain_its }}</td>
                <td>{{ $ker->department->name }}</td>
                <td>{{ $ker->application_type }}</td>
                <td>{{ $ker->ep_date }}</td>
                <td>{{ $ker->ep_kind }}</td>
                <td><a href="{{ $ker->ep_pdf_path }}" target="_blank">Ссылка на документ</a></td>
                <td><a href="{{ $ker->ep_word_path }}">Ссылка на документ</a></td>
                <td>{{ $ker->ep_loading_date }}</td>
                <td>{{ $ker->description }}</td>
                <td>{{ $ker->application_pretype }}</td>
                <td>{{ $ker->celebrity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="d-flex">
    {!! $kers->links() !!}
</div>

@endsection
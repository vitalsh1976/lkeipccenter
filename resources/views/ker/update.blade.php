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
    <h3>Создание заявки на получение КЭР</h3>
    <form action="{{ route('change-ker', $ker->id) }}" enctype="multipart/form-data" method="POST" id="update-ker">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="applicant" name="applicant" placeholder="" value="{{ $ker->applicant }}">
                <label class="ms-3" for="applicant">Заявитель</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="onv_name" name="onv_name" placeholder="" value="{{ $ker->onv_name }}">
                <label class="ms-3" for="onv_name">Наименование ОНВ</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="onv_code" name="onv_code" placeholder="" value="{{ $ker->onv_code }}">
                <label class="ms-3" for="onv_code">Код ОНВ</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="application" name="application" placeholder="" value="{{ $ker->application }}">
                <label class="ms-3" for="application">Заявка</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="receipt_date" name="receipt_date" placeholder="" value="{{ $ker->receipt_date }}">
                <label class="ms-3" for="receipt_date">Дата поступления</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="inner_number" name="inner_number" placeholder="" value="{{ $ker->inner_number }}">
                <label class="ms-3" for="inner_number">Входящий номер</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="main_its" name="main_its" placeholder="" value="{{ $ker->main_its }}">
                <label class="ms-3" for="main_its">Основной ИТС</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder="" value="{{ $ker->submain_its }}">
                <label class="ms-3" for="submain_its">Дополнительный ИТС</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="department" name="department" required>
                    <!-- <option selected disabled value="">Выберите отдел</option> -->
                    @foreach($departments as $dep)
                    <option value="{{ $dep->id }}" @if($ker->department->id == $dep->id) selected @endif>{{ $dep->name }}</option>
                    @endforeach
                </select>
                <label class="ms-3" for="submain_its">Исполнитель</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="application_type" name="application_type" required>
                    <!-- <option selected disabled value="">Выберите вид заявки</option> -->
                    <option value="Первичная" @if($ker->application_type == 'Первичная') selected @endif>Первичная</option>
                    <option value="Доработанная" @if($ker->application_type == 'Доработанная') selected @endif>Доработанная</option>
                </select>
                <label class="ms-3" for="submain_its">Вид заявки</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="ep_date" name="ep_date" placeholder="" value="{{ $ker->ep_date }}">
                <label class="ms-3" for="ep_date">Срок ЭП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="ep_kind" name="ep_kind" required>
                    <!-- <option selected disabled value="">Выберите вид заявки</option> -->
                    <option value="Положительная" @if($ker->ep_kind == 'Положительная') selected @endif>Положительная</option>
                    <option value="Отрицательная" @if($ker->ep_kind == 'Отрицательная') selected @endif>Отрицательная</option>
                </select>
                <label class="ms-3" for="submain_its">Вид ЭП</label>
            </div>
        </div>

        <div class="border p-3" id="now_word_file">
            <h5 for="now_word_file" class="form-label">ЭП в редактируемом формате</h5>
            <div class="row mb-3">
                <p>Текущий файл <a href="{{ $ker->ep_word_path }}">Текущий файл</a></p>
            </div>
            <p>Для замены выберите другой файл</p>
            <div class="row mb-3">
                <div class="col-md-10">
                    <label for="ep_word_path" class="form-label">ЭП в редактируемом формате</label>
                    <input name="ep_word_path" accept=".doc,.docx,.xml,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" type="file" id="ep_word_path" class="form-control" />
                </div>
            </div>
        </div>

        <div class="border p-3" id="now_pdf_file">
            <h5 for="now_pdf_file" class="form-label">ЭП</h5>
            <div class="row mb-3">
                <p>Текущий файл <a href="{{ $ker->ep_pdf_path }}" target="_blank">Текущий файл</a></p>
            </div>
            <p>Для замены выберите другой файл</p>
            <div class="row mb-3">
                <div class="col-md-10">
                    <label for="ep_pdf_path" class="form-label">ЭП</label>
                    <input name="ep_pdf_path" accept=".pdf" type="file" id="ep_pdf_path" class="form-control" />
                </div>
            </div>
        </div>


        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="ep_loading_date" name="ep_loading_date" placeholder="" value="{{ $ker->ep_loading_date }}">
                <label class="ms-3" for="ep_loading_date">Дата загрузки ЭП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="description" name="description" placeholder="" value="{{ $ker->description }}">
                <label class="ms-3" for="description">Примечание</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="application_pretype" name="application_pretype" placeholder="" value="{{ $ker->application_pretype }}">
                <label class="ms-3" for="application_pretype">Тип заявки</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="celebrity" name="celebrity" placeholder="" value="{{ $ker->celebrity }}">
                <label class="ms-3" for="celebrity">Праздники</label>
            </div>
        </div>



        <div class="row mb-5">
            <div class="col-md-6 offset-md-4">
                <input type="submit" class="btn btn-primary btn-lg" value="Отправить заявку" />
            </div>
        </div>
    </form>
</div>

@endsection
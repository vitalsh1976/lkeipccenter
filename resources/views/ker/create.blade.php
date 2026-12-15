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
    <form action="{{ route('store-ker') }}" enctype="multipart/form-data" method="POST" id="create-ker">
        @csrf
        @method('POST')
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="applicant" name="applicant" placeholder="">
                <label class="ms-3" for="applicant">Заявитель</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="onv_name" name="onv_name" placeholder="">
                <label class="ms-3" for="onv_name">Наименование ОНВ</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="onv_code" name="onv_code" placeholder="">
                <label class="ms-3" for="onv_code">Код ОНВ</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="application" name="application" placeholder="">
                <label class="ms-3" for="application">Заявка</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="receipt_date" name="receipt_date" placeholder="">
                <label class="ms-3" for="receipt_date">Дата поступления</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="inner_number" name="inner_number" placeholder="">
                <label class="ms-3" for="inner_number">Входящий номер</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="main_its" name="main_its" placeholder="">
                <label class="ms-3" for="main_its">Основной ИТС</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder="">
                <label class="ms-3" for="submain_its">Дополнительный ИТС</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="department" name="department" required>
                    <option selected disabled value="">Выберите отдел</option>
                    @foreach($departments as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                    @endforeach
                </select>
                <label class="ms-3" for="submain_its">Исполнитель</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="application_type" name="application_type" required>
                    <option selected disabled value="">Выберите вид заявки</option>
                    <option value="Первичная">Первичная</option>
                    <option value="Доработанная">Доработанная</option>
                </select>
                <label class="ms-3" for="submain_its">Вид заявки</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="ep_date" name="ep_date" placeholder="">
                <label class="ms-3" for="ep_date">Срок ЭП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <!-- <input class="form-control" type="text" id="submain_its" name="submain_its" placeholder=""> -->
                <select class="form-select" id="ep_kind" name="ep_kind" required>
                    <option selected disabled value="">Выберите вид заявки</option>
                    <option value="Положительная">Положительная</option>
                    <option value="Отрицательная">Отрицательная</option>
                </select>
                <label class="ms-3" for="submain_its">Вид ЭП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10">
                <label for="ep_word_path" class="form-label">ЭП в редактируемом формате</label>
                <input name="ep_word_path" accept=".doc,.docx,.xml,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" type="file" id="ep_word_path" class="form-control" />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10">
                <label for="ep_pdf_path" class="form-label">ЭП</label>
                <input name="ep_pdf_path" accept=".pdf" type="file" id="ep_pdf_path" class="form-control" />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="date" id="ep_loading_date" name="ep_loading_date" placeholder="">
                <label class="ms-3" for="ep_loading_date">Дата загрузки ЭП</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="description" name="description" placeholder="">
                <label class="ms-3" for="description">Примечание</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="application_pretype" name="application_pretype" placeholder="">
                <label class="ms-3" for="application_pretype">Тип заявки</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-10 form-floating">
                <input class="form-control" type="text" id="celebrity" name="celebrity" placeholder="">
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
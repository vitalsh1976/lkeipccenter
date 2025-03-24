@extends('layouts.main')

@section('content')
@if ($errors->any())
<div class="alert alert-danger js-errors">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="conf-container border border-1 rounded p-3 mb-3">
    <h3>Заявка на создание публикации.</h3>
    <form action="{{ route('create-appl-publ') }}" enctype="multipart/form-data" method="POST" id="create-appl-publ">
        @csrf
        @method('POST')
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="publ_name" name="publ_name" placeholder="">
                <label class="ms-3" for="publ_name">Название публикации</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3 mx-2">
            <h4>Статус публикации</h4>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="publ_status" value="0" id="pabl_status1">
                <label class="form-check-label" for="pabl_status1">Открытая</label>
            </div>
            <div class="col-md-6 form-check">
                <input class="form-check-input" type="radio" name="publ_status" value="1" id="pabl_status2">
                <label class="form-check-label" for="pabl_status2">Закрытая</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3 mx-2">
            <h4>Тип публикации</h4>
            <div class="col-md-4 form-check">
                <input class="form-check-input" type="radio" name="publ_type" value="0" id="publ_type1">
                <label class="form-check-label" for="publ_type1">Статья</label>
            </div>
            <div class="col-md-4 form-check">
                <input class="form-check-input" type="radio" name="publ_type" value="1" id="publ_type2">
                <label class="form-check-label" for="publ_type2">Книга</label>
            </div>
            <div class="col-md-4 form-check">
                <input class="form-check-input" type="radio" name="publ_type" value="2" id="publ_type3">
                <label class="form-check-label" for="publ_type3">Международные отчеты</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="authors" name="authors" placeholder="">
                <label class="ms-3" for="authors">Авторы</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="chapter" name="chapter" placeholder="">
                <label class="ms-3" for="chapter">Название раздела, к которому относится публикация (пример: НДТ или Экспертная поддержка)</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <input class="form-control" type="text" id="edition_name" name="edition_name" placeholder="">
                <label class="ms-3" for="edition_name">Название издания (пример: Доброхотова М., Скобелев К., Вертышев С.)</label>
            </div>
        </div>
        <hr>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <textarea class="form-control" rows="5" style="height:100%;" type="text" id="annotation" name="annotation" placeholder=""></textarea>
                <label class="ms-3" for="annotation">Краткая аннотация (максимум 1150 символов):</label>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-12 form-floating">
                <textarea class="form-control" rows="5" style="height:100%;" type="text" id="keywords" name="keywords" placeholder=""></textarea>
                <label class="ms-3" for="keywords">Ключевые слова (максимум 1150 символов):</label>
            </div>
        </div>
        <div class="row mb-3 border p-2">
            <div class="col-6">
                <h6>Изображение (формат jpg, jpeg, png)</h6>
                <input type="file" name="publ_image" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            </div>
            <div class="col-6">
                <h6>Файлы публикации (формат pdf)</h6>
                <input type="file" name="publ_file" size="40" accept=".pdf" class="form-control mb-1">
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
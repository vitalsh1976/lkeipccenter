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
<form action="{{route('create-one-news')}}" enctype="multipart/form-data" method="POST" id="create-news-form">
    @csrf
    @method('POST')
    <div class="mb-3">
        <label for="title" class="form-label">Название новости</label>
        <input type="text" name="title" id="title" placeholder="Название новости" class="form-control" value="{{ old('title') }}">
    </div>
    <div class="mb-3">
        <label for="author" class="form-label">Автор (ответственное лицо, не для размещения на сайте)</label>
        <input type="text" name="author" id="author" placeholder="Автор новости" value="{{Auth::user()->name}}" class="form-control">
    </div>
    <div class="mb-3">
        <label for="text" class="form-label">Текст новости (максимум 9000 символов)</label>
        <textarea name="text" id="text" cols="30" rows="10" placeholder="Текст новости" class="form-control">{{ old('text') }}</textarea>
    </div>
    <!-- 29.08.2023 -->
    <div class="my-4 text-center">
        <h5>Сайты для размещения</h5>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="sites[]" id="cepp" value="cepp" {{old('sites.0') == 'cepp' ? "checked" : ""}}>
            <label class="form-check-label" for="cepp">ЦЭПП</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="sites[]" id="buro" value="buro" {{old('sites.1') == 'buro' || old('sites.0') == 'buro' ? "checked" : ""}}>
            <label class="form-check-label" for="buro">БЮРО НДТ</label>
        </div>
    </div>
    <!-- 29.08.2023 -->
    <div class="mb-3">
        <label for="comments" class="form-label">Комментарии (не для размещения на сайте)</label>
        <textarea name="comments" id="comments" cols="30" rows="10" placeholder="Комментарий" class="form-control">{{ old('comments') }}</textarea>
    </div>
    <div class="row mb-3 border p-2">
        <div class="col-6">
            <h6>Изображения (формат jpg, jpeg, png)</h6>
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
        </div>
        <div class="col-6">
            <h6>Файлы новости (формат pdf,doc,docx)</h6>
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
        </div>
    </div>
    <div class="mb-3">
        <input type="submit" class="submitter btn btn-primary btn-lg" value="Отправить">
    </div>
</form>

@endsection
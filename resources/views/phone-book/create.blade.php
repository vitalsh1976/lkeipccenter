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

<form class="row g-3" method="POST" action="{{ route('phone-book.store') }}">
    @csrf
    <div class="col-md-4">
        <label for="jobtitle" class="form-label">Должность</label>
        <input type="text" class="form-control" name="jobtitle" id="jobtitle" value="" required>
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-6">
        <label for="fio" class="form-label">ФИО</label>
        <input type="text" class="form-control" id="fio" name="fio" value="">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-2">
        <label for="dob_number" class="form-label">Доб. номер</label>
        <input type="text" class="form-control" id="dob_number" name="dob_number" value="">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-3">
        <label for="corp_mob_number" class="form-label">Корпоративный моб.</label>
        <input type="text" class="form-control" id="corp_mob_number" name="corp_mob_number" value="">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-5">
        <label for="department" class="form-label">Отдел</label>
        <select class="form-select" id="department" name="department" required>
            <option selected disabled value="">Выберите отдел</option>
            @foreach($departments as $dep)
            <option value="{{ $dep->id }}">{{ $dep->name }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">
            Please select a valid state.
        </div>
    </div>
    <div class="col-md-4">
        <label for="filial" class="form-label">Филиал</label>
        <select class="form-select" id="filial" name="filial" required>
            <option selected disabled value="">Выберите филиал</option>
            @foreach($filials as $fil)
            <option value="{{ $fil->id }}">{{ $fil->name }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">
            Please select a valid state.
        </div>
    </div>
    <div class="col-md-4">
        <button class="btn btn-primary mt-2" type="submit">Сохранить</button>
    </div>
</form>

@endsection
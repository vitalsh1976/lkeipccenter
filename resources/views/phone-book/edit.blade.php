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
<form class="row g-3" method="POST" action="{{ route('phone-book.update', $phoneBook->id) }}">
    @csrf
    @method('PUT')
    <div class="col-md-4">
        <label for="jobtitle" class="form-label">Должность</label>
        <input type="text" class="form-control" name="jobtitle" id="jobtitle" value="{{$phoneBook->job_title}}" required>
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-6">
        <label for="fio" class="form-label">ФИО</label>
        <input type="text" class="form-control" id="fio" name="fio" value="{{$phoneBook->full_name}}">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-2">
        <label for="dob_number" class="form-label">Доб. номер</label>
        <input type="text" class="form-control" id="dob_number" name="dob_number" value="{{$phoneBook->dob_number}}">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-3">
        <label for="corp_mob_number" class="form-label">Корпоративный моб.</label>
        <input type="text" class="form-control" id="corp_mob_number" name="corp_mob_number" value="{{$phoneBook->corp_mobile_number}}">
        <div class="valid-feedback">
            Looks good!
        </div>
    </div>
    <div class="col-md-5">
        <label for="department" class="form-label">Отдел</label>
        <select class="form-select" id="department" name="department" required>
            @foreach($departments as $dep)
            <option @if($dep->id == $phoneBook->department_id) selected @endif value="{{ $dep->id }}">{{ $dep->name }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">
            Please select a valid state.
        </div>
    </div>
    <div class="col-md-4">
        <label for="filial" class="form-label">Филиал</label>
        <select class="form-select" id="filial" name="filial" required>
            @foreach($filials as $fil)
            <option @if($fil->id == $phoneBook->town_id) selected @endif value="{{ $fil->id }}">{{ $fil->name }}</option>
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
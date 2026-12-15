@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="{{ asset('js/dselect-main/dist/css/dselect.css') }}">
<script src="{{ asset('js/dselect-main/dist/js/dselect.js') }}"></script>
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form id="create_assignment" class="row" action="{{ route('assignment-update', $assignment->id) }}" method="POST">
    @csrf
    @method('PUT')
    @role('secretariat')
    <div class="mb-3 col-12">
        <label for="assignment_text" class="form-label">Поручение</label>
        <input type="text" name="assignment_text" id="assignment_text" placeholder="Поручение" @if((old('assignment_text')) !== null) value="{{old('assignment_text')}}" @else value="{{ $assignment->assignment_text }}" @endif class="form-control">
    </div>
    <div class="mb-3 col-4">
        <label for="start_date" class="form-label">Дата создания</label>
        <input type="date" name="start_date" id="start_date" placeholder="Дата создания" class="form-control" @if((old('start_date')) !== null) value="{{old('start_date')}}" @else value="{{ $assignment->start_date }}" @endif>
    </div>
    <div class="mb-3 col-4">
        <label for="end_date" class="form-label">Срок исполнения</label>
        <input type="date" name="end_date" id="end_date" placeholder="Срок исполнения" class="form-control" @if((old('end_date')) !== null) value="{{old('end_date')}}" @else value="{{ $assignment->end_date }}" @endif>
    </div>
    
    <div class="mb-3 col-4">
        <label for="executor_id" class="form-label">Ответственный</label>
        <select name="executor_id[]" class="form-select" id="executor_id" multiple>
            <option value="">Выберите исполнителя</option>
            @foreach($users as $user)
                @if(old('executor_id') !== null && !empty(old('executor_id')))
                    <option @if(collect(old('executor_id'))->contains($user->id)) selected @endif value="{{ $user->id }}">{{$user->name}}</option>
                @else
                    
                    @if($assignment->user->contains($user->id))
                    <option selected value="{{ $user->id }}">{{$user->name}}</option>
                    @else
                    <option value="{{ $user->id }}">{{$user->name}}</option>
                    @endif
                    
                @endif
            @endforeach
        </select>
    </div>
    <div class="mb-3 col-4">
        <label for="assignment_status_id" class="form-label">Контроль исполнения</label>
        <select name="assignment_status_id" class="form-select" id="assignment_status_id">
            <option value="">Выберите статус</option>
            @foreach($statuses as $status)
            @if(session('old_assignment_status_id') !== null)
            <option @if(session('old_assignment_status_id') == $status->id) selected @endif value="{{ $status->id }}">{{$status->status_name}}</option>
            @else
            <option @if($assignment->assignment_status_id == $status->id) selected @endif value="{{ $status->id }}">{{$status->status_name}}</option>
            @endif
            @endforeach
        </select>
    </div>
    @else
    <h5>Поручение: {{ $assignment->assignment_text }}</h5>
    <div class="mb-3 col-4">
        <label for="assignment_status_id" class="form-label">Контроль исполнения</label>
        <select name="assignment_status_id" class="form-select" id="assignment_status_id">
            <option value="">Выберите статус</option>
            @foreach($statuses as $status)
            @if(session('old_assignment_status_id') !== null)
            <option @if(session('old_assignment_status_id') == $status->id) selected @endif value="{{ $status->id }}">{{$status->status_name}}</option>
            @else
            <option @if($assignment->assignment_status_id == $status->id) selected @endif value="{{ $status->id }}">{{$status->status_name}}</option>
            @endif
            @endforeach
        </select>
    </div>
    @endrole
    <div class="mb-3 col-12">
        <label for="comments" class="form-label">Комментарии к поручению</label>
        <textarea name="comments" id="comments" cols="30" rows="8" placeholder="Комментарий" class="form-control">{{ old('comments') }}</textarea>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary btn-lg">Изменить</button>
    </div>
</form>
@endsection
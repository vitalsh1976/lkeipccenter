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
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@hasanyrole('newschecker|superadmin')
<form action="{{route('update-news-status', $itemNews->id)}}" method="POST" id="update-news-status">
    @csrf
    @method('PUT')
    <div class="container border p-3">
        <h6>Дата новости</h6>
        <p>{{$itemNews->created_at}}</p>
    </div>
    <div class="container border p-3">
        <h6>Название новости</h6>
        <p>{{$itemNews->title}}</p>
    </div>
    <div class="container border p-3">
        <h6>Текст новости</h6>
        <p>{{$itemNews->text}}</p>
    </div>
    <div class="container border p-3">
        <h6>Комментарий</h6>
        <p>{{$itemNews->comments}}</p>
    </div>
    <div class="container border p-3">
        <h6>Автор новости</h6>
        <p>{{$itemNews->user->name}}</p>
    </div>
    <div class="container border p-3"><h6>Для размещении на сайтах:</h6> 
    @if($itemNews->cepp)<p>--  ЦЭПП</p>@endif
    @if($itemNews->buro)<p>--  БЮРО НДТ</p>@endif
    </div>
    <div class="container border p-3">
        <h6>Статус</h6>
        <div class="row">
            <select class="form-select col-5" name="status" id="">
                @foreach($statuses as $status)
                <option
                 @if($itemNews->status->id == $status->id) ' selected ' @else '' @endif 
                 @if($itemNews->status->id == '3') @if($status->id != '2' && $status->id != '4') disabled @endif @endif 
                 @if($itemNews->status->id == '2') @if($status->id != '5') disabled @endif @endif
                 @if($itemNews->status->id == '5') @if($status->id != '6') disabled @endif @endif
                 @if($itemNews->status->id == '6') @if($status->id != '5') disabled @endif @endif
                 value="{{$status->id}}">{{$status->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <?php //dd($itemNews->checker_comment);?>
    <div class="container border p-3">
        <h6>Обоснование статуса</h6>
        <textarea name="checker_comment" cols="30" rows="6" placeholder="Обоснование" class="form-control">@if(old('checker_comment')){{old('checker_comment')}}@else{{$itemNews->checker_comment}}@endif</textarea>
    </div>
    <div class="container border mt-4 p-3">
        <h5 class="">Изображения</h5>
        <div class="d-flex flex-row flex-wrap">
            @foreach($itemNews->files as $file)
            @if($file->type == 1)
            <div class="col-3">
                <img src="{{url('storage/'. $file->path)}}" width=300 alt="">
            </div>
            @endif
            @endforeach
        </div>
    </div>
    <div class="container border mt-4 p-3">
        <h5>Файлы</h5>
        <div class="d-flex flex-column">
            @foreach($itemNews->files as $file)
            @if($file->type == 2)
            <div class="col-12">
                <a href="{{url('storage/'. $file->path)}}">{{$file->name}}</a>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg mt-2">Изменить</button>
</form>
@endhasanyrole

@endsection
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

@if((Auth::user()->id === $itemNews->user->id && $itemNews->status->id === 4) || (auth()->user()->hasRole('newsmaker') && $itemNews->status->id === 3))

<script>
    // var itemNews = {{ Js::from($itemNews) }};
    var itemNews = <?php echo json_encode($itemNews) ?>;
</script>

<form action="{{route('news-item-update', $itemNews->id)}}" enctype="multipart/form-data" method="POST" id="edit-news-form">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Название новости</label>
        <input type="text" name="title" id="title" placeholder="Название новости" class="form-control" value="{{ $itemNews->title }}">
    </div>
    <div class="mb-3">
        <label for="author" class="form-label">Автор (ответственное лицо, не для размещения на сайте)</label>
        <input type="text" name="author" id="author" placeholder="Автор новости" value="{{Auth::user()->name}}" class="form-control">
    </div>
    <div class="mb-3">
        <label for="text" class="form-label">Текст новости (максимум 9000 символов)</label>
        <textarea name="text" id="text" cols="30" rows="10" placeholder="Текст новости" class="form-control">{{ $itemNews->text }}</textarea>
    </div>
    <div class="my-4 text-center">
        <h5>Сайты для размещения</h5>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="sites[]" id="cepp" value="cepp" {{$itemNews->cepp ? "checked" : ""}}>
            <label class="form-check-label" for="cepp">ЦЭПП</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="sites[]" id="buro" value="buro" {{$itemNews->buro ? "checked" : ""}}>
            <label class="form-check-label" for="buro">БЮРО НДТ</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="comments" class="form-label">Комментарии (не для размещения на сайте - например: Разместите новость на двух сайтах - ЦЭПП и БЮРО)</label>
        <textarea name="comments" id="comments" cols="30" rows="10" placeholder="Комментарий" class="form-control">{{ $itemNews->comments }}</textarea>
    </div>
    @unlessrole('newsmaker')
    <div class="container border p-3">
        <h6>Статус: {{$itemNews->status->name}}</h6>
    </div>
    @else
    <div class="container border p-3">
        <h6>Статус</h6>
        <div class="row">
            <select class="form-select col-5" name="status" id="">
                @foreach($statuses as $status)
                <option @if($itemNews->status->id == $status->id) ' selected ' @else '' @endif
                    @if($itemNews->status->id == '3') @if($status->id != '2' && $status->id != '4') disabled @endif @endif
                    @if($itemNews->status->id == '2') @if($status->id != '5') disabled @endif @endif
                    @if($itemNews->status->id == '5') @if($status->id != '6') disabled @endif @endif
                    @if($itemNews->status->id == '6') @if($status->id != '5') disabled @endif @endif
                    value="{{$status->id}}">{{$status->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endunlessrole

    <div class="container border p-3">
        <h6>Обоснование статуса:</h6>
        <textarea name="checker_comment" cols="30" rows="6" placeholder="Обоснование" class="form-control">@if(old('checker_comment')){{old('checker_comment')}}@else{{$itemNews->checker_comment}}@endif</textarea>
    </div>
    <div class="container border mt-4 p-3">
        <h5 class="">Изображения</h5>
        <div class="d-flex flex-row flex-wrap">
            @foreach($itemNews->files as $file)
            @if($file->type == 1)
            <div class="col-3 position-relative border">
                <img src="{{url('storage/'. $file->path)}}" width=300 alt="">
                <span class="del_img position-absolute mt-2 translate-middle-x border border-2 border-danger rounded-circle p-2" style="cursor: pointer" data-ident="{{$file->id}}" title="удалить">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="red" class="bi bi-x-lg" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                    </svg>
                </span>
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
            <div class="col-12 position-relative">
                <hr>
                <a class="ms-5" href="{{url('storage/'. $file->path)}}">{{$file->name}}</a>
                <span class="del_img float-end border border-2 border-danger me-5 rounded-circle p-2" style="cursor: pointer" data-ident="{{$file->id}}" title="удалить">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="red" class="bi bi-x-lg" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                    </svg>
                </span>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    <div class="row mb-3 border p-2">
        <div class="col-6">
            <h6>Добавить изображения (формат jpg, jpeg, png)</h6>
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
            <input type="file" name="nr-image[]" size="40" accept=".jpg,.jpeg,.png" class="form-control mb-1">
        </div>
        <div class="col-6">
            <h6>Добавить файлы новости (формат pdf,doc,docx)</h6>
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
            <input type="file" name="nr-file[]" size="40" accept=".pdf,.doc,.docx" class="form-control mb-1">
        </div>
    </div>
    <div class="row row-cols-2 my-5 g-2">
        @if(Auth::user()->id !== $itemNews->user->id)
        <div class="col text-center">
            <div class="border">
                <p>Изменяется только статус новости</p>
                <div class="mb-3">
                    <input type="submit" name="status_change" value="Изменить статус" class="btn btn-primary btn-lg" />
                </div>
            </div>
        </div>
        @endif
        <div class="col text-center">
            <div class="border">
                <p>@hasrole('newsmaker')Новость отправится на размещение@elseНовость отправится на проверку@endhasrole</p>
                <div class="mb-3">
                    <input type="submit" name="text_change" value="Изменить новость" class="btn btn-primary btn-lg" />
                </div>
            </div>
        </div>
    </div>

</form>

@endif

@endsection
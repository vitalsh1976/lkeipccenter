@extends('layouts.main')

@section('content')

<h2>СМК</h2>
<div class="row">
    <div class="m-2 col-4">
        <input class="form-control" type="text" name="pdf_search" id="pdf_search" placeholder="Поиск" value="">
    </div>
</div>
<div class="pdf_files_container" id="pdf_files_list">
    <ul class="list-group">
        @foreach($videos as $video)
        <li class="list-group-item">
            <a target="_blank" class="text-decoration-none" href="{{ asset($video['url']) }}"><img src="{{ asset('storage/icons/file_type_pdf_icon.svg') }}" alt="" height="30" class="me-3"> {{ $video['name'] }}</a>
        </li>
        @endforeach
    </ul>
</div>


@endsection
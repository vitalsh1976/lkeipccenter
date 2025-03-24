@extends('layouts.main')

@section('content')

<div class="users-edit-container">
    <form action="{{ route('users.update', $user->id) }} " method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <label for="name" class="col-md-4 col-form-label text-md-end">ФИО</label>

            <div class="col-md-6">
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $user->name }}" required autocomplete="name" autofocus>

                @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <label for="email" class="col-md-4 col-form-label text-md-end">Электронная почта</label>

            <div class="col-md-6">
                <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email }}" required autocomplete="email" autofocus>

                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        <!-- <div class="row mb-3">
            <label for="inner_number" class="col-md-4 col-form-label text-md-end">Внутренний номер</label>

            <div class="col-md-6">
                <input id="inner_number" type="text" class="form-control @error('inner_number') is-invalid @enderror" name="inner_number" value="{{ $user->inner_number }}" autocomplete="inner_number" autofocus>

                @error('inner_number')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div> -->

        <!-- <div class="row mb-3">
            <label for="corp_mobile_number" class="col-md-4 col-form-label text-md-end">Корпоративный номер</label>

            <div class="col-md-6">
                <input id="corp_mobile_number" type="text" class="form-control @error('corp_mobile_number') is-invalid @enderror" name="corp_mobile_number" value="{{ $user->corp_mobile_number }}" autocomplete="corp_mobile_number" autofocus>

                @error('corp_mobile_number')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div> -->
        <div class="row mb-3">
            <label for="department" class="col-md-4 col-form-label text-md-end">Отдел</label>

            <div class="col-md-6">
                <select name="department" id="department" class="form-control">
                    @foreach($departments as $dep)
                    <option value="{{$dep->id}}" @if($dep->id == $user->department->id) selected @endif>{{$dep->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <h3>Роли</h3>
            @foreach($roles as $role)
            <div class="form-check form-switch col-md-12 m-1">
                <input class="form-check-input" role="switch" type="checkbox" name="roles[]" value="{{ $role->name }}" id="{{$role->id}}" @if($userRoles->contains($userRoles->contains('id', $role->id))) checked @endif>
                <label class="form-check-label" for="{{$role->id}}">{{ $role->name }}
                    <!-- <button type="button" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-html="true" data-bs-placement="right" title="<ul><li>111</li><li>222</li></ul>">
                        Tooltip on right
                    </button> -->
                    <img src="{{ asset('storage/icons/photo_2023-11-14_11-31-16.jpg') }}" alt="" height="15" data-bs-toggle="tooltip" data-bs-html="true" data-bs-placement="right" title="{{$role->description}}">
                </label>
            </div>
            @endforeach

        </div>
        <div class="row mb-0">
            <div class="col-md-6 offset-md-4">
                <button type="submit" class="btn btn-primary">Сохранить</button>
            </div>
        </div>
    </form>
</div>
<script src="https://unpkg.com/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

@endsection
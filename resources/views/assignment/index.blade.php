@extends('layouts.main')

@section('content')


@if($messagePass != "")
<div class="modal fade show" style="display: block !important;" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Смена пароля</h1>
      </div>
      <div class="modal-body">
        <p>Для смены пароль перейдите по ссылке <a href="{{url('/password/reset')}}">Ссылка</a></p>
      </div>
    </div>
  </div>

</div>
<div class="modal-backdrop fade show"></div>
@endif
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <p>{{ $message }}</p>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="users-container">
  <figure class="text-start">
    <blockquote class="blockquote">
      Поручения работают в тестовом режиме.
    </blockquote>
    <figcaption class="blockquote-footer">
      Обо всех ошибках, пожеланиях и прочее сообщайте разработчикам.
    </figcaption>
  </figure>
  @role('secretariat')
  <div class="d-grid gap-2 d-md-flex justify-content-md-end">
    <a href="{{route('assignment-create')}}" class="btn btn-success m-2">Добавить поручение</a>
  </div>
  @endrole
  <table class="table table-bordered caption-top">
    <caption>Список поручений</caption>
    <thead>
      <tr>
        <th scope="col">№</th>
        <th scope="col">Дата</th>
        <th scope="col">Поручение</th>
        <th scope="col">Ответственный</th>
        <th scope="col">Срок</th>
        <th scope="col">Контроль исполнения</th>
        <th scope="col">Комментарии</th>
        <th scope="col">Действие</th>
      </tr>
    </thead>
    <tbody>
      @foreach($assignments as $assign)
      <tr>
        <td scope="row">{{$loop->iteration}}</td>
        <td>{{ date('d.m.Y', strtotime($assign->start_date)) }}</td>
        <td>{{$assign->assignment_text}}</td>
        <td>
          @foreach($assign->user as $user)
          <p>{{ $user->name }}</p>
          @endforeach
        </td>
        <td>{{date('d.m.Y', strtotime($assign->end_date))}}</td>
        <td>@isset($assign->status->status_name){{$assign->status->status_name}}@endisset</td>
        <td>
          @if(count($assign->comments) > 0)
          <div class="dropdown dropstart">
            <a class="dropdown-toggle text-decoration-none" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
              смотреть
            </a>
            <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="dropdownMenuButton1" style="border: none !important">
              @foreach($assign->comments as $comment)
              <li>
                <div class="toast fade show" role="alert" aria-live="assertive" aria-atomic="true">
                  <div class="toast-header">
                    <strong class="me-auto">{{ $comment->user->name }}</strong>
                  </div>
                  <div class="toast-body">
                    {{ $comment->text }}
                  </div>
                </div>
              </li>
              @endforeach
            </ul>
          </div>
          @else
          <p>нет комментариев</p>
          @endif
        </td>
        <td>
          @if(!$assign->complete)
          @role('secretariat')
          <a class="btn btn-primary btn-sm mb-1" href="{{ route('assignment-edit', $assign->id) }}">изменить</a>
          <form class="d-inline" action="{{ route('assignment-complete', $assign->id) }} " method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('Вы уверены, что хотите завершить поручение?');">завершить</button>
          </form>
          @else
          @if($assign->user->contains(Auth::id()))
          <a class="btn btn-primary btn-sm" href="{{ route('assignment-edit', $assign->id) }}">изменить контроль исполнения</a>
          @endif
          @endrole
          @else
          <p>Завершено</p>
          @endif
        </td>
      </tr>

      @endforeach
    </tbody>
  </table>
</div>

@endsection
<p>Пользователь <strong>{{ $publication->user->name }}</strong> создала заявку на публикацию: </p>
<div class="container border p-3">
    <p>Статус: <b>{{$publication->status == 0 ? 'Открытый' : 'Закрытый'}}</b></p>
</div>
<div class="container border p-3">
    <p>Тип: <b>@if($publication->status == 0) 'Статья' @elseif($publication->status == 1) 'Книга' @else 'Международные отчеты' @endif</b></p>
</div>
<div class="container border p-3">
    <p>Название: {{$publication->name}}</p>
</div>
<div class="container border p-3">
    <p>Авторы: {{$publication->authors}}</p>
</div>
<div class="container border p-3">
    <p>Названия разделов: {{$publication->chapter}}</p>
</div>
<div class="container border p-3">
    <p>Название издания: {{$publication->edition_name}}</p>
</div>
<div class="container border p-3">
    <p>Аннотация: {{$publication->annotation}}</p>
</div>
<div class="container border p-3">
    <p>Ключевые слова: {{$publication->keywords}}</p>
</div>
<hr>
<h5>Для просмотра и редактирования публикации перейдите по ссылке</h5>
<a class="text-center" href="https://lk.eipc.center/publications/{{$publication->id}}">ССЫЛКА</a>

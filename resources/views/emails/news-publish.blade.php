<h2>Запрос на размещение новости</h2>
<div class="container border p-3">
    <h3>Дата новости</h3>
    <p>{{$news->created_at}}</p>
</div>
<div class="container border p-3">
    <h3>Название новости</h3>
    <p>{{$news->title}}</p>
</div>
<div class="container border p-3">
    <h3>Текст новости</h3>
    <p><pre>{{$news->text}}</pre></p>
</div>
<div class="container border p-3">
    <h3>Комментарий</h3>
    <p>{{$news->comments}}</p>
</div>
<div class="container border p-3">
    <h3>Автор новости</h3>
    <p>{{$news->user->name}}</p>
</div>
<div class="container border p-3">
    <h3>Для размещения на сайте(ах)</h3>
    @if($news->cepp)<p>ЦЭПП</p>@endif
    @if($news->buro)<p>БЮРО НДТ</p>@endif
</div>
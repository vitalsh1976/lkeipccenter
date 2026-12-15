<p>Пользователь <strong>{{ $assignment->creator->name }}</strong> создала поручение: </p>
<div class="container border p-3">
    <p>{{$assignment->assignment_text}}</p>
</div>
<hr>
<div class="container border p-3">
    <h3>Вы назначены ответственным.</h3>
</div>
<hr>
<div class="container border p-3">
    <h3>Дата начала:</h3>
    <h3>{{$assignment->start_date}}</h3>
</div>
<hr>
<div class="container border p-3">
    <h3>Срок выполнения:</h3>
    <h3>{{$assignment->end_date}}</h3>
</div>
@if(!empty($assignment->comments))
<div class="container border p-3">
    <h4>Комментарий</h4>
    @foreach($assignment->comments as $comment)
    <p>{{ $comment->text }}</p>
    @endforeach
</div>
@endif

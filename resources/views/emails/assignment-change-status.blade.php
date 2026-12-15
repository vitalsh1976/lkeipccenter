<p>Пользователь <strong>{{ $assignment->user->name }}</strong> изменил статус поручения: </p>
<div class="container border p-3">
    <p>{{$assignment->assignment_text}}</p>
</div>
<p>на <strong>{{ $assignment->status->status_name }}</strong></p>
<hr>

@if(!empty($assignment->comments))
<div class="container border p-3">
    <h4>Комментарии</h4>
    @foreach($assignment->comments as $comment)
    <p>{{ $comment->text }}</p>
    @endforeach
</div>
@endif

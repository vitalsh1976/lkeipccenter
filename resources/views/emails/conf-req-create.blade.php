<h2>Запрос на создание видео конференции</h2>
<div class="container border p-3">
    <h3>Название конференции:</h3>
    <p>{{$conf_req->conf_name}}</p>
</div>
<div class="container border p-3">
    <h3>Формат конференции</h3>
    <p>{{$conf_req->conf_type}}</p>
</div>
<div class="container border p-3">
    <h3>Режим конференции</h3>
    <p>{{$conf_req->conf_mode}}</p>
</div>
<div class="container border p-3">
    <h3>Дата</h3>
    <p>{{$conf_req->conf_date}}</p>
</div>
<div class="container border p-3">
    <h3>Время</h3>
    <p>{{$conf_req->conf_time}}</p>
</div>
<div class="container border p-3">
    <h3>Продолжительность</h3>
    <p>{{$conf_req->conf_duration}}</p>
</div>
<div class="container border p-3">
    <h3>Запись</h3>
    <p>{{$conf_req->record ? 'Да' : 'Нет'}}</p>
</div>
<div class="container border p-3">
    <h3>Конференц-залы:</h3>
    <p>{!! $conf_req->halls !!}</p>
</div>
<div class="container border p-3">
    <h3>ФИО ответственного</h3>
    <p>{{$conf_req->user->name}}</p>
</div>
<div class="container border p-3">
    <h3>Email ответственного</h3>
    <p>{{$conf_req->user->email}}</p>
</div>
<div class="container border p-3">
    <h3>Необходимо ли присутствие сотрудника it отдела</h3>
    <p>{{$conf_req->it_presence ? 'Да' : 'Нет'}}</p>
</div>
<div class="container border p-3">
    <h3>Необходима ли трансляция на youtube</h3>
    <p>{{$conf_req->youtube_transl ? 'Да' : 'Нет'}}</p>
</div>
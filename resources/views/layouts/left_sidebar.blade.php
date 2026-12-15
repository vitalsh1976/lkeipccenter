@auth
<style>
  .with-icon {
    padding-left: 5px;
    padding-right: 5px;
  }
</style>
<div class="left-sidebar col-md-3 col-lg-2 col-xl-2">
  <div class="d-flex flex-column flex-shrink-0 text-white bg-light">
    <h3 class="title">Блоки для работы</h3>
    <ul class="nav nav-pills flex-column mb-auto block_work">
      @role('superadmin')
      <li class="{{ Request::routeIs('users.index') ? 'actives' : '' }}">
        <a href="{{ route('users.index') }}" class="nav-link nav-link-left text-black with-icon mx-0">
          Управление пользователями
        </a>
      </li>
      @endrole
      <!-- тут начинаем делить по ролям -->
      @hasanyrole('test-user|user|superadmin|secretariat|newschecker|buh|hr')
      <li class="{{ Request::routeIs('useful-materials') ? 'actives' : '' }}">
        <a href="{{ route('useful-materials') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          Полезные материалы
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('visits.create') ? 'actives' : '' }}">
        <a href="{{ route('visits.create') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          Заявка на проход
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('transports.create') ? 'actives' : '' }}">
        <a href="{{ route('transports.create') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          Заявка на транспорт
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('cmk') ? 'actives' : '' }}">
        <a href="{{ route('cmk') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          СМК
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('phone-book') ? 'actives' : '' }}">
        <a href="{{ route('phone-book', 'msk') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          Телефонный справочник
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('cloud') ? 'actives' : '' }}">
        <a href="{{ route('cloud') }}" class="nav-link nav-link-left text-black with-icon mx-0" aria-current="page">
		  <div class="circle"></div>
          Облако
		  <div class="circle_active"></div>
        </a>
      </li>
      @endhasanyrole
      @hasanyrole('user|superadmin|secretariat|newschecker|buh|hr')
      <li class="{{ Request::routeIs('home') ? 'actives' : '' }}">
        <a href="{{ route('home') }}" class="nav-link nav-link-left text-black with-icon mx-0">
		  <div class="circle"></div>
          Исполнение поручений
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('cepp-dgu') ? 'actives' : '' }}">
        <a href="https://1c.eipc.center/cepp_dgu/ru_RU/" class="nav-link nav-link-left text-black with-icon mx-0" target="blank">
		  <div class="circle"></div>
          Документооборот
		  <div class="circle_active"></div>
        </a>
      </li>
      <li class="{{ Request::routeIs('eir-bp') ? 'actives' : '' }}">
        <a href="https://1c.eipc.center/eir_bp/ru_RU/" class="nav-link nav-link-left text-black with-icon mx-0" target="blank">
		  <div class="circle"></div>
          ЕИР
		  <div class="circle_active"></div>
        </a>
      </li>
      @endhasanyrole
      @hasanyrole('superadmin|buh|hr')
      <li class="{{ Request::routeIs('cepp-zup') ? 'actives' : '' }}">
        <a href="https://1c.eipc.center/cepp_zup/" class="nav-link nav-link-left text-black with-icon mx-0" target="blank">
		  <div class="circle"></div>
          Зарплата и Кадры
		  <div class="circle_active"></div>
        </a>
      </li>
      @endhasanyrole
      @hasanyrole('superadmin|buh')
      <li class="{{ Request::routeIs('cepp-bp30') ? 'actives' : '' }}">
        <a href="https://1c.eipc.center/cepp_bp30/" class="nav-link nav-link-left text-black with-icon mx-0" target="blank">
		  <div class="circle"></div>
          Бухгалтерия
		  <div class="circle_active"></div>
        </a>
      </li>
      @endhasanyrole
    </ul>
    <hr>

    <h3 class="title">Полезные ссылки</h3>
    <ul class="nav nav-pills flex-column mb-auto block_work ">
      <li class="">
        <a href="https://webmail.eipc.center/owa/auth/logon.aspx" class="nav-link nav-link-left text-black with-icon mx-0" target="blank">
          <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Почта
        </a>
      </li>
      @role('newschecker')
      <li class="">
        <a href="{{ route('news-list') }}" class="nav-link nav-link-left text-black with-icon mx-0">
          <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Список новостей
        </a>
      </li>
      @endrole
      <li class="">
        <a href="{{ route('photos') }}" class="nav-link nav-link-left text-black with-icon mx-0">
          <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Фотографии
        </a>
      </li>
      @foreach($usefulLinks as $uLink)
      <li class="">
        <a href="{{ $uLink->url }}" class="nav-link nav-link-left text-black with-icon mx-0">
          <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          {{ $uLink->name }}
        </a>
      </li>
      @endforeach
    </ul>
    <div class="row mt-5">
      <a class="btn btn-secondary btn-sm col-6 offset-2" href="{{ route('useful-links.index') }}">Управление ссылками</a>
    </div>
    </ul>

  </div>
</div>
@endauth

<style>
  .title {
    color: #37ad98;
    font-weight: bold;
    font-size: 18px;
    margin-left: 11px;
  }
</style>

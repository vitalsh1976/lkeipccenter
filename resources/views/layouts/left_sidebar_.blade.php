@auth
<div class="left-sidebar col-md-3 col-lg-2">
  <div class="d-flex flex-column flex-shrink-0 text-white bg-light" style="width: 280px;">
    <!-- <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-black text-decoration-none">
    <svg class="bi me-2" width="40" height="32">
      <use xlink:href="#bootstrap"></use>
    </svg>
    <span class="fs-4">Sidebar</span>
  </a>
  <hr> -->
    <ul class="nav nav-pills flex-column mb-auto">
      @role('superadmin')
      <li class="{{ Request::routeIs('users.index') ? 'actives' : '' }}">
        <a href="{{ route('users.index') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Управление пользователями
        </a>
      </li>
      @endrole
      <li class="{{ Request::routeIs('home') ? 'actives' : '' }}">
        <a href="{{ route('home') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Исполнение поручений
        </a>
      </li>
      <li class="{{ Request::routeIs('useful-materials') ? 'actives' : '' }}">
        <a href="{{ route('useful-materials') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Полезные материалы
        </a>
      </li>
      <li class="{{ Request::routeIs('cmk') ? 'actives' : '' }}">
        <a href="{{ route('cmk') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          СМК
        </a>
      </li>
      <li>
        <a href="{{ route('ker') }}" class="nav-link text-black mx-4">
          
          КЭР
          <img src="{{asset ('storage/icons/img-cloud-1c.png')}}" class="float-end" height="25" alt="">
        </a>
      </li>
      <li>
        <a href="{{ route('ppee') }}" class="nav-link text-black mx-4">
          <!-- <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg> -->
          ППЭЭ
          <img src="{{asset ('storage/icons/1с-1.png')}}" class="float-end" height="15" alt="">
        </a>
      </li>
      <li>
        <a href="{{ route('expert-community') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Экспертное сообщество
        </a>
      </li>
      <li class="{{ Request::routeIs('phone-book') ? 'actives' : '' }}">
        <a href="{{ route('phone-book', 'msk') }}" class="nav-link text-black">
          <svg class="bi me-2" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg>
          Телефонный справочник
        </a>
      </li>
    </ul>
    <hr>
    <h3 class="title text-dark">Полезные ссылки</h3>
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
          <!-- <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg> -->
          Список новостей
        </a>
      </li>
      @endrole
      @foreach($usefulLinks as $uLink)
      <li class="">
        <a href="{{ $uLink->url }}" class="nav-link nav-link-left text-black with-icon mx-0">
          <!-- <svg class="bi me-222" width="16" height="16">
            <use xlink:href="#people-circle"></use>
          </svg> -->
          {{ $uLink->name }}
        </a>
      </li>
      @endforeach
    </ul>
    <div class="row mt-5">
      <a class="btn btn-secondary btn-sm col-6 offset-2" href="{{ route('useful-links.index') }}">Управление ссылками</a>
    </div>
    
  </div>
</div>
@endauth
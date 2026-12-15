<header class="header header-sticky mb-4">
	<nav class="navbar navbar-expand-lg">
		<div class="container-fluid">
			<div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
				<div class="header_container">
					<div class="header__buttons">
						<a class="top-button" href="{{route('events.create')}}">Создать мероприятие</a>
						<button onclick="window.open('https://eipc.center/pages/info-request.php', '_blank')" class="header__button">Добавить Инфоповод</button>
						<button onclick="window.open('https://eipc.center/pages/publication-request.php', '_blank')" class="header__button">Добавить Публикацию</button>
						@unlessrole('test-user')
						<a class="top-button" href="{{route('create-news')}}">Добавить Новость</a>
						@endunlessrole
						<a class="top-button" href="{{route('create-conf-req-form')}}">Создать запрос на проведение конференции</a>
						
					</div>
				</div>
				<div class="dropdown me-5">
					@auth
					<a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
						<img src="/img/i.webp" alt="" width="32" height="32" class="rounded-circle me-2">
						<strong>{{Auth::user()->name}}</strong>
					</a>
					@endauth
					<ul class="dropdown-menu dropdown-menu-dark text-small shadow me-5" aria-labelledby="dropdownUser1">
						<li class="text-center">
							<!-- <a class="dropdown-item" href="{{ route('newlogout') }}">Выход</a> -->
							<form action="{{route('newlogout')}}" method="POST">
								@csrf
								@method('POST')
								<input type="submit" value="Выход" class="btn btn-dark">
							</form>
						</li>
						<!-- <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li><a class="dropdown-item" href="#">Profile</a></li> -->
						<li>
							<hr class="dropdown-divider">
						</li>

					</ul>
				</div>
			</div>
		</div>
	</nav>
</header>

<style>
	.navbar {
		padding: 10px 0;
	}

	.header {
		border-bottom: 3px solid #329e89;
	}

	.header_container {
		width: 50%;
		display: flex;
		justify-content: end;
	}

	.header__buttons {
		width: 70%;
		display: flex;
		justify-content: space-between;
	}

	.header__buttons button {
		padding: 8px 15px;
		border-radius: 30px;
		background: #e7e7e7;
		border: 0;
		font-size: 14px;
		font-weight: bold;
		margin-right: .5rem;
	}

	.dropdown a strong {
		color: #000;
	}
</style>
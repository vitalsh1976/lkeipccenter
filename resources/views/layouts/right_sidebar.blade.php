<div class="left-sidebar col-md-3 col-lg-2">
    @foreach($announcementsThree as $ann)
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">{{ $ann->title }}</h5>
            <p class="card-text">{!! $ann->description !!}</p>
            <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
            @isset($ann->file_path)
            <a href="{{asset($ann->file_path)}}" target="_blank" class="link-primary float-end">здесь</a><br>
            @endisset
            <!-- <span class="mt-2">{{ $ann->date }}</span> -->
            <span class="mt-2">{{ Date::parse($ann->date)->format('d.m.Y') }}</span>
        </div>
    </div>
    @endforeach

    <!-- <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">Дайджест МК</h5>
            <p class="card-text mb-1">Ознакомьтесь с дайджестом МК</p>
            <a href="{{asset('storage/pdf/Дайджест МК декабрь.pdf')}}" target="_blank" class="link-primary float-end">здесь</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">Цифровые продукты</h5>
            <p class="card-text mb-1">Ознакомьтесь с нашими цифровыми продуктами</p>
            <a href="{{asset('storage/pdf/Дайджест_новостей_цифровизации_1_1.pdf')}}" target="_blank" class="link-primary float-end">здесь</a>
        </div>
    </div> -->
</div>
<style>
	.card {
		margin-bottom: 20px;
	}
	
	.card-title {
		font-size: 18px;
		font-weight: bold;
		margin-bottom: 20px;
	}
	
	.card-body span {
		color: #e2e2e2;
		font-weight: bold;
	}
	
	.title_news {
		color: #37ad98;
		font-weight: bold;
		font-size: 18px;
		margin-left: 10px;
		margin-bottom: 20px;
	}
</style>
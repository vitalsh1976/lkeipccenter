@extends('layouts.main')

@section('content')
<h1>Полезные материалы</h1>
<br>
<h2>
    <center>1C</center>
</h2>
<div class="container video-container">
    <div class="d-flex flex-wrap flex-row justify-content-start">
        @foreach($oneSVideos as $oneSVideo)
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" data-bs-toggle="modal" data-bs-target="#video" data-bs-sourse="{{asset ($oneSVideo['url'])}}" style="cursor: pointer;">
            <img src="{{asset ('storage/icons/video_icon.png')}}" width="32" alt="">
            <p>{{ $oneSVideo['name'] }}</p>
        </div>
        @endforeach
        <div class="modal fade" id="video" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <video id="nodeVideo" controls autoplay class="videomode">
                        <source src="" type="video/mp4">
                    </video>
                </div>
            </div>
        </div>
    </div>
</div>
<h2>
    <center>Охрана труда</center>
</h2>
<div class="container video-container">
    <div class="d-flex flex-wrap flex-row justify-content-start">
        @foreach($occuSafetyVideos as $occuSafetyVideo)
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" data-bs-toggle="modal" data-bs-target="#video" data-bs-sourse="{{asset ($occuSafetyVideo['url'])}}" style="cursor: pointer;">
            <img src="{{asset ('storage/icons/video_icon.png')}}" width="32" alt="">
            <p>{{ $occuSafetyVideo['name'] }}</p>
        </div>
        @endforeach
        <div class="modal fade" id="video" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <video id="nodeVideo" controls autoplay class="videomode">
                        <source src="" type="video/mp4">
                    </video>
                </div>
            </div>
        </div>
    </div>
</div>
<h2>
    <center>Маркетинговые коммуникации</center>
</h2>
<div class="container video-container">
    <div class="d-flex flex-wrap flex-row justify-content-start">
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="http://office.eipc.center/products/files/#3202" target="_blank"><img alt="" src="{{asset ('storage/icons/folder.png')}}" style="width:32px" /></a><br></p>
            <p>31 отдел</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="http://office.eipc.center/products/files/#4056" target="_blank"><img alt="" src="{{asset ('storage/icons/folder.png')}}" style="width:32px" /></a><br></p>
            <p>Брендбук</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="http://office.eipc.center/products/files/doceditor.aspx?fileid=33502" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Шаблон Бюро</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/shablon-1-cepp.pptx')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Шаблон 1 ЦЭПП</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/shablon-2-cepp.pptx')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Шаблон 2 ЦЭПП</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/shablon-komandirovka.pptx')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Шаблон командировка</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/shablon-diagrammy.xlsx')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_xlsx.png')}}" style="width:32px" /></a><br></p>
            <p>Шаблон диаграммы</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/logo-eipc.zip')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_image.png')}}" style="width:32px" /></a><br></p>
            <p>Лого ЦЭПП</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/logo-buro.png')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_image.png')}}" style="width:32px" /></a><br></p>
            <p>Лого Бюро</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/rekomendacii-po-sozdaniyu-prezentacij-cepp.pdf')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Рекомендации по презентациям</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="{{asset ('storage/useful-materials/rekomendacii-avtopodpis.pptx')}}" target="_blank"><img alt="" src="{{asset ('storage/icons/file_pptx.png')}}" style="width:32px" /></a><br></p>
            <p>Рекомендации автоподпись</p>
        </div>
        <div class="video_name p-2 text-center col-xxl-3 col-xl-4" style="cursor: pointer;">
            <p><a href="http://office.eipc.center/products/files/#4184" target="_blank"><img alt="" src="{{asset ('storage/icons/folder.png')}}" style="width:32px" /></a><br></p>
            <p>Фото сотрудников</p>
        </div>
    </div>
</div>

@endsection
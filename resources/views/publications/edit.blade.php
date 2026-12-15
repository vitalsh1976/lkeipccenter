@extends('layouts.main')

@section('content')

@if ($errors->any())
<div class="alert alert-danger js-errors">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <p>{{ $message }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<h4 class="text-center">Редактирование публикации</h4>
<form action="{{ route('publications.update', $publication->id) }}" method="POST" enctype="multipart/form-data" class="mb-5" id="create-publication">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-6 p-2 my-1 border rounded">
            <label for="shortName" class="form-label">Краткое наименование</label>
            <textarea name="shortName" id="shortName" class="form-control" cols="20" rows="2">{{ $publication->shortName }}</textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="articleTitle" class="form-label">Полное наименование</label>
            <textarea name="articleTitle" id="articleTitle" class="form-control" cols="20" rows="2">{{ $publication->articleTitle }}</textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationTitle" class="form-label">Название издания</label>
            <textarea name="publicationTitle" id="publicationTitle" class="form-control" cols="20" rows="2">{{ $publication->publicationTitle }}</textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="annotation" class="form-label">Аннотация</label>
            <textarea name="annotation" id="annotation" class="form-control" cols="20" rows="2">{{ $publication->annotation }}</textarea>
        </div>
        <!-- <div class="col-12 p-2 my-1 border rounded">
            <label for="biblRecord" class="form-label">Библиографическая запись</label>
            <textarea name="biblRecord" id="biblRecord" class="form-control" cols="20" rows="2"></textarea>
        </div> -->
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationType" class="form-label">Вид публикации</label>
            <select name="publicationType" id="publicationType" class="form-select">
                <!-- <option @if($publication->publicationType == 'Статья') selected @else '' @endif value="Статья">Статья</option>
                <option @if($publication->publicationType == 'Книга') selected @else '' @endif value="Книга">Книга</option> -->
                <option selected value="{{ $publication->publicationType }}">{{ $publication->publicationType }}</option>
            </select>
        </div>
        <div class="col-12 p-2 my-1 border rounded">
            <h5 class="text-center">Фильтры (для сайта eipc.center)</h5>
            <div class="row">
                @foreach($filters as $filter)
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="anCenter" class="form-check-label">{{$filter->name}}</label>
                        <input type="checkbox" @if($publication->filters->contains($filter->id)) checked @endif class="form-check-input" value="{{$filter->id}}" id="anCenter" name="filters[]" role="switch">
                    </div>
                </div>
                @endforeach
                <!-- <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="anCenter" class="form-check-label">Аналитический центр устойчивого развития</label>
                        <input type="checkbox" class="form-check-input" value="7" id="anCenter" name="filters[]" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="green" class="form-check-label">Зелёные проекты</label>
                        <input type="checkbox" class="form-check-input" value="6" name="filters[]" id="green" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="mSotr" class="form-check-label">Международное сотрудничество</label>
                        <input type="checkbox" class="form-check-input" value="5" name="filters[]" id="mSotr" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="chemReg" class="form-check-label">Химическое регулирование</label>
                        <input type="checkbox" class="form-check-input" value="4" name="filters[]" id="chemReg" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="expPod" class="form-check-label">Экспертная поддержка</label>
                        <input type="checkbox" class="form-check-input" value="3" name="filters[]" id="expPod" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="resEff" class="form-check-label">Ресурсная и энергетическая эффективность</label>
                        <input type="checkbox" class="form-check-input" value="2" name="filters[]" id="resEff" role="switch">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="ndt" class="form-check-label">Наилучшие доступные технологии</label>
                        <input type="checkbox" class="form-check-input" value="1" name="filters[]" id="ndt" role="switch">
                    </div>
                </div> -->
            </div>

        </div>

        <div class="col-12 p-2 my-1 border rounded">
            <h5 class="text-center">Относится ли к серии статей (книг).</h5>
            <div class="row">
                @foreach($series as $serie)
                <div class="col-6">
                    <div class="form-check form-switch">
                        <label for="serie_{{$serie->id}}" class="form-check-label">{{$serie->name}}</label>
                        <input type="checkbox" @if($publication->series->contains($serie->id)) checked @endif class="form-check-input" value="{{$serie->id}}" id="serie_{{$serie->id}}" name="series[]" role="switch">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-6 p-2 my-1 border rounded">
            <label for="industry" class="form-label">Отрасль промышленности</label>
            <!-- <input name="industry" id="industry" class="form-control" /> -->
            <select class="form-select" name="industry" id="industry">
                <!-- <option selected disabled value="">Выбор отрасли</option> -->
                <option value="Черная металлургия" @if($publication->industry == 'Черная металлургия') selected @endif>Черная металлургия</option>
                <option value="Цветная металлургия" @if($publication->industry == 'Цветная металлургия') selected @endif>Цветная металлургия</option>
                <option value="Добыча нефти и газа" @if($publication->industry == 'Добыча нефти и газа') selected @endif>Добыча нефти и газа</option>
                <option value="Химическая и нефтехимическая промышленность" @if($publication->industry == 'Химическая и нефтехимическая промышленность') selected @endif>Химическая и нефтехимическая промышленность</option>
                <option value="Судостроение" @if($publication->industry == 'Судостроение') selected @endif>Судостроение</option>
                <option value="Арматуростроение" @if($publication->industry == 'Арматуростроение') selected @endif>Арматуростроение</option>
                <option value="Гражданское авиастроение" @if($publication->industry == 'Гражданское авиастроение') selected @endif>Гражданское авиастроение</option>
                <option value="Металлургия и материалы" @if($publication->industry == 'Металлургия и материалы') selected @endif>Металлургия и материалы</option>
                <option value="Компрессорное и холодильное оборудование" @if($publication->industry == 'Компрессорное и холодильное оборудование') selected @endif>Компрессорное и холодильное оборудование</option>
                <option value="Энергетическое машиностроение, электротехническая и кабельная промышленность" @if($publication->industry == 'Энергетическое машиностроение, электротехническая и кабельная промышленность') selected @endif>Энергетическое машиностроение, электротехническая и кабельная промышленность</option>
                <option value="Насосное оборудование" @if($publication->industry == 'Насосное оборудование') selected @endif>Насосное оборудование</option>
                <option value="Вещества химические, используемые при добыче и переработке полезных ископаемых" @if($publication->industry == 'Вещества химические, используемые при добыче и переработке полезных ископаемых') selected @endif>Вещества химические, используемые при добыче и переработке полезных ископаемых</option>
                <option value="Отдельные виды технологического оборудования для подготовки, хранения и переработки углеводородов" @if($publication->industry == 'Отдельные виды технологического оборудования для подготовки, хранения и переработки углеводородов') selected @endif>Отдельные виды технологического оборудования для подготовки, хранения и переработки углеводородов</option>
                <option value="Радиоэлектронная продукция" @if($publication->industry == 'Радиоэлектронная продукция') selected @endif>Радиоэлектронная продукция</option>
                <option value="Машиностроительная отрасль, оборудование по очистке выбросов в атмосферу от твердых частиц" @if($publication->industry == 'Машиностроительная отрасль, оборудование по очистке выбросов в атмосферу от твердых частиц') selected @endif>Машиностроительная отрасль, оборудование по очистке выбросов в атмосферу от твердых частиц</option>
                <option value="Продукция энергетического машиностроения, электротехнической и кабельной промышленности" @if($publication->industry == 'Продукция энергетического машиностроения, электротехнической и кабельной промышленности') selected @endif>Продукция энергетического машиностроения, электротехнической и кабельной промышленности</option>
                <option value="Машиностроительная отрасль" @if($publication->industry == 'Машиностроительная отрасль') selected @endif>Машиностроительная отрасль</option>
                <option value="Продукция отрасли легкой промышленности" @if($publication->industry == 'Продукция отрасли легкой промышленности') selected @endif>Продукция отрасли легкой промышленности</option>
                <option value="Текстильная промышленность" @if($publication->industry == 'Текстильная промышленность') selected @endif>Текстильная промышленность</option>
                <option value="Станко-инструментальная промышленность" @if($publication->industry == 'Станко-инструментальная промышленность') selected @endif>Станко-инструментальная промышленность</option>
                <option value="Фармацевтическая" @if($publication->industry == 'Фармацевтическая') selected @endif>Фармацевтическая</option>
                <option value="Производство прочей неметаллической минеральной продукции" @if($publication->industry == 'Производство прочей неметаллической минеральной продукции') selected @endif>Производство прочей неметаллической минеральной продукции</option>
                <option value="Целлюлозно-бумажная промышленность" @if($publication->industry == 'Целлюлозно-бумажная промышленность') selected @endif>Целлюлозно-бумажная промышленность</option>
                <option value="Стекольная отрасль" @if($publication->industry == 'Стекольная отрасль') selected @endif>Стекольная отрасль</option>
            </select>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationYear" class="form-label">Год в формате “гггг”</label>
            <input name="publicationYear" id="publicationYear" class="form-control" value="{{$publication->publicationYear}}" />
        </div>
        <div class="col-4 p-2 my-1 border rounded">
            <label for="accessType" class="form-label">Вид доступа</label>
            <select name="accessType" id="accessType" class="form-select">
                <!-- <option value="Общий" @if($publication->accessType == 'Общий') selected @endif>Общий</option>
                <option value="Внутренний" @if($publication->accessType == 'Внутренний') selected @endif>Внутренний</option> -->
                <option value="{{$publication->accessType}}" selected>{{$publication->accessType}}</option>
            </select>
        </div>
        <div class="col-8 p-2 my-1 border rounded">
            <label for="userName" class="form-label">ФИО пользователя ЛК портала</label>
            <input name="userName" id="userName" class="form-control" value="{{ auth()->user()->name }}" disabled />
        </div>
        <div class="col-8 p-2 my-1 border rounded author_parent">
            <label for="authorList" class="form-label">Авторы</label>
            @foreach($publication->authors as $author)
            <input name="authorList[{{$loop->iteration}}][name]" id="authorList-{{$loop->iteration}}" class="form-control mt-2 oneAuthors authors_array" value="{{$author->name}}" />
            @endforeach
        </div>
        <button type="button" class="btn btn-info addAuthor col-2 m-4">Добавить автора</button>
        <br>
        <!-- <div class="col-8 p-2 my-1 border rounded">
            <label for="photo" class="form-label">Обложка</label>
            <input name="photo" accept=".jpg,.jpeg,.png" type="file" id="photo" class="form-control" />
        </div>
        <div class="col-8 p-2 my-1 border rounded">
            <label for="pdf_file" class="form-label">PDF файл</label>
            <input name="pdf_file" accept=".pdf" type="file" id="pdf_file" class="form-control" />
        </div>
        <div class="col-8 p-2 my-1 border rounded pdf_file_site_wrapper" style="display: none;">
            <label for="pdf_file_site" class="form-label">PDF для сайта eipc.center</label>
            <input name="pdf_file_site" accept=".pdf" type="file" id="pdf_file_site" class="form-control" />
        </div> -->
        <!-- <div class="col-5">
        <img src="{{ $publication->image_path }}" class="w-100" alt="">
        </div> -->
        <input class="btn btn-success" type="submit" value="Обновить">
    </div>
</form>

<script>
    let add = document.querySelector(".addAuthor")
    let index = document.querySelectorAll('.oneAuthors').length
    add.addEventListener("click", function() {
        index++
        this.insertAdjacentHTML('beforebegin', makeHTML(index));
    })

    function makeHTML(index) {
        let html = `<div class="col-8 p-2 my-1 border rounded author_parent">
            <input name="authorList[${index}][name]" id="authorList-${index}" class="form-control authors_array" />
        </div>`
        return html
    }
</script>

@endsection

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
<h4 class="text-center">Создание публикации</h4>
<form action="{{ route('publications.store') }}" method="POST" enctype="multipart/form-data" class="mb-5" id="create-publication">
    @csrf
    @method('POST')
    <div class="row">
        <div class="col-6 p-2 my-1 border rounded">
            <label for="shortName" class="form-label">Краткое наименование</label>
            <textarea name="shortName" id="shortName" class="form-control" cols="20" rows="2"></textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="articleTitle" class="form-label">Полное наименование</label>
            <textarea name="articleTitle" id="articleTitle" class="form-control" cols="20" rows="2"></textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationTitle" class="form-label">Название издания</label>
            <textarea name="publicationTitle" id="publicationTitle" class="form-control" cols="20" rows="2"></textarea>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="annotation" class="form-label">Аннотация</label>
            <textarea name="annotation" id="annotation" class="form-control" cols="20" rows="2"></textarea>
        </div>
        <!-- <div class="col-12 p-2 my-1 border rounded">
            <label for="biblRecord" class="form-label">Библиографическая запись</label>
            <textarea name="biblRecord" id="biblRecord" class="form-control" cols="20" rows="2"></textarea>
        </div> -->
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationType" class="form-label">Вид публикации</label>
            <select name="publicationType" id="publicationType" class="form-select">
                <option value="Статья">Статья</option>
                <option value="Книга">Книга</option>
            </select>
        </div>
        <div class="col-12 p-2 my-1 border rounded">
            <h5 class="text-center">Фильтры (для сайта eipc.center)</h5>
            <div class="row">
                <div class="col-6">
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
                </div>
            </div>

        </div>

        <div class="col-12 p-2 my-1 border rounded">
            <h5 class="text-center">Относится ли к серии статей (книг). Отмечать только если относится</h5>
            <div class="row">
                @foreach($series as $serie)
                <div class="col-4">
                    <div class="form-check form-switch">
                        <label for="serie_{{ $serie->id }}" class="form-check-label">{{ $serie->name }}</label>
                        <input type="checkbox" class="form-check-input" value="{{ $serie->id }}" id="serie_{{ $serie->id }}" name="series[]" role="switch">
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        <div class="col-6 p-2 my-1 border rounded">
            <label for="industry" class="form-label">Отрасль промышленности</label>
            <!-- <input name="industry" id="industry" class="form-control" /> -->
            <select class="form-select" name="industry" id="industry">
                <option selected disabled value="">Выбор отрасли</option>
                <option value="Черная металлургия">Черная металлургия</option>
                <option value="Цветная металлургия">Цветная металлургия</option>
                <option value="Добыча нефти и газа">Добыча нефти и газа</option>
                <option value="Химическая и нефтехимическая промышленность">Химическая и нефтехимическая промышленность</option>
                <option value="Судостроение">Судостроение</option>
                <option value="Арматуростроение">Арматуростроение</option>
                <option value="Гражданское авиастроение">Гражданское авиастроение</option>
                <option value="Металлургия и материалы">Металлургия и материалы</option>
                <option value="Компрессорное и холодильное оборудование">Компрессорное и холодильное оборудование</option>
                <option value="Энергетическое машиностроение, электротехническая и кабельная промышленность">Энергетическое машиностроение, электротехническая и кабельная промышленность</option>
                <option value="Насосное оборудование">Насосное оборудование</option>
                <option value="Вещества химические, используемые при добыче и переработке полезных ископаемых">Вещества химические, используемые при добыче и переработке полезных ископаемых</option>
                <option value="Отдельные виды технологического оборудования для подготовки, хранения и переработки углеводородов">Отдельные виды технологического оборудования для подготовки, хранения и переработки углеводородов</option>
                <option value="Радиоэлектронная продукция">Радиоэлектронная продукция</option>
                <option value="Машиностроительная отрасль, оборудование по очистке выбросов в атмосферу от твердых частиц">Машиностроительная отрасль, оборудование по очистке выбросов в атмосферу от твердых частиц</option>
                <option value="Продукция энергетического машиностроения, электротехнической и кабельной промышленности">Продукция энергетического машиностроения, электротехнической и кабельной промышленности</option>
                <option value="Машиностроительная отрасль">Машиностроительная отрасль</option>
                <option value="Продукция отрасли легкой промышленности">Продукция отрасли легкой промышленности</option>
                <option value="Текстильная промышленность">Текстильная промышленность</option>
                <option value="Станко-инструментальная промышленность">Станко-инструментальная промышленность</option>
                <option value="Фармацевтическая">Фармацевтическая</option>
                <option value="Производство прочей неметаллической минеральной продукции">Производство прочей неметаллической минеральной продукции</option>
                <option value="Целлюлозно-бумажная промышленность">Целлюлозно-бумажная промышленность</option>
                <option value="Стекольная отрасль">Стекольная отрасль</option>
            </select>
        </div>
        <div class="col-6 p-2 my-1 border rounded">
            <label for="publicationYear" class="form-label">Год в формате “гггг”</label>
            <input name="publicationYear" id="publicationYear" class="form-control" />
        </div>
        <div class="col-4 p-2 my-1 border rounded">
            <label for="accessType" class="form-label">Вид доступа</label>
            <select name="accessType" id="accessType" class="form-select">
                <option value="Общий">Общий</option>
                <option value="Внутренний">Внутренний</option>
            </select>
        </div>
        <div class="col-8 p-2 my-1 border rounded">
            <label for="userName" class="form-label">ФИО пользователя ЛК портала</label>
            <input name="userName" id="userName" class="form-control" value="{{ auth()->user()->name }}" disabled />
        </div>
        <div class="col-8 p-2 my-1 border rounded author_parent">
            <label for="authorList-1" class="form-label">Авторы</label>
            <input name="authorList[1][name]" id="authorList-1" class="form-control oneAuthors authors_array" />
        </div>

        <button type="button" class="btn btn-info addAuthor col-2 m-4">Добавить автора</button>
        <br>
        <div class="col-8 p-2 my-1 border rounded">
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
        </div>

        <input class="btn btn-success" type="submit" value="Создать">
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

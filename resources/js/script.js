document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("create-visit-form")) {
        const is_car = document.getElementById("is_transport");
        const car_data = document.querySelector(".car_data");
        is_car.addEventListener("change", function () {
            if (is_car.checked) {
                car_data.classList.remove("d-none");
            } else {
                car_data.classList.add("d-none");
            }
        });
        var select_box_element = document.querySelector("#target_user");

        dselect(select_box_element, {
            search: true,
        });
        const container = document.getElementById("visitors-container");
        if (!container) return;

        // Получаем число из data-next-index (если атрибута нет — ставим 1)
        let visitorIndex = Number(container.dataset.nextIndex || 1);
        console.log(visitorIndex);
        let visitorslistList = [];
        let visitors_array = document.querySelectorAll(".visitors_array");
        for (let i = 0; i < visitors_array.length; i++) {
            // if (visitors_array[i].value == "" && visitors_array.length > 1) {
            //     visitors_array[i].closest(".visitor_parent").remove();
            // } else if (visitors_array[i].value != "") {
            //     visitorslistList.push(visitors_array[i].value);
            // }
            visitorslistList.push(visitors_array[i].value);
        }
        let add = document.querySelector(".addVisitor");
        let index = document.querySelectorAll(".authors_array").length;
        add.addEventListener("click", function () {
            this.insertAdjacentHTML("beforebegin", makeHTML(visitorIndex));
            visitorIndex++;
        });

        function makeHTML(index) {
            let html = `<div class="col-8 mt-3 visitor_parent">
            <label class="form-label" for="visitor-1">ФИО гостя</label>
            <div class="d-flex gap-2">
            <input type="text" name="visitors[${index}][name]" id="visitor-${index}" class="form-control visitors_array"  placeholder="ФИО гостя" />
            <input class="form-control email_array" type="text" name="visitors[${index}][email]" id="email-${index}" placeholder="email гостя">
            <button type="button" class="remove-visitor btn btn-secondary btn-sm">Удалить</button>
            </div>
        </div>`;
            return html;
        }
        container.addEventListener("click", (e) => {
            if (e.target.classList.contains("remove-visitor")) {
                e.target.closest(".visitor_parent").remove();
                reindexVisitors(); // Пересчитываем индексы сразу после удаления
            }
        });
    }
    // Общедоступная функция
    function reindexVisitors() {
        const rows = container.querySelectorAll(".visitor_parent");
        rows.forEach((row, index) => {
            const input = row.querySelector('input[name^="visitors"]');
            if (input) {
                input.name = `visitors[${index}][name]`;
                input.id = `visitor-${index}`;
            }
        });
    }
    if (document.getElementById("edit-visit-form")) {
        var select_box_element_1 = document.querySelector("#target_user");
        dselect(select_box_element_1, {
            search: true,
        });
        const is_car = document.getElementById("is_transport");
        const car_data = document.querySelector(".car_data");
        is_car.addEventListener("change", function () {
            if (is_car.checked) {
                car_data.classList.remove("d-none");
            } else {
                car_data.classList.add("d-none");
            }
        });
        const container = document.getElementById("visitors-container");
        if (!container) return;

        // Получаем число из data-next-index (если атрибута нет — ставим 1)
        let visitorIndex = Number(container.dataset.nextIndex || 1);
        console.log(visitorIndex);
        let visitorslistList = [];
        let visitors_array = document.querySelectorAll(".visitors_array");
        for (let i = 0; i < visitors_array.length; i++) {
            // if (visitors_array[i].value == "" && visitors_array.length > 1) {
            //     visitors_array[i].closest(".visitor_parent").remove();
            // } else if (visitors_array[i].value != "") {
            //     visitorslistList.push(visitors_array[i].value);
            // }
            visitorslistList.push(visitors_array[i].value);
        }
        let add = document.querySelector(".addVisitor");
        let index = document.querySelectorAll(".authors_array").length;
        add.addEventListener("click", function () {
            this.insertAdjacentHTML("beforebegin", makeHTML(visitorIndex));
            visitorIndex++;
        });

        function makeHTML(index) {
            let html = `<div class="col-8 mt-3 visitor_parent">
            <label class="form-label" for="visitor-1">ФИО гостя</label>
            <div class="d-flex gap-2">
            <input type="text" name="visitors[${index}][name]" id="visitor-${index}" class="form-control visitors_array" />
            <input class="form-control email_array" type="text" name="visitors[${index}][email]" id="email-${index}" placeholder="email гостя">
            <button type="button" class="remove-visitor btn btn-secondary btn-sm">Удалить</button>
            </div>
        </div>`;
            return html;
        }
        container.addEventListener("click", (e) => {
            if (e.target.classList.contains("remove-visitor")) {
                e.target.closest(".visitor_parent").remove();
                reindexVisitors(); // Пересчитываем индексы сразу после удаления
            }
        });
    }
    if (document.getElementById("change_status_visit")) {
        const radios = document.querySelectorAll('input[name="solution"]');
        const solution_text = document.querySelector(".solution_text")
        radios.forEach((radio) => {
            radio.addEventListener("change", (event) => {
                let value = event.target.value
                if(value == 2) {
                    solution_text.classList.remove('d-none')
                } else {
                   solution_text.classList.add('d-none')
                }
            });
        });
    }
    if (document.getElementById("edit-transport-form")) {
        var select_box_element_1 = document.querySelector("#target_user");
        var select_box_element_2 = document.querySelector("#owner_id");
        var select_box_element_3 = document.querySelector(
            "#responsible_employee",
        );
        if (select_box_element_1) {
            dselect(select_box_element_1, {
                search: true,
            });
        }
        if (select_box_element_2) {
            dselect(select_box_element_2, {
                search: true,
            });
        }
        if (select_box_element_3) {
            dselect(select_box_element_3, {
                search: true,
            });
        }
    }

    if (document.getElementById("create-transport-form")) {
        var select_box_element_1 = document.querySelector("#target_user");
        var select_box_element_2 = document.querySelector("#owner_id");
        var select_box_element_3 = document.querySelector(
            "#responsible_employee",
        );

        dselect(select_box_element_1, {
            search: true,
        });
        dselect(select_box_element_2, {
            search: true,
        });
        dselect(select_box_element_3, {
            search: true,
        });
    }

    if (document.getElementById("edit-news-form")) {
        let spinner =
            '<div class="spinner-border text-danger position-absolute top-50 start-50" style="z-index: 5" role="status"> <span class="visually-hidden">Loading...</span></div>';
        let delImgs = document.querySelectorAll(".del_img");
        delImgs.forEach((el) => {
            el.addEventListener("click", async function () {
                el.parentNode.insertAdjacentHTML("beforeend", spinner);
                let fileId = el.getAttribute("data-ident");
                let token = document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content");
                let response = await fetch("/api/delete-news-image/" + fileId, {
                    method: "POST",
                    body: fileId,
                    headers: {
                        "X-CSRF-TOKEN": token,
                    },
                });
                if (response.ok) {
                    let result = await response.json();
                    if ((result.answer = "deleted")) {
                        setTimeout(function () {
                            el.parentNode.remove(); //после ответа сервера
                        }, 400);
                    }
                }
            });
        });
    }
    function isEmpty(str) {
        if (str.trim() == "") return true;

        return false;
    }
    if (document.getElementById("create-publication")) {
        let accessType = document.getElementById("accessType");
        accessType.addEventListener("change", function () {
            console.log(accessType.value);
            if (accessType.value == "Внутренний") {
                document.querySelector(".pdf_file_site_wrapper").style.display =
                    "block";
                document.querySelector(".pdf_file").innerHTML =
                    "PDF файл для ЕИР";
            } else {
                document.querySelector(".pdf_file_site_wrapper").style.display =
                    "none";
                document.querySelector(".pdf_file").innerHTML = "PDF файл";
            }
        });
        let form = document.getElementById("create-publication");
        form.addEventListener("submit", function (e) {
            let errors = [];
            let errorsBlock = document.querySelector(".js-errors");
            let formData = new FormData(form);
            let shortName = formData.get("shortName");
            let articleTitle = formData.get("articleTitle");
            let publicationTitle = formData.get("publicationTitle");
            let annotation = formData.get("annotation");
            let publicationType = formData.get("publicationType");
            let publicationYear = formData.get("publicationYear");
            let authorList = [];
            let authors_array = document.querySelectorAll(".authors_array");
            for (let i = 0; i < authors_array.length; i++) {
                if (authors_array[i].value == "" && authors_array.length > 1) {
                    authors_array[i].closest(".author_parent").remove();
                } else if (authors_array[i].value != "") {
                    authorList.push(authors_array[i].value);
                }
            }
            if (isEmpty(articleTitle)) {
                errors.push("Полное наименование публикации обязательно.");
            }
            if (isEmpty(shortName)) {
                errors.push("Краткое наименование публикации обязательно.");
            }
            if (isEmpty(publicationTitle)) {
                errors.push("Название издания обязательно.");
            }
            if (isEmpty(annotation)) {
                errors.push("Аннотация обязательна.");
            }
            if (isEmpty(publicationYear)) {
                errors.push("Год обязателен.");
            }
            if (authorList.length == 0) {
                errors.push("Укажите хотя бы одного автора публикации.");
            }
            let publ_image = formData.get("photo");
            let publ_file = formData.get("pdf_file");
            let isPic = false;
            let isFile = false;
            let isSiteFile = false;
            if (publ_image["name"] != "" && publ_image["size"] > 0)
                isPic = true;
            if (publ_file["name"] != "" && publ_file["size"] > 0) isFile = true;

            if (!isPic) {
                errors.push("Прикрепите изображение");
            }
            if (!isFile) {
                errors.push("Прикрепите PDF файл");
            }
            if (accessType.value == "Внутренний") {
                let siteFile = formData.get("pdf_file_site");
                if (siteFile["name"] != "" && siteFile["size"] > 0)
                    isSiteFile = true;
                if (!isSiteFile) {
                    errors.push("Прикрепите PDF файл для сайта");
                }
            }

            if (errors.length > 0) {
                e.preventDefault();
                if (errorsBlock) {
                    errorsBlock.remove();
                }
                let html = "";
                html =
                    '<div class="alert alert-danger alert-dismissible fade show js-errors"><ul>';
                for (let i = 0; i < errors.length; i++) {
                    html += "<li>" + errors[i] + "</li>";
                }
                html +=
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                html += "</ul></div>";
                form.insertAdjacentHTML("beforebegin", html);
                document
                    .querySelector(".js-errors")
                    .scrollIntoView({ block: "start", behavior: "smooth" });
            } else {
                // e.stopPropagation()
            }
        });
    }
    if (document.getElementById("create-conf-req")) {
        let form = document.getElementById("create-conf-req");
        form.addEventListener("submit", function (e) {
            let errors = [];
            let errorsBlock = document.querySelector(".js-errors");
            let formData = new FormData(form);
            let conf_name = formData.get("conf_name");
            let conf_type = formData.get("conf_type");
            let conf_mode = formData.get("conf_mode");
            let conf_date = formData.get("conf_date");
            let conf_time = formData.get("conf_time");
            let conf_duration = formData.get("conf_duration");
            let agreement = formData.get("agreement");
            if (isEmpty(conf_name)) {
                errors.push("Название конференции не может быть пустым");
            }
            if (conf_type === null) {
                errors.push("Выберите формат конференции");
            }
            if (conf_mode === null) {
                errors.push("Выберите режим конференции");
            }
            if (isEmpty(conf_date)) {
                errors.push("Укажите дату конференции");
            }
            if (isEmpty(conf_time)) {
                errors.push("Укажите время конференции");
            }
            if (isEmpty(conf_duration)) {
                errors.push("Укажите продолжительность конференции");
            }
            if (agreement === null) {
                errors.push("Отметьте нижний чекбокс");
            }
            if (errors.length > 0) {
                e.preventDefault();
                if (errorsBlock) {
                    errorsBlock.remove();
                }
                let html = "";
                html =
                    '<div class="alert alert-danger alert-dismissible fade show js-errors"><ul>';
                for (let i = 0; i < errors.length; i++) {
                    html += "<li>" + errors[i] + "</li>";
                }
                html +=
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                html += "</ul></div>";
                form.insertAdjacentHTML("beforebegin", html);
                document
                    .querySelector(".js-errors")
                    .scrollIntoView({ block: "start", behavior: "smooth" });
            } else {
                // e.stopPropagation()
            }
        });
    }
    if (document.getElementById("create-appl-publ")) {
        let form = document.getElementById("create-appl-publ");
        form.addEventListener("submit", function (e) {
            let errors = [];
            let errorsBlock = document.querySelector(".js-errors");
            let formData = new FormData(form);
            let publ_name = formData.get("publ_name");
            let publ_status = formData.get("publ_status");
            let publ_type = formData.get("publ_type");
            let authors = formData.get("authors");
            let chapter = formData.get("chapter");
            let edition_name = formData.get("edition_name");
            let publ_image = formData.get("publ_image");
            let publ_file = formData.get("publ_file");
            let isPic = false;
            let isFile = false;
            if (publ_image["name"] != "" && publ_image["size"] > 0)
                isPic = true;
            if (publ_file["name"] != "" && publ_file["size"] > 0) isFile = true;
            if (isEmpty(publ_name)) {
                errors.push("Название не может быть пустым");
            }
            if (publ_status === null) {
                errors.push("Не выбран статус");
            }
            if (publ_type === null) {
                errors.push("Не выбран статус");
            }
            if (isEmpty(authors)) {
                errors.push("Не указаны авторы");
            }
            if (isEmpty(chapter)) {
                errors.push("Не указаны разделы");
            }
            if (isEmpty(edition_name)) {
                errors.push("Не указано название издания");
            }
            if (!isPic) {
                errors.push("Прикрепите изображение");
            }
            if (!isFile) {
                errors.push("Прикрепите файл");
            }
            if (errors.length > 0) {
                e.preventDefault();
                if (errorsBlock) {
                    errorsBlock.remove();
                }
                let html = "";
                html =
                    '<div class="alert alert-danger alert-dismissible fade show js-errors"><ul>';
                for (let i = 0; i < errors.length; i++) {
                    html += "<li>" + errors[i] + "</li>";
                }
                html +=
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                html += "</ul></div>";
                form.insertAdjacentHTML("beforebegin", html);
                document
                    .querySelector(".js-errors")
                    .scrollIntoView({ block: "start", behavior: "smooth" });
            } else {
                // e.stopPropagation()
            }
        });
    }
    if (document.getElementById("create-news-form")) {
        let form = document.getElementById("create-news-form");
        form.addEventListener("submit", function (e) {
            // e.preventDefault();
            let errors = [];
            let errorsBlock = document.querySelector(".js-errors");
            let formData = new FormData(form);
            let title = formData.get("title");
            let author = formData.get("author");
            let text = formData.get("text");
            let sites = formData.getAll("sites[]");
            let comments = formData.get("comments");
            let pics = formData.getAll("nr-image[]");
            let isPic = false;
            for (let i = 0; i < pics.length; i++) {
                if (pics[i]["name"] != "" && pics[i]["size"] > 0) {
                    isPic = true;
                    break;
                }
            }
            if (isEmpty(title)) {
                errors.push("Заголовок не может быть пустым");
            }
            if (isEmpty(author)) {
                errors.push("Обязательно укажите автора");
            }
            if (isEmpty(text)) {
                errors.push("Введите текст новости");
            }
            if (text.length > 9000) {
                errors.push("Слишком длинный текст новости.");
            }
            if (sites.length == 0) {
                errors.push("Укажите сайт для размещения");
            }
            if (isEmpty(comments)) {
                errors.push("Введите комментарий");
            }
            if (!isPic) {
                errors.push("Прикрепите изображение для новости");
            }
            if (errors.length > 0) {
                e.preventDefault();
                if (errorsBlock) {
                    errorsBlock.remove();
                }
                let html = "";
                html =
                    '<div class="alert alert-danger alert-dismissible fade show js-errors"><ul>';
                for (let i = 0; i < errors.length; i++) {
                    html += "<li>" + errors[i] + "</li>";
                }
                html +=
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                html += "</ul></div>";
                form.insertAdjacentHTML("beforebegin", html);
                document
                    .querySelector(".js-errors")
                    .scrollIntoView({ block: "start", behavior: "smooth" });
            } else {
                // e.stopPropagation()
            }
        });
    }
    let token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    const tableBuilder = (data) => {
        let table = "<table class='table table-bordered'>";
        table += "<thead>";
        table += "<tr>";
        table += "<th scope='col'>Должность</th>";
        table += "<th scope='col'>ФИО</th>";
        table += "<th scope='col'>Добавочный номер</th>";
        table += "<th scope='col'>Корпоративный мобильный</th>";
        table += "<th scope='col'>Отдел</th>";
        if (caneditbook) {
            table += "<th scope='col' colspan='2'>Действие</th>";
        }
        table += "</tr>";
        table += "</thead>";
        table += "<tbody>";
        for (let i = 0; i < data.length; i++) {
            if (data[i].corp_mobile_number === null) {
                data[i].corp_mobile_number = "";
            }
            table += "<tr>";
            table += "<th>" + data[i].job_title + "</th>";
            table += "<td>" + data[i].full_name + "</td>";
            table += "<td>" + data[i].dob_number + "</td>";
            table += "<td>" + data[i].corp_mobile_number + "</td>";
            table += "<td>" + data[i].department.name + "</td>";
            if (caneditbook) {
                table +=
                    "<td><a class='btn btn-secondary' href='/phone-book/" +
                    data[i].id +
                    "/edit'>Изменить</a></td>";
                table +=
                    "<td><form action='/phone-book/" +
                    data[i].id +
                    "' method='POST'>";
                table += "<input type='hidden' name='_method' value='DELETE'>";
                table +=
                    "<input type='hidden' name='_token' value='" + token + "'>";
                table +=
                    "<button onclick='return confirm(`Вы уверены, что хотите удалить запись?`);' type='submit' class='btn btn-danger'>Удалить</button></form>";
                table += "</td>";
            }
            table += "</tr>";
        }
        table += "</tbody>";
        table += "</table>";
        return table;
    };
    const pdfListBuilder = (data) => {
        let html = "";
        html += "<ul class='list-group'>";
        for (let k in data) {
            html += "<li class='list-group-item'>";
            html +=
                "<a target='_blank' class='text-decoration-none' href='" +
                data[k]["url"] +
                "'><img src='storage/icons/file_type_pdf_icon.svg' height='30' class='me-3'>" +
                data[k]["name"] +
                "</a>";
            html += "</li>";
        }
        html += "</ul>";
        return html;
    };
    let spinner =
        '<div class="text-center"><div class="spinner-border mt-5" style="width: 15rem; height: 15rem;" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    let pdfsearch = document.getElementById("pdf_search");
    if (pdfsearch) {
        let pdfList = document.getElementById("pdf_files_list");
        pdfsearch.addEventListener(
            "input",
            debounce(async function () {
                pdfsearch.setAttribute("disabled", "disabled");
                pdfList.innerHTML = spinner;
                let searchData = pdfsearch.value;
                if (searchData.length == 0) {
                    searchData = "getAllFiles";
                }
                let response = await fetch("/api/pdf-files/" + searchData, {
                    method: "GET",
                });
                if (response.ok) {
                    let result = await response.json();
                    pdfList.innerHTML = pdfListBuilder(result);
                    pdfsearch.removeAttribute("disabled");
                    pdfsearch.focus();
                }
            }, 1000),
        );
    }

    let events = document.getElementById("events");
    if (events) {
        let eventsListener = document.getElementById("eventList");
        var options = {
            valueNames: ["begin_date", "end_date"],
            page: 15,
            pagination: true,
            indexAsync: true,
        };
        var eventsList = new List(eventsListener, options);
    }

    let search_input = document.getElementById("search_input");
    if (search_input) {
        // let find_phone_book = document.getElementById("find_phone_book")
        let phoneBook = document.getElementById("phoneBook");
        var options = {
            valueNames: ["fio", "department"],
            // page: 10,
            // pagination: true,
        };

        var userList = new List(phoneBook, options);
        // search_input.addEventListener(
        //     "input",
        //     debounce(async function () {
        //         search_input.setAttribute("disabled", "disabled");
        //         phoneBook.innerHTML = spinner;
        //         let searchData = search_input.value;
        //         if (searchData.length == 0) {
        //             searchData = "getallcontacts";
        //         }
        //         let slug =
        //             location.pathname.split("/")[
        //                 location.pathname.split("/").length - 1
        //             ];
        //         let response = await fetch(
        //             "/api/phone-book/" + slug + "/" + searchData,
        //             {
        //                 //отправляем запрос на сервер
        //                 method: "GET",
        //             }
        //         );
        //         if (response.ok) {
        //             let result = await response.json();
        //             phoneBook.innerHTML = tableBuilder(result);
        //             search_input.removeAttribute("disabled");
        //             search_input.focus();
        //         }
        //     }, 1000)
        // );
    }
    function debounce(f, t) {
        //функция для задержки поиска при вводе
        return function (args) {
            let previousCall = this.lastCall;
            this.lastCall = Date.now();
            if (previousCall && this.lastCall - previousCall <= t) {
                clearTimeout(this.lastCallTimer);
            }
            this.lastCallTimer = setTimeout(() => f(args), t);
        };
    }
    if (document.querySelector(".video-container")) {
        const videoNode = document.getElementById("nodeVideo");
        const sourceTag = videoNode.firstElementChild;
        const myModalEl = document.getElementById("video");
        myModalEl.addEventListener("shown.bs.modal", (event) => {
            sourceTag.src = event.relatedTarget.getAttribute("data-bs-sourse");
            videoNode.load();
            videoNode.play();
        });
        myModalEl.addEventListener("hidden.bs.modal", (event) => {
            videoNode.pause();
            sourceTag.src = "";
        });
    }
    if (document.getElementById("create_assignment")) {
        var select_box_element = document.querySelector("#executor_id");

        dselect(select_box_element, {
            search: true,
        });
    }
    // уведомления - раскомментировать
    // Echo.channel("assignments").listen(".NewAssignment", (e) => {
    //     if (e.assignment == userId) {
    //         document
    //             .getElementById("dropdownUser1")
    //             .classList.remove("text-white");
    //     }
    // });
});

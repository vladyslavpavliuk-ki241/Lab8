const localhostBackendUrl = "http://localhost/Labs/Lab8/backend/";
const categoryForm = document.getElementById('categoryForm');
const parameterForm = document.getElementById('parameterForm');
const operatorForm = document.getElementById('operatorForm');

function checkLoginStatus() {
    fetch(localhostBackendUrl + '?resource=login&action=checklogin', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(response => {
        if (!response['loggedIn'] && window.location.href.indexOf("login.html") == -1) {
            window.location.href = "login.html";
        } else if (response['loggedIn'] == true && window.location.href.indexOf("login.html") == -1) {
            main();
        }
    });
}

function loadCategories() {
    fetch(localhostBackendUrl + '?resource=categories', { method: 'GET' })
        .then(response => response.json())
        .then(response => displayCategoriesInTableAndSelect(response));
}

function loadParameters() {
    fetch(localhostBackendUrl + '?resource=parameters', { method: 'GET' })
        .then(response => response.json())
        .then(response => displayParametersInTableAndOperatorForm(response));
}

function loadOperators() {
    fetch(localhostBackendUrl + '?resource=operators', { method: 'GET' })
        .then(response => response.json())
        .then(response => displayOperatorsInTable(response));
}

function displayCategoriesInTableAndSelect(data) {
    let content = ``;
    let selectContent = ``;
    for (let i = 0; i < data.length; i++) {
        selectContent += `<option value="${data[i]['id']}">${data[i]['name']}</option>`;
        content += `
            <tr>
                <td>${data[i]['id']}</td>
                <td>${data[i]['name']}</td>
                <td>
                    <a data-id="${data[i]['id']}" class="btn btn-warning btn-sm edit-category" href="#">Редагувати</a>
                    <a data-id="${data[i]['id']}" class="btn btn-danger btn-sm delete-category" href="#">Видалити</a>
                </td>
            </tr>
        `;
    }
    document.querySelector('#categoryTable tbody').innerHTML = content;
    document.querySelector('#operatorForm [name="categoryId"]').innerHTML = selectContent;
}

function displayParametersInTableAndOperatorForm(data) {
    let content = ``;
    let parametersInputContainer = document.querySelector('#parametersInputContainer');
    let parametersInputContent = ``;
    for (let i = 0; i < data.length; i++) {
        content += `
            <tr>
                <td>${data[i]['id']}</td>
                <td>${data[i]['name']}</td>
                <td>${data[i]['units']}</td>
                <td>
                    <a data-id="${data[i]['id']}" class="btn btn-warning btn-sm edit-parameter" href="#">Редагувати</a>
                    <a data-id="${data[i]['id']}" class="btn btn-danger btn-sm delete-parameter" href="#">Видалити</a>
                </td>
            </tr>
        `;
        parametersInputContent += `
            <div class="mb-2">
                <label class="form-label" for="parameter_${data[i]['id']}">${data[i]['name']} (${data[i]['units']})</label>
                <input type="text" class="form-control" name="parameter_${data[i]['id']}" placeholder="${data[i]['name']} (${data[i]['units']})"/>
            </div>
        `;
    }
    document.querySelector('#parameterTable tbody').innerHTML = content;
    parametersInputContainer.innerHTML = parametersInputContent;
}

function displayOperatorsInTable(data) {
    let content = ``;
    for (let i = 0; i < data.length; i++) {
        let photoHtml = data[i]['photo']
            ? `<img width="120" src='${localhostBackendUrl}${data[i]['photo']}'/>`
            : 'Немає';
        let paramsHtml = data[i]['parameters'] && data[i]['parameters'].length > 0
            ? `<ul>${data[i]['parameters'].map(param => `<li>${param['parameterName']}: ${param['value']} ${param['units']}</li>`).join('')}</ul>`
            : '—';

        content += `
            <tr>
                <td>${data[i]['id']}</td>
                <td><b>${data[i]['name']}</b></td>
                <td>${data[i]['description']}</td>
                <td>C++${data[i]['cppVersion']}</td>
                <td>${data[i]['category']}</td>
                <td>${paramsHtml}</td>
                <td>${photoHtml}</td>
                <td>
                    <a data-id="${data[i]['id']}" class="btn btn-warning btn-sm edit-operator" href="#">Редагувати</a>
                    <a data-id="${data[i]['id']}" class="btn btn-danger btn-sm delete-operator" href="#">Видалити</a>
                </td>
            </tr>
        `;
    }
    document.querySelector('#operatorTable tbody').innerHTML = content;
}

checkLoginStatus();

function main() {
    loadCategories();
    loadParameters();
    loadOperators();
}

// Категорії
categoryForm.addEventListener("submit", function(event) {
    event.preventDefault();
    let payload = {
        name: document.querySelector('#categoryForm input[name="name"]').value
    };
    const id = document.querySelector('#categoryForm input[name="id"]').value;

    if (id == "") {
        fetch(localhostBackendUrl + '?resource=categories', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(() => {
            categoryForm.reset();
            loadCategories();
        });
    } else {
        fetch(localhostBackendUrl + '?resource=categories&id=' + id, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(() => {
            document.querySelector('#categoryForm input[name="id"]').value = "";
            categoryForm.reset();
            loadCategories();
        });
    }
});

// Характеристики
parameterForm.addEventListener("submit", function(event) {
    event.preventDefault();
    let payload = {
        name: document.querySelector('#parameterForm input[name="name"]').value,
        units: document.querySelector('#parameterForm input[name="units"]').value
    };
    const id = document.querySelector('#parameterForm input[name="id"]').value;

    if (id == "") {
        fetch(localhostBackendUrl + '?resource=parameters', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(() => {
            parameterForm.reset();
            loadParameters();
        });
    } else {
        fetch(localhostBackendUrl + '?resource=parameters&id=' + id, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(response => response.json())
        .then(() => {
            document.querySelector('#parameterForm input[name="id"]').value = "";
            parameterForm.reset();
            loadParameters();
        });
    }
});

// Оператори C++
operatorForm.addEventListener("submit", function(event) {
    event.preventDefault();
    let payload = {
        name: document.querySelector('#operatorForm input[name="name"]').value,
        description: document.querySelector('#operatorForm input[name="description"]').value,
        cppVersion: document.querySelector('#operatorForm input[name="cppVersion"]').value,
        categoryId: document.querySelector('#operatorForm select[name="categoryId"]').value,
    };

    const paramInputs = document.querySelectorAll('#parametersInputContainer input');
    for (let i = 0; i < paramInputs.length; i++) {
        payload[paramInputs[i].name] = paramInputs[i].value;
    }

    const id = document.querySelector('#operatorForm input[name="id"]').value;
    const fileInput = document.querySelector('#operatorForm input[type="file"]');

    const sendOperatorRequest = (photoPath) => {
        if (photoPath !== null) {
            payload['photo'] = photoPath;
        }

        if (id == "") {
            fetch(localhostBackendUrl + '?resource=operators', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            })
            .then(response => response.json())
            .then(() => {
                operatorForm.reset();
                loadOperators();
            });
        } else {
            fetch(localhostBackendUrl + '?resource=operators&id=' + id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            })
            .then(response => response.json())
            .then(() => {
                operatorForm.reset();
                document.querySelector('#operatorForm input[name="id"]').value = "";
                loadOperators();
            });
        }
    };

    if (fileInput.files.length > 0) {
        const formData = new FormData();
        formData.append('photo', fileInput.files[0]);
        fetch(localhostBackendUrl + '?resource=opfiles', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.json())
        .then(response => {
            sendOperatorRequest(response['path'] || '');
        });
    } else {
        sendOperatorRequest(id == "" ? '' : null);
    }
});

// Редагування та видалення
document.addEventListener("click", function(event) {
    if (event.target.classList.contains("delete-category")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=categories&id=' + id, { method: 'DELETE' })
            .then(() => loadCategories());
    } else if (event.target.classList.contains("edit-category")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=categories&id=' + id, { method: 'GET' })
            .then(response => response.json())
            .then(response => {
                document.querySelector('#categoryForm input[name="id"]').value = response['id'];
                document.querySelector('#categoryForm input[name="name"]').value = response['name'];
            });
    } else if (event.target.classList.contains("delete-parameter")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=parameters&id=' + id, { method: 'DELETE' })
            .then(() => loadParameters());
    } else if (event.target.classList.contains("edit-parameter")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=parameters&id=' + id, { method: 'GET' })
            .then(response => response.json())
            .then(response => {
                document.querySelector('#parameterForm input[name="id"]').value = response['id'];
                document.querySelector('#parameterForm input[name="name"]').value = response['name'];
                document.querySelector('#parameterForm input[name="units"]').value = response['units'];
            });
    } else if (event.target.classList.contains("delete-operator")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=operators&id=' + id, { method: 'DELETE' })
            .then(() => loadOperators());
    } else if (event.target.classList.contains("edit-operator")) {
        event.preventDefault();
        const id = event.target.getAttribute('data-id');
        fetch(localhostBackendUrl + '?resource=operators&id=' + id, { method: 'GET' })
            .then(response => response.json())
            .then(response => {
                document.querySelector('#operatorForm input[name="id"]').value = response['id'];
                document.querySelector('#operatorForm input[name="name"]').value = response['name'];
                document.querySelector('#operatorForm input[name="description"]').value = response['description'];
                document.querySelector('#operatorForm input[name="cppVersion"]').value = response['cppVersion'];
                document.querySelector('#operatorForm select[name="categoryId"]').value = response['categoryId'];

                document.querySelectorAll('#parametersInputContainer input').forEach(inp => inp.value = '');
                for (let i = 0; i < response['parameters'].length; i++) {
                    let param = response['parameters'][i];
                    let targetInput = document.querySelector('#parametersInputContainer input[name="parameter_' + param['parameterId'] + '"]');
                    if (targetInput) {
                        targetInput.value = param['value'];
                    }
                }
            });
    }
});

// Пошук операторів
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = encodeURIComponent(this.value.trim());
    fetch(localhostBackendUrl + '?resource=operators&search=' + searchTerm, {
        method: 'GET'
    })
    .then(response => response.json())
    .then(response => {
        displayOperatorsInTable(response);
    });
});

// Вихід із системи
document.getElementById('logoutBtn').addEventListener('click', function() {
    fetch(localhostBackendUrl + '?resource=login&action=logout', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(response => {
        if (response['loggedIn'] == false) {
            window.location.href = "login.html";
        }
    });
});
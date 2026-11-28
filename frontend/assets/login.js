const localhostBackendUrl = "http://localhost/Labs/Lab8/backend/";
const loginForm = document.getElementById('loginForm');

loginForm.addEventListener("submit", function(event) {
    event.preventDefault();
    const formData = new FormData(loginForm);
    const data = {
        username: formData.get('username'),
        password: formData.get('password')
    };

    fetch(localhostBackendUrl + '?resource=login&action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(response => {
        if (response['loggedIn']) {
            window.location.href = "index.html";
        } else {
            document.getElementById('loginError').classList.remove('d-none');
        }
    });
});

function checkLoginStatus() {
    fetch(localhostBackendUrl + '?resource=login&action=checklogin', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(response => {
        if (response['loggedIn'] == true && window.location.href.indexOf("login.html") != -1) {
            window.location.href = "index.html";
        }
    });
}

checkLoginStatus();
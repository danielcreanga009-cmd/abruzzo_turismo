//script.js
const sidebar = document.querySelector(".sidebar");
const login = document.getElementById("login");
const register = document.getElementById("register");
const overlay = document.getElementById("overlay");
const registerForm = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");

let boolSideBar = false;

function showSidebar(){
    sidebar.style.display ="flex";
    sidebar.style.zIndex = 999;
    showOverlay();
    boolSideBar = true;
}
function hideSidebar(){
    sidebar.style.display ="none";
    hideOverlay();
}

function showLogin(){
    login.style.display ="flex";
    register.style.display ="none";
    sidebar.style.zIndex = 900;
    showOverlay();
}

function showRegister(){
    login.style.display ="none";
    register.style.display ="flex";
    sidebar.style.zIndex = 900;
    showOverlay();
}

function showOverlay(){
    overlay.style.display = "block";
    document.body.style.overflow= "hidden";
}

function hideOverlay(){
    overlay.style.display = "none";
    document.body.style.overflow= "auto";
}

function closeModal(){
    login.style.display ="none";
    register.style.display ="none";
    hideOverlay();
    login.querySelectorAll("input").forEach(input => input.value = "");
    register.querySelectorAll("input").forEach(input => input.value = "");
}

document.addEventListener("DOMContentLoaded", function() {
    const registerForm = document.getElementById("registerForm");

    registerForm.addEventListener("submit", function(e) {
        e.preventDefault(); // evita il refresh
        console.log("Submit intercettato");

        const formData = new FormData(registerForm);
        console.log("FormData:", Array.from(formData.entries()));

        fetch("modal_process.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Risposta server:", data);
            document.querySelector(".form-message").textContent = data;

            if (data.includes("successo")) {
                registerForm.reset();
            }
        })
        .catch(error => console.error("Errore:", error));
    });
});

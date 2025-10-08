const loginForm = document.querySelector(".login-form");
const registerForm = document.querySelector(".register-form");
const kotakUtama = document.getElementById("kotak-utama");
const regisJudul = document.getElementById("regisJudul")
const loginJudul = document.getElementById("loginJudul")

function loginFunction() {
    loginForm.style.left = "50%";
    loginForm.style.opacity = 1;
    loginJudul.style.left ="50%"; 
    loginJudul.style.opacity =1; 

    registerForm.style.left = "150%";
    registerForm.style.opacity = 0;
    regisJudul.style.left="150%"; 
    regisJudul.style.opacity=0; 

    kotakUtama.style.height = "580px";    
}

function registerFunction() {
    loginForm.style.left = "-50%";
    loginForm.style.opacity = 0;
    loginJudul.style.left ="-50%"; 
    loginJudul.style.opacity =0; 

    registerForm.style.left = "50%";
    registerForm.style.opacity = 1;
    regisJudul.style.left="50%"; 
    regisJudul.style.opacity=1; 

    kotakUtama.style.height = "580px";    
}


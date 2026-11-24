// J'aidéjà un compte/Créer un compte btns (searchfunct)
function toggleForms(show, hide) {
    const showEl = document.getElementById(show);
    const hideEl = document.getElementById(hide);

    if (showEl && hideEl) {
        showEl.style.display = "block";
        hideEl.style.display = "none";
    }
}

// password to text "eye btn" (searchfunct)
function togglePassword() {
    const toggle = event.currentTarget; 
    const container = toggle.closest(".password_container_eye");
    const passwordInput = container.querySelector("input");
    const eyeIcon = toggle.querySelector(".eyeID");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
    }
}
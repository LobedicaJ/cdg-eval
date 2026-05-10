// Copies the selected teacher's name into the hidden input
function updateTeacherName() {
    var select = document.getElementById('teacherSelect');
    var selectedOption = select.options[select.selectedIndex];
    document.getElementById('hiddenTeacherName').value = selectedOption.getAttribute('data-name');
}

// Toggles password visibility (Show/Hide)
function togglePassword(inputId, iconId) {
    var passwordInput = document.getElementById(inputId);
    var icon = document.getElementById(iconId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash"); // Changes to the crossed-out eye
    } else {
        passwordInput.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye"); // Changes back to normal eye
    }
}
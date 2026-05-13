
function togglePassword() {
  const pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}

document.addEventListener("DOMContentLoaded", () => {
  const input = document.getElementById("fotoInput");

  if (!input) return;

  input.addEventListener("change", e => {
    const file = e.target.files[0];
    if (!file) return;

    const preview = document.getElementById("preview");
    preview.src = URL.createObjectURL(file);
    preview.style.display = "block";
  });
});

document.addEventListener("DOMContentLoaded", function () {

  const passwordInput =
    document.getElementById("password");

  const toggleButton =
    document.getElementById("togglePassword");

  toggleButton.addEventListener("click", function () {

    if (passwordInput.type === "password") {

      passwordInput.type = "text";

      this.innerHTML =
        '<i class="fa-solid fa-eye-slash"></i>';

    } else {

      passwordInput.type = "password";

      this.innerHTML =
        '<i class="fa-solid fa-eye"></i>';
    }

  });

});
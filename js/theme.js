// Dark / light mode button
var btn = document.getElementById("themeBtn");

// If the user chose dark mode earlier, turn it on again
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark");
}

function updateButtonText() {
  if (document.body.classList.contains("dark")) {
    btn.textContent = "☀️ Light mode";
  } else {
    btn.textContent = "🌙 Dark mode";
  }
}
updateButtonText();

btn.addEventListener("click", function () {
  document.body.classList.toggle("dark");
  if (document.body.classList.contains("dark")) {
    localStorage.setItem("theme", "dark");
  } else {
    localStorage.setItem("theme", "light");
  }
  updateButtonText();
});
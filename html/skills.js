// Type a skill and press Enter to add it as a small tag
var boxes = document.querySelectorAll(".tagbox");

boxes.forEach(function (box) {
  var input = box.querySelector(".tag-input");
  var hidden = box.querySelector("input[type=hidden]");   // this value goes to PHP
  var chipClass = box.dataset.chip;
  var skills = [];

  function showTags() {
    box.querySelectorAll(".chip").forEach(function (c) { c.remove(); });
    skills.forEach(function (skill, i) {
      var chip = document.createElement("span");
      chip.className = chipClass;
      chip.textContent = skill;
      var x = document.createElement("button");
      x.type = "button";
      x.textContent = "×";
      x.addEventListener("click", function () { skills.splice(i, 1); showTags(); });
      chip.appendChild(x);
      box.insertBefore(chip, input);
    });
    hidden.value = skills.join(",");     // example: "Python,Guitar"
  }

  function addSkill() {
    var text = input.value.trim();
    if (text !== "" && skills.indexOf(text) === -1) { skills.push(text); }
    input.value = "";
    showTags();
  }

  input.addEventListener("keydown", function (e) {
    if (e.key === "Enter" || e.key === ",") { e.preventDefault(); addSkill(); }
  });

  // skills already present (used on the profile page)
  if (box.dataset.start) {
    skills = box.dataset.start.split(",");
    showTags();
  }
});
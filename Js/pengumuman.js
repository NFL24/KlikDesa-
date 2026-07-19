function toggleDropdown() {
  const panel = document.getElementById("dropdownPanel");
  const arrow = document.getElementById("arrow");

  if (panel.classList.contains("show")) {
    panel.classList.remove("show");
    setTimeout(() => panel.classList.add("hidden"), 400);
    arrow.textContent = "▼";
  } else {
    panel.classList.remove("hidden");
    setTimeout(() => panel.classList.add("show"), 10);
    arrow.textContent = "▲";
  }
}

function showUmum() {
  document.getElementById("umum").classList.add("show");
  document.getElementById("umum").classList.remove("hidden");

  document.getElementById("desa").classList.add("hidden");
  document.getElementById("desa").classList.remove("show");
}

function showDesa() {
  document.getElementById("desa").classList.add("show");
  document.getElementById("desa").classList.remove("hidden");

  document.getElementById("umum").classList.add("hidden");
  document.getElementById("umum").classList.remove("show");
}

function filterDesa() {
  let input = document.getElementById("searchDesa").value.toLowerCase();
  let list = document.getElementById("desaList").getElementsByTagName("li");
  
  for (let i = 0; i < list.length; i++) {
    let text = list[i].innerText.toLowerCase();
    list[i].style.display = text.includes(input) ? "" : "none";
  }
}

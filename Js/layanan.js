document.addEventListener("DOMContentLoaded", () => {
  const pengajuCards = document.querySelectorAll(".layanan-card.pengaju");
  const adminCards = document.querySelectorAll(".layanan-card.admin");

  // Ambil status login & role dari localStorage
  const loggedIn = localStorage.getItem("loggedIn");
  const role = localStorage.getItem("role");

  // Fungsi menampilkan kartu sesuai role
  function updateCards() {
    if (loggedIn !== "true") {
      // Kalau belum login, redirect ke halaman login/daftar
      alert("Silakan daftar atau masuk terlebih dahulu untuk mengakses layanan.");
      window.location.href = "login.html"; // ganti dengan halaman login/daftar
      return;
    }

    if (role === "pengaju") {
      pengajuCards.forEach(c => c.style.display = "block");
      adminCards.forEach(c => c.style.display = "none");
    } else if (role === "admin") {
      adminCards.forEach(c => c.style.display = "block");
      pengajuCards.forEach(c => c.style.display = "none");
    }
  }

  updateCards(); // jalankan saat load

  // Klik tombol kartu layanan
  document.querySelectorAll(".layanan-card button").forEach(btn => {
    btn.addEventListener("click", () => {
      alert("Akses layanan: " + btn.parentElement.querySelector("h2").innerText);
    });
  });
});

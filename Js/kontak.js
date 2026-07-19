document.getElementById('btnKirim').addEventListener('click', () => {
  const email = document.getElementById('email').value.trim();
  const hp = document.getElementById('hp').value.trim();

  if(email === "" || hp === "") {
    alert("Harap isi email dan nomor HP.");
  } else {
    alert(`Terima kasih! Email: ${email}, HP: ${hp} telah terkirim.`);
    document.getElementById('email').value = "";
    document.getElementById('hp').value = "";
  }
});

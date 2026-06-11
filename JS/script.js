function validateKontak() {
  const nama = document.getElementById("nama").value.trim();
  const email = document.getElementById("email").value.trim();
  const pesan = document.getElementById("pesan").value.trim();

  if (nama.length < 3) {
    alert("Nama minimal 3 karakter!");
    return false;
  }
  if (!email.includes("@")) {
    alert("Email tidak valid!");
    return false;
  }
  if (pesan.length < 10) {
    alert("Pesan minimal 10 karakter!");
    return false;
  }
  alert("Pesan berhasil dikirim!");
  return true;
}

// Popup sambutan
alert("Halo 👋 Selamat datang di web biodata Alinn");

// Minta nama pengunjung
let nama = prompt("Dengan siapa disinii ?");

// Tampilkan sapaan di halaman
if (nama) {
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("sapaan").innerText =
            "Halo, " + nama + " 😊 selamat datang!";
    });
}
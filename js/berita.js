// ambil elemen navbar
const navbar = document.querySelector("nav");

// saat scroll ada event perubahan bg warna
window.addEventListener("scroll", () => {
  if (window.scrollY > 100) {
    navbar.classList.add("backdrop-blur-md");
    navbar.style.background = "rgba(0, 0, 0, 0.8)";
    navbar.classList.remove("text-gray-800");
    navbar.classList.add("text-white");
  } else {
    // jika scroll ke atas, kembalikan ke warna awal
    navbar.classList.remove("backdrop-blur-md");
    navbar.style.background = "rgba(255, 255, 255, 0.1)";
    navbar.classList.remove("text-white");
    navbar.classList.add("text-gray-800");
  }
});

let offset = 0;

// batas berita per button 8
const limit = 8;

function loadBerita() {
  $.ajax({
    url: "load_berita.php", //ambil data berita
    type: "POST",
    data: { offset: offset, limit: limit },
    success: function (response) {
      if (response.trim() === "") {
        $("#loadMoreBtn").hide(); // sembunyikan button 
      } else {
        //tambahkan berita ke container
        $("#berita-container").append(response);
        offset += limit;
      }
    },
  });
}

$(document).ready(function () {
  loadBerita(); // load pertama

  $("#loadMoreBtn").click(function () {
    loadBerita(); // ambil berita selanjutnya
  });
});

  document.addEventListener('DOMContentLoaded', function () {
    if (document.querySelector('#swiper-with-pagination-cards')) {
      new Swiper('#swiper-with-pagination-cards', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: false,
        centeredSlides: false,
        pagination: {
          el: '.swiper-pagination',
          clickable: true
        },
        autoplay: {
          delay: 5000,
          disableOnInteraction: false
        }
      });
    }

    function loadAntrianStatus() {
      fetch(base_url + 'api/antrian_status')
        .then(response => response.json())
        .then(data => {
          document.getElementById('antrian-menunggu').innerText = data.menunggu;
          document.getElementById('antrian-proses').innerText = data.proses;
          document.getElementById('antrian-selesai').innerText = data.selesai;
          document.getElementById('antrian-total').innerText = data.total;
        })
        .catch(err => console.error("Gagal ambil data:", err));
    }

    loadAntrianStatus();
    setInterval(loadAntrianStatus, 5000);
  });
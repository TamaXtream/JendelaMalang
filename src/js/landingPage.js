
// scroll reveal

const reveals = document.querySelectorAll('.reveal');

const observer = new IntersectionObserver((entries) => {

  entries.forEach(e => {

    if (e.isIntersecting) {
      e.target.classList.add('visible');
    }

  });

}, { threshold: 0.12 });

reveals.forEach(el => observer.observe(el));


// rating

let selectedStar = 0;

const stars = document.querySelectorAll('.stars i');

const ratingInput = document.getElementById('ratingInput');


stars.forEach(star => {

  star.addEventListener('mouseenter', () => {

    const val = +star.dataset.val;

    stars.forEach((s, i) => {

      s.classList.toggle('active', i < val);

    });

  });


  star.addEventListener('mouseleave', () => {

    stars.forEach((s, i) => {

      s.classList.toggle('active', i < selectedStar);

    });

  });


  star.addEventListener('click', () => {

    selectedStar = +star.dataset.val;

    ratingInput.value = selectedStar;

    stars.forEach((s, i) => {

      s.classList.toggle('active', i < selectedStar);

    });

  });

});


//feedback

function submitFeedback(e) {
  e.preventDefault();
  
  // Validasi jika user belum memilih bintang
  if (selectedStar === 0) {
    alert('Silakan pilih rating terlebih dahulu sebelum mengirim!');
    return; // Batalkan pengiriman
  }

  const form = document.getElementById('feedbackForm');
  const formData = new FormData(form);
  fetch('../backend/feedback.php', {

    method: 'POST',

    body: formData

  })

  .then(response => response.text())

  .then(data => {

    if(data.trim() === 'success') {

      document.getElementById('feedbackForm')
      .style.display = 'none';

      document.getElementById('feedbackSuccess')
      .style.display = 'block';


      // reset form
      form.reset();

      selectedStar = 0;

      stars.forEach(s => s.classList.remove('active'));


      showToast('Terima kasih! Pesan kamu sudah terkirim.');

    } else {

      console.log(data);

      showToast('Gagal mengirim feedback');

    }

  })

  .catch(error => {

    console.log(error);

    showToast('Terjadi kesalahan');

  });

}


// reset feedback

function resetFeedback() {

  document.getElementById('feedbackForm')
  .style.display = 'block';

  document.getElementById('feedbackSuccess')
  .style.display = 'none';

}

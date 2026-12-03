/* ==================================================
   SPORT ARENA BOOKING — ENHANCED JS
   Animations, Interactions & UX Enhancements
   + Auto-Cancel & 5-Minute Reminder System (Real-time)
   ================================================== */

$(document).ready(function () {

  /* ── 1. FADE-IN MAIN CONTENT ─────────────────── */
  $('.main-content').addClass('fade-in');

  /* ── 2. PREVENT DOUBLE SUBMIT ────────────────── */
  $('form').on('submit', function () {
    let btn = $(this).find('button[type="submit"]');
    if (btn.length > 0 && !btn.prop('disabled')) {
      let origHtml = btn.html();
      btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...');
      btn.prop('disabled', true);
      if (btn.attr('name')) {
        $(this).append('<input type="hidden" name="' + btn.attr('name') + '" value="1">');
      }
      return true;
    }
  });

  /* ── 3. AUTO-HIDE ALERTS ─────────────────────── */
  setTimeout(function () {
    $('.alert:not(.swal2-container)').fadeOut('slow');
  }, 5000);

  /* ── 4. COUNTER ANIMATION (stat cards) ───────── */
  function animateCounter($el) {
    let target = parseInt($el.text().replace(/[^0-9]/g, ''), 10);
    if (isNaN(target) || target === 0) return;
    let start = 0;
    let duration = 1200;
    let startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      let progress = Math.min((timestamp - startTime) / duration, 1);
      let ease = 1 - Math.pow(1 - progress, 3);
      $el.text(Math.floor(ease * target));
      if (progress < 1) requestAnimationFrame(step);
      else $el.text(target);
    }
    requestAnimationFrame(step);
  }

  if ('IntersectionObserver' in window) {
    let counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          let $el = $(entry.target);
          $el.find('h2, h3').each(function () {
            let txt = $(this).text().trim();
            if (/^\d[\d,\.]*$/.test(txt.replace(/[^0-9]/g, '').trim()) && parseInt(txt.replace(/[^0-9]/g,'')) > 0) {
              animateCounter($(this));
            }
          });
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });

    $('.card.bg-primary, .card.bg-success, .card.bg-warning, .card.bg-info').each(function () {
      counterObserver.observe(this);
    });
  }

  /* ── 5. SCROLL REVEAL ────────────────────────── */
  if ('IntersectionObserver' in window) {
    let revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.feature-card, .card, .table-responsive').forEach(function (el) {
      el.classList.add('reveal-on-scroll');
      revealObserver.observe(el);
    });
  }

  /* ── 6. SIDEBAR: ACTIVE LINK ─────────────────── */
  let currentPath = window.location.pathname.split('/').pop();
  $('.sidebar a').each(function () {
    let href = $(this).attr('href');
    if (href && href === currentPath) {
      $(this).addClass('active');
    }
  });

  /* ── 7. TOOLTIP INIT ─────────────────────────── */
  $('[data-bs-toggle="tooltip"]').tooltip();

  /* ── 8. TOAST MIXIN ──────────────────────────── */
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 6000,
    timerProgressBar: true,
    background: '#1C2537',
    color: '#E8EAF6',
    didOpen: function (toast) {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
  });

  /* Reminder Toast — lebih mencolok, timer lebih lama */
  const ReminderToast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 10000,
    timerProgressBar: true,
    background: '#FF8F00',
    color: '#ffffff',
    iconColor: '#ffffff',
    didOpen: function (toast) {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
  });

  /* Cancel Toast — merah tegas */
  const CancelToast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: true,
  confirmButtonText: 'Tutup',
  timer: false,
    background: '#c62828',
    color: '#ffffff',
    iconColor: '#ffffff',
    didOpen: function (toast) {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
  });

  let isEditing = false;
  $('.modal').on('show.bs.modal', function () { isEditing = true; });
  $('.modal').on('hidden.bs.modal', function () { isEditing = false; });

  /* ── 9. USER NOTIFICATION POLLING ───────────── */
  function checkUserNotif() {
  if (isEditing) return;

  let notifPath = '/sport_booking_mvc/controller/AjaxController.php?action=notif_user';

  $.getJSON(notifPath, function (res) {
  console.log(res);

  if (res.count > 0) {
    if (res.type === 'reminder') {
      ReminderToast.fire({
        icon: 'warning',
        title: '⏰ Pengingat Bermain!',
        text: res.pesan
      });

    } else if (res.type === 'auto_cancel') {
      CancelToast.fire({
        icon: 'error',
        title: '❌ Booking Dibatalkan',
        text: res.pesan
      });

    } else {
      Toast.fire({
        icon: 'info',
        title: res.pesan
      });
    }
  }
});
}

  /* ── 10. ADMIN NOTIFICATION POLLING ─────────── */
 function checkAdminNotif() {
  if (isEditing) return;

  let notifPath = '/sport_booking_mvc/controller/AjaxController.php?action=notif_admin';

  $.get(notifPath, function (data) {
    try {
      let res = typeof data === 'object'
        ? data
        : JSON.parse(data);

      if (res.count > 0) {
        if (res.type === 'auto_cancel') {
          CancelToast.fire({
            icon: 'error',
            title: '🚨 Booking Dibatalkan Otomatis!',
            text: res.pesan
          });

          showBrowserNotif('🚨 Auto-Cancel', res.pesan);

          if (window.location.pathname.includes('bookings')) {
            setTimeout(function () {
              location.reload();
            }, 4000);
          }
        } else {
          Toast.fire({
            icon: 'success',
            title: '🏟️ Booking Baru!',
            text: res.pesan
          });
        }
      }
    } catch (e) {
      console.log(e);
      console.log(data);
    }
  });
}

  /* ── 11. AUTO-CANCEL ENGINE POLLING ─────────── */
function runAutoCancelEngine() {
  let basePath = '/sport_booking_mvc/controller/AjaxController.php?action=auto_cancel';

  $.get(basePath, function (data) {
    try {
      let res = typeof data === 'object'
        ? data
        : JSON.parse(data);

     if (res.cancelled && res.cancelled.length > 0) {

    if ($('body').data('admin-id')) {
        setTimeout(checkAdminNotif, 500);
    }

    if ($('body').data('user-id')) {
        setTimeout(checkUserNotif, 500);
    }
}

    } catch (e) {
      console.log(e);
      console.log(data);
    }
  });
}

  /* ── 12. BROWSER PUSH NOTIFICATION HELPER ────── */
  function showBrowserNotif(title, body) {
    if (!('Notification' in window)) return;
    if (Notification.permission === 'granted') {
      new Notification(title, { body: body, icon: '../assets/img/icon.png' });
    } else if (Notification.permission !== 'denied') {
      Notification.requestPermission().then(function(perm) {
        if (perm === 'granted') new Notification(title, { body: body });
      });
    }
  }

  /* Minta izin notifikasi browser saat halaman load */
  if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
  }

  /* ── 13. START POLLING ───────────────────────── */
  let userId  = $('body').data('user-id');
  let adminId = $('body').data('admin-id');

 if (userId) {
  setInterval(checkUserNotif, 3000);
  checkUserNotif(); // langsung cek sekali saat halaman dibuka
}

  if (adminId) {
  // Admin mengecek notifikasi dan menjalankan auto-cancel engine
  setInterval(checkAdminNotif, 3000);
  setInterval(runAutoCancelEngine, 15000);

  checkAdminNotif();
  runAutoCancelEngine();
}

  /* ── 14. RIPPLE EFFECT ON BUTTONS ────────────── */
  $(document).on('click', '.btn:not(.btn-check + label)', function (e) {
    let $btn = $(this);
    let offset = $btn.offset();
    let x = e.pageX - offset.left;
    let y = e.pageY - offset.top;

    let $ripple = $('<span class="btn-ripple"></span>').css({ left: x, top: y });
    $btn.append($ripple);
    setTimeout(function () { $ripple.remove(); }, 700);
  });

  /* ── 15. DATE PICKER: AUTO SUBMIT ────────────── */
  $('input[type="date"][name="tanggal"]').on('change', function () {
    $(this).closest('form').submit();
  });

  /* ── 16. BOOKING SLOT: ANIMATE SELECTION ─────── */
  $(document).on('change', '.btn-check', function () {
    $(this).closest('.card').css({
      'outline': '2px solid var(--primary-light)',
      'outline-offset': '3px'
    });
    let $label = $('label[for="' + $(this).attr('id') + '"]');
    $label.addClass('slot-selected');
  });

  /* ── 17. SEARCH/FILTER INPUT DEBOUNCE ────────── */
  let filterTimer;
  $(document).on('input', '#searchInput', function () {
    clearTimeout(filterTimer);
    let val = $(this).val().toLowerCase();
    filterTimer = setTimeout(function () {
      $('tbody tr').each(function () {
        let txt = $(this).text().toLowerCase();
        $(this).toggle(txt.includes(val));
      });
    }, 250);
  });

  /* ── 18. IMAGE LAZY LOAD + SHIMMER ──────────── */
  if ('IntersectionObserver' in window) {
    let imgObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          let img = entry.target;
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
          }
          imgObserver.unobserve(img);
        }
      });
    });
    document.querySelectorAll('img[data-src]').forEach(function (img) {
      imgObserver.observe(img);
    });
  }

  /* ── 19. NAVBAR SCROLL SHRINK ────────────────── */
  $(window).on('scroll', function () {
    let nav = $('.navbar');
    if ($(this).scrollTop() > 60) nav.addClass('navbar-scrolled');
    else nav.removeClass('navbar-scrolled');
  });

  /* ── 20. PARTICLES CANVAS (hero) ────────────── */
  let canvas = document.getElementById('heroCanvas');
  if (canvas) initParticles(canvas);

  function initParticles(canvas) {
    let ctx = canvas.getContext('2d');
    canvas.width  = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;

    let particles = [];
    let count = Math.floor(canvas.width / 14);

    for (let i = 0; i < count; i++) {
      particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2 + 0.5,
        dx: (Math.random() - 0.5) * 0.5,
        dy: (Math.random() - 0.5) * 0.5,
        alpha: Math.random() * 0.5 + 0.1
      });
    }

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach(function (p) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(255,255,255,' + p.alpha + ')';
        ctx.fill();
        p.x += p.dx; p.y += p.dy;
        if (p.x < 0 || p.x > canvas.width)  p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
      });
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          let dist = Math.hypot(particles[i].x - particles[j].x, particles[i].y - particles[j].y);
          if (dist < 90) {
            ctx.beginPath();
            ctx.strokeStyle = 'rgba(30,136,229,' + (1 - dist / 90) * 0.2 + ')';
            ctx.lineWidth = 0.6;
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
      requestAnimationFrame(draw);
    }
    draw();

    window.addEventListener('resize', function () {
      canvas.width  = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    });
  }

  /* ── 21. SMOOTH REVEAL CSS inject ───────────── */
  if (!document.getElementById('revealStyle')) {
    let style = document.createElement('style');
    style.id = 'revealStyle';
    style.textContent = `
      .reveal-on-scroll {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.6s ease, transform 0.6s ease;
      }
      .reveal-on-scroll.revealed {
        opacity: 1;
        transform: translateY(0);
      }
      .navbar-scrolled {
        padding-top: 8px !important;
        padding-bottom: 8px !important;
        box-shadow: 0 4px 30px rgba(0,0,0,0.5) !important;
      }
      .btn { position: relative; overflow: hidden; }
      .btn-ripple {
        position: absolute;
        width: 4px; height: 4px;
        background: rgba(255,255,255,0.4);
        border-radius: 50%;
        transform: scale(0);
        animation: rippleAnim 0.7s ease-out forwards;
        pointer-events: none;
      }
      @keyframes rippleAnim { to { transform: scale(60); opacity: 0; } }
      .slot-selected { animation: slotPop 0.3s ease; }
      @keyframes slotPop {
        0%   { transform: scale(1); }
        50%  { transform: scale(1.12); }
        100% { transform: scale(1); }
      }
    `;
    document.head.appendChild(style);
  }

}); // end document.ready

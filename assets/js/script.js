/**
 * UMKMart - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

  // --- Navbar Toggle ---
  const navbarToggle = document.getElementById('navbarToggle');
  const navbarMenu = document.getElementById('navbarMenu');
  if (navbarToggle && navbarMenu) {
    navbarToggle.addEventListener('click', function () {
      navbarMenu.classList.toggle('show');
    });
  }

  // --- Sidebar Toggle ---
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarMenu = document.getElementById('sidebarMenu');
  if (sidebarToggle && sidebarMenu) {
    sidebarToggle.addEventListener('click', function () {
      sidebarMenu.classList.toggle('show');
    });
  }

  // --- Image Preview ---
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      const previewId = this.getAttribute('data-preview');
      const preview = document.getElementById(previewId);
      if (!preview) return;

      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        preview.style.display = 'none';
      }
    });
  });

  // --- Confirmation Dialogs ---
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(this.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?')) {
        e.preventDefault();
      }
    });
  });

  // --- Auto-dismiss alerts ---
  document.querySelectorAll('.alert').forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(function () { alert.remove(); }, 500);
    }, 5000);
  });

  // --- Print Button ---
  document.querySelectorAll('[data-print]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.print();
    });
  });

});

function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}

function openModal(id) {
  document.getElementById(id).classList.add('open');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

document.addEventListener('DOMContentLoaded', function () {
  var toasts = document.querySelectorAll('.toast');
  toasts.forEach(function (t) {
    setTimeout(function () { t.remove(); }, 4000);
  });
});

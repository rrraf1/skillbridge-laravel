import 'bootstrap/dist/css/bootstrap.min.css';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;

/*
 * Modal konfirmasi global (partial di layouts/app.blade.php).
 * Pakai di tombol mana pun:
 *   data-bs-toggle="modal" data-bs-target="#confirmModal"
 *   data-confirm-title="Judul" data-confirm-message="Pesan" data-confirm-form="id-form"
 */
const confirmModal = document.getElementById('confirmModal');

if (confirmModal) {
    let formId = null;

    confirmModal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        formId = trigger?.dataset.confirmForm ?? null;
        confirmModal.querySelector('[data-confirm-title]').textContent = trigger?.dataset.confirmTitle ?? 'Konfirmasi';
        confirmModal.querySelector('[data-confirm-message]').textContent = trigger?.dataset.confirmMessage ?? 'Apakah Anda yakin?';
    });

    confirmModal.querySelector('[data-confirm-yes]').addEventListener('click', () => {
        if (formId) {
            document.getElementById(formId)?.submit();
        }
    });
}

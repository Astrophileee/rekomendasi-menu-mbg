import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// SweetAlert2
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
window.Swal = Swal;

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});
window.AppToast = Toast;

// DataTables
import DataTable from 'datatables.net-dt';
window.DataTable = DataTable;

window.addEventListener('DOMContentLoaded', () => {
    // Flash message handler
    if (window.laravelSuccessMessage) {
        Toast.fire({ icon: 'success', title: window.laravelSuccessMessage });
    }
    if (window.laravelErrorMessage) {
        Toast.fire({ icon: 'error', title: window.laravelErrorMessage });
    }

    // Init all datatables
    document.querySelectorAll('.datatable').forEach((el) => {
        new DataTable(el, {
            dom: '<"flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4"lf>rt<"flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-4 text-sm"ip>',
            language: {
                search: '<span class="font-semibold text-gray-600 mr-1"><i class="fa-solid fa-magnifying-glass"></i> Cari:</span>',
                lengthMenu: '<span class="font-semibold text-gray-600 mr-1">Tampilkan</span> _MENU_ <span class="font-semibold text-gray-600 ml-1">data</span>',
                info: '<span class="font-medium text-gray-600">Menampilkan _START_ hingga _END_ dari total <span class="font-bold text-primary-600">_TOTAL_</span> data</span>',
                paginate: { first: '«', last: '»', next: '›', previous: '‹' },
                zeroRecords: 'Tidak ada data ditemukan',
                emptyTable: 'Tidak ada data tersedia',
                infoEmpty: 'Menampilkan 0 data',
            },
            pageLength: 10,
            responsive: true,
        });
    });
});

// Password toggle
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle-password]');
    if (!button) return;
    const target = button.getAttribute('data-target');
    if (!target) return;
    const inputs = Array.from(document.querySelectorAll(target));
    if (!inputs.length) return;
    const shouldShow = inputs.some((input) => input.type === 'password');
    const nextType = shouldShow ? 'text' : 'password';
    inputs.forEach((input) => { input.type = nextType; });
    button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
    const icon = button.querySelector('i');
    if (icon) {
        icon.classList.toggle('fa-eye', !shouldShow);
        icon.classList.toggle('fa-eye-slash', shouldShow);
    }
});

import Swal from 'sweetalert2';

export async function confirmDelete({ title, text, confirmText = 'Yes, delete' }) {
    const result = await Swal.fire({
        title: title || 'Delete?',
        text: text || 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancel',
    });
    return result.isConfirmed;
}

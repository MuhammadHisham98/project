document.addEventListener('DOMContentLoaded', () => {
    const autoModals = Array.from(document.querySelectorAll('[data-auto-show-modal]'));
    showModalQueue(autoModals);

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            showConfirmModal(form.dataset.confirm || 'Are you sure?', () => form.submit());
        });
    });

    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const table = document.querySelector(input.dataset.tableSearch);
        if (!table) return;

        input.addEventListener('input', () => {
            const query = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('[data-preview-input]').forEach((input) => {
        const image = document.querySelector(input.dataset.previewInput);
        if (!image) return;

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) return;
            image.src = URL.createObjectURL(file);
        });
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        const input = document.querySelector(button.dataset.togglePassword);
        if (!input) return;

        button.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    document.querySelectorAll('form[data-client-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    const classSelect = document.querySelector('[data-class-filter]');
    const studentSelect = document.querySelector('[data-student-select]');
    if (classSelect && studentSelect) {
        classSelect.addEventListener('change', () => {
            const classId = classSelect.value;
            studentSelect.querySelectorAll('option[data-class-id]').forEach((option) => {
                option.hidden = classId && option.dataset.classId !== classId;
            });
            studentSelect.value = '';
        });
    }
});

function showModalQueue(modalElements, index = 0) {
    const modalElement = modalElements[index];
    if (!modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    modalElement.addEventListener('hidden.bs.modal', () => showModalQueue(modalElements, index + 1), { once: true });
    modal.show();
}

function showConfirmModal(message, onConfirm) {
    let modalElement = document.getElementById('confirm-action-modal');

    if (!modalElement) {
        modalElement = document.createElement('div');
        modalElement.className = 'modal fade app-modal app-modal--danger';
        modalElement.id = 'confirm-action-modal';
        modalElement.tabIndex = -1;
        modalElement.setAttribute('aria-hidden', 'true');
        modalElement.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title-wrap">
                            <span class="modal-status-icon"><i class="bi bi-trash3"></i></span>
                            <h1 class="modal-title fs-5">Confirm Action</h1>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-outline-danger" data-confirm-submit>Delete</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modalElement);
    }

    modalElement.querySelector('.modal-body').textContent = message;
    const confirmButton = modalElement.querySelector('[data-confirm-submit]');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    confirmButton.onclick = () => {
        modal.hide();
        onConfirm();
    };

    modal.show();
}

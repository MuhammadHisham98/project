document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Are you sure?')) {
                event.preventDefault();
            }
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


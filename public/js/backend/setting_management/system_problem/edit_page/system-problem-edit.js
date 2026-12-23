
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('systemProblemEditForm');

    if (!form) return;

    const imageInput = document.getElementById('multiple_images');
    const pdfInput = document.getElementById('multiple_pdfs');
    const imagePreview = document.getElementById('newImagePreview');
    const pdfPreview = document.getElementById('newPdfPreview');
    const saveButton = document.getElementById('saveSystemProblem');
    const mainFileInput = document.getElementById('problem_file');
    const removeMainFile = document.getElementById('removeProblemFile');

    function createPreviewItem(name, iconClass) {
        const item = document.createElement('div');
        item.className = 'system-problem-new-preview-item';

        const icon = document.createElement('i');
        icon.className = iconClass;

        const filename = document.createElement('span');
        filename.textContent = name;
        filename.title = name;

        item.appendChild(icon);
        item.appendChild(filename);

        return item;
    }

    function previewFiles(input, container, iconClass) {
        container.innerHTML = '';

        if (!input.files || !input.files.length) return;

        Array.from(input.files).forEach(function (file) {
            container.appendChild(
                createPreviewItem(file.name, iconClass)
            );
        });
    }

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            previewFiles(
                imageInput,
                imagePreview,
                'far fa-image'
            );
        });
    }

    if (pdfInput && pdfPreview) {
        pdfInput.addEventListener('change', function () {
            previewFiles(
                pdfInput,
                pdfPreview,
                'far fa-file-pdf'
            );
        });
    }

    // Clear the remove checkbox if a replacement file is selected.
    if (mainFileInput && removeMainFile) {
        mainFileInput.addEventListener('change', function () {
            if (mainFileInput.files.length) {
                removeMainFile.checked = false;
            }
        });

        removeMainFile.addEventListener('change', function () {
            if (removeMainFile.checked) {
                mainFileInput.value = '';
            }
        });
    }

    // Avoid submitting the form multiple times.
    form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            return;
        }

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        event.preventDefault();

        function submitForm() {
            form.dataset.submitting = 'true';

            if (saveButton) {
                saveButton.disabled = true;
                saveButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Updating...';
            }

            form.submit();
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Update System Problem?',
                text: 'Are you sure you want to save these changes?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, update',
                cancelButtonText: 'Review Again',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#7b8798',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    submitForm();
                }
            });
        } else if (window.confirm('Are you sure you want to update this problem?')) {
            submitForm();
        }
    });
});

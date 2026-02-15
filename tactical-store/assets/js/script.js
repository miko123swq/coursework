document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    const quantityInputs = document.querySelectorAll('[data-cart-qty]');
    quantityInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            const form = input.closest('form');
            if (form) {
                form.submit();
            }
        });
    });
});

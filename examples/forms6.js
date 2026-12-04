const toggleSelector = '[data-demo-password-toggle]';

function togglePassword(button) {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    if (!field) {
        return;
    }

    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
}

jQuery(toggleSelector).removeAttr('hidden');
jQuery(document).on('click', toggleSelector, function () {
    togglePassword(this);
});

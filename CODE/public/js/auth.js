
document.querySelectorAll('.password-toggle').forEach(function (button) {

    button.addEventListener('click', function () {

        const targetId = button.dataset.passwordTarget;

        const passwordInput = document.getElementById(targetId);

        if (!passwordInput) {
            return;
        }

        if (passwordInput.type === 'password') {

            passwordInput.type = 'text';
            button.textContent = 'Ẩn';
            button.setAttribute('aria-label', 'Ẩn mật khẩu');
            button.setAttribute('aria-pressed', 'true');

        } else {

            passwordInput.type = 'password';
            button.textContent = 'Hiện';
            button.setAttribute('aria-label', 'Hiện mật khẩu');
            button.setAttribute('aria-pressed', 'false');

        }

    });

});

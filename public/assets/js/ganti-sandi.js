/* SmartFinder - skrip halaman ganti-sandi */
const newPwd = document.getElementById('newPwd');
        const confPwd = document.getElementById('confPwd');
        const msg = document.getElementById('matchMsg');

        function checkMatch() {
            if (!confPwd.value) { msg.textContent = ''; return; }
            if (newPwd.value === confPwd.value) {
                msg.textContent = '✓ Kata sandi cocok';
                msg.style.color = 'var(--green)';
            } else {
                msg.textContent = '✗ Kata sandi tidak cocok';
                msg.style.color = 'var(--red)';
            }
        }

        newPwd.addEventListener('input', checkMatch);
        confPwd.addEventListener('input', checkMatch);

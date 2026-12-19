/* SmartFinder - skrip halaman verifikasi-kode */
const boxes = document.querySelectorAll('.otp-box');

        boxes.forEach((box, i) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/, '');
                if (box.value && i < boxes.length - 1) boxes[i + 1].focus();
                syncHidden();
            });
            box.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !box.value && i > 0) {
                    boxes[i - 1].focus();
                }
                if (e.key === 'ArrowRight' && i < boxes.length - 1) boxes[i + 1].focus();
                if (e.key === 'ArrowLeft' && i > 0) boxes[i - 1].focus();
            });
            box.addEventListener('paste', e => {
                e.preventDefault();
                const text = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                text.split('').forEach((ch, j) => { if (boxes[j]) boxes[j].value = ch; });
                syncHidden();
                if (boxes[text.length]) boxes[text.length].focus();
            });
        });

        function syncHidden() {
            document.getElementById('otpHidden').value = [...boxes].map(b => b.value).join('');
        }

        document.getElementById('otpForm').addEventListener('submit', function (e) {
            syncHidden();
            const val = document.getElementById('otpHidden').value;
            if (val.length < 6) {
                e.preventDefault();
                alert('Masukkan seluruh 6 digit kode OTP.');
            }
        });

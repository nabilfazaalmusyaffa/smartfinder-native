/* SmartFinder - skrip halaman google-login */
func             toggleCustom() {
            const el = document.            lementById('customForm');
            el.style.display = el.style.d        isp        lay === 'none' ? 'block' :            ne';
       }

        function submitCustom() {
            con            ama = document.getElementById('inputNama').value.trim();
                     onst email = document.getElementById('inputEmail').value.trim();
                    if (!nama || !email) { alert('Nama dan em l harus             i.'); return; }
            document.getElementById('c            mNama').value = nama;
            document.getElementB        yId('mail').value = email;
            document.getElementById('customGoogleForm').submit();
        }

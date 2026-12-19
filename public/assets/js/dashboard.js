/* SmartFinder - skrip halaman layouts/dashboard */
document.addEventListener('DOMContentLoaded', function () {
            const menuBtn = document.querySelector('.mobile-menu-btn');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.mobile-overlay');

            if (menuBtn && sidebar && overlay) {
                menuBtn.addEventListener('click', () => {
                    sidebar.classList.add('mobile-open');
                    overlay.classList.add('active');
                });

                overlay.addEventListener('click', () => {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                });

                // Auto close when a link is clicked
                document.querySelectorAll('.sidebar-item').forEach(link => {
                    link.addEventListener('click', () => {
                        sidebar.classList.remove('mobile-open');
                        overlay.classList.remove('active');
                    });
                });
            }

            // Heartbeat
            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            if (csrfTokenMeta) {
                const token = csrfTokenMeta.getAttribute('content');
                setInterval(() => {
                    fetch('/user/heartbeat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    }).catch(err => console.error('Heartbeat failed', err));
                }, 15000); // 15 seconds as requested by user to be safe (15-30s)
            }
        });

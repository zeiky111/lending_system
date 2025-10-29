<?php
// Footer include for authenticated pages
?>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Lending System <?= date('Y') ?></div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="/lending_system/js/scripts.js"></script>
    <script>
        // Ensure sidebar aligns under the top navbar even if navbar height changes (e.g., due to search input)
        document.addEventListener('DOMContentLoaded', function() {
            try {
                var nav = document.querySelector('.sb-topnav');
                var sidenav = document.getElementById('layoutSidenav_nav');
                if (nav && sidenav) {
                    var h = nav.offsetHeight || 56;
                    // set body padding so content is pushed below navbar
                    document.body.style.paddingTop = h + 'px';
                    sidenav.style.top = h + 'px';
                    sidenav.style.height = 'calc(100vh - ' + h + 'px)';
                }
            } catch (e) {
                console.error('sidenav adjust error', e);
            }
        });
    </script>
</body>
</html>

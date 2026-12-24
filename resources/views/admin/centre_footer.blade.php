</body>
</html>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{ URL::asset('assets/js/admin.js') }}"></script>
<script>
    window.razorpayKey = @json(env('RAZORPAY_KEY'));
    window.donationLogo = @json(asset('assets/yes/finallogo.png'));
</script>
    <!-- Global Admin Scripts -->
    <script>
        $(document).ready(function () {
    $('.dataTable').DataTable();
});
        // Sidebar Toggle for Mobile & Tablet
        const openSidebarBtn = document.getElementById('openSidebarBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar(show) {
            if (!adminSidebar || !sidebarBackdrop) return;
            if (show) {
                adminSidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                adminSidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        if (openSidebarBtn) openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', () => toggleSidebar(false));

        // Generic Modal Open / Close helper
        function openAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

    </script>

</div>
    <!-- /#page-wrapper / admin-content -->

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery (if needed for legacy code) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Custom sidebar dropdown toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Get all collapse triggers in sidebar
            const collapseLinks = document.querySelectorAll('.admin-sidebar [data-bs-toggle="collapse"]');
            
            collapseLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get target collapse element
                    const targetId = this.getAttribute('data-bs-target');
                    const targetElement = document.querySelector(targetId);
                    
                    // Toggle the collapse
                    if (targetElement) {
                        const bsCollapse = new bootstrap.Collapse(targetElement, {
                            toggle: true
                        });
                    }
                    
                    // Rotate chevron icon
                    const chevron = this.querySelector('.bi-chevron-down');
                    if (chevron) {
                        chevron.style.transform = targetElement.classList.contains('show') ? 'rotate(0deg)' : 'rotate(180deg)';
                    }
                });
            });
        });
    </script>

</body>
</html>
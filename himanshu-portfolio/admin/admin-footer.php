    </main>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script to set Active class in Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const currentPath = window.location.pathname.split('/').pop();
            const links = {
                'dashboard.php': 'link-dashboard',
                'manage-hero.php': 'link-hero',
                'manage-about.php': 'link-about',
                'manage-skills.php': 'link-skills',
                'manage-projects.php': 'link-projects',
                'manage-resume.php': 'link-resume',
                'manage-messages.php': 'link-messages'
            };
            
            const activeLinkId = links[currentPath];
            if (activeLinkId) {
                const activeLink = document.getElementById(activeLinkId);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    </script>
</body>
</html>

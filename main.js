// assets/js/main.js
// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    // Add mobile menu button
    const navbar = document.querySelector('.top-navbar');
    if (navbar) {
        const menuBtn = document.createElement('button');
        menuBtn.className = 'mobile-menu-btn';
        menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
        menuBtn.style.cssText = `
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        `;
        
        navbar.querySelector('.greeting').prepend(menuBtn);
        
        menuBtn.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('open');
        });
        
        // Show mobile menu button on small screens
        if (window.innerWidth <= 768) {
            menuBtn.style.display = 'block';
        }
        
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 768) {
                menuBtn.style.display = 'block';
            } else {
                menuBtn.style.display = 'none';
                document.querySelector('.sidebar').classList.remove('open');
            }
        });
    }
});
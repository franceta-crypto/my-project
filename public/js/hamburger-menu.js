document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('hamburger-btn');
    const nav = document.getElementById('site-nav');

    // Aggiungi un evento di clic al bottone
    btn.addEventListener('click', function() {
        // Alterna la classe 'active' per il menu e il bottone
        nav.classList.toggle('active');
        btn.classList.toggle('active');
    });
});

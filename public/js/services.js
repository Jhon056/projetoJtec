document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toggle-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const info = link.nextElementSibling;
            if (info.style.display === 'block') {
                info.style.display = 'none';
                link.textContent = 'Saiba mais';
            } else {
                info.style.display = 'block';
                link.textContent = 'Fechar';
            }
        });
    });
});


// DOMContentLoaded garante que o script rode mesmo com o html já carregado
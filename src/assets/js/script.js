document.querySelectorAll('.delete-link').forEach(link => {
    link.addEventListener('click', (e) => {
        if (!confirm('Are you sure you want to delete this book?')) {
            e.preventDefault();
        }
    });
});

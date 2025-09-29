document.addEventListener('DOMContentLoaded', function () {
    console.log('Website pembelajaran siap digunakan!');
    const viewDetailButtons = document.querySelectorAll('.cta');
    viewDetailButtons.forEach(button => {
        button.addEventListener('click', function () {
            window.location.href = 'kursus.php';
        });
    });
});

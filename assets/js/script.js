// assets/js/script.js
document.addEventListener('DOMContentLoaded', function(){
    // slideshow
    const container = document.querySelector('.slide-images');
    if (container) {
        const imgs = Array.from(container.querySelectorAll('img'));
        let idx = 0;
        if (imgs.length) imgs[0].classList.add('active');
        const interval = parseInt(container.dataset.interval) || 5000;
        setInterval(() => {
            imgs[idx].classList.remove('active');
            idx = (idx + 1) % imgs.length;
            imgs[idx].classList.add('active');
        }, interval);
    }
});

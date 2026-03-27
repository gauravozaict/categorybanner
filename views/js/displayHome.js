document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.carouselbanner-wrapper').forEach(wrapper => {
        const slides = wrapper.querySelectorAll('.carouselbanner-slide');
        const prev = wrapper.querySelector('.prev-slide');
        const next = wrapper.querySelector('.next-slide');
        let index = 0;

        function showSlide(i) {
            if(i < 0) i = slides.length - 1;
            if(i >= slides.length) i = 0;
            wrapper.querySelector('.carouselbanner-slides').style.transform = `translateX(-${i * 100}%)`;
            index = i;
        }

        prev.addEventListener('click', () => showSlide(index - 1));
        next.addEventListener('click', () => showSlide(index + 1));

        // Auto slide every 5 seconds
        setInterval(() => showSlide(index + 1), 5000);
    });
});
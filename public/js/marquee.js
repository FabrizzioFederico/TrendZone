document.addEventListener('DOMContentLoaded', function () {
    const marqueeText = document.querySelector('.marquee-text');
    const textContent = marqueeText.textContent.trim();

    
    marqueeText.textContent = textContent + ' / ' + textContent + ' / ' + textContent;

    
    marqueeText.style.animationDuration = '50s';
});
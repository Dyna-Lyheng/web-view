

document.querySelector('.click-to-video').addEventListener('click', function () {
    const videoContainer = document.querySelector('.show-video');
    videoContainer.classList.remove('hidden');
    
    const iframe = document.getElementById('video-frame');
    iframe.src += "?autoplay=1";
});




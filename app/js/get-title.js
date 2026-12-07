// Load the YouTube IFrame Player API code asynchronously
var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

// This variable will hold the YouTube player instance
var player;

// This function is called by the YouTube API when it's ready
function onYouTubeIframeAPIReady() {
    player = new YT.Player('player', {
        height: '450',
        width: '800',
        videoId: '4X_3tTeSWkk', // Replace with your YouTube video ID
        events: {
            'onReady': onPlayerReady,
            'onStateChange': onPlayerStateChange
        }
    });
}

// Called when the player is ready
function onPlayerReady(event) {
    var videoTitle = event.target.getVideoData().title;
    document.getElementById("bottom-song-title").textContent = videoTitle;
    
    // Now that the video is ready, attempt scrolling
    scrollToVideo();
}


// Called when the player's state changes (optional)
function onPlayerStateChange(event) {
    // You can add additional event handling here if needed
}
function scrollToVideo() {
    const videoSection = document.getElementById('video-section');

    if (typeof player !== 'undefined' && player.getVideoData().video_id) {
        videoSection.scrollIntoView({
            behavior: 'smooth'
        });
    }
}

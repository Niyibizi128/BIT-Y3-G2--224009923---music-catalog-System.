 function searchSongs() {
    let input = document.getElementById("searchInput").value.toLowerCase().trim();

    let songs = document.querySelectorAll("#songs .song-card");

    songs.forEach(function(song) {
        let songDetails = song.textContent.toLowerCase();

        if (songDetails.includes(input)) {
            song.style.display = "block";
        } else {
            song.style.display = "none";
        }
    });
}

// Live search as the visitor types
document.getElementById("searchInput").addEventListener("input", searchSongs);
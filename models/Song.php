 <?php

require_once __DIR__ . '/../config/database.php';

class Song
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
public function getAllSongs()
{
    $sql = "SELECT songs.*, artists.name AS artist_name,
            COALESCE(review_stats.average_rating, 0) AS average_rating,
            COALESCE(review_stats.total_reviews, 0) AS total_reviews
            FROM songs
            INNER JOIN artists
            ON songs.artist_id = artists.artist_id
            LEFT JOIN (
                SELECT song_id,
                       AVG(rating) AS average_rating,
                       COUNT(*) AS total_reviews
                FROM song_reviews
                GROUP BY song_id
            ) AS review_stats
            ON songs.song_id = review_stats.song_id
            ORDER BY songs.uploaded_at DESC";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }
    
}

?>
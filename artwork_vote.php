<?php
require_once 'auth.php';
check_login();

$user_id = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artwork_id = (int)($_POST['artwork_id'] ?? 0);

    if ($artwork_id > 0) {
        $own_check = mysqli_query($conn, "SELECT id FROM artworks WHERE id = $artwork_id AND user_id = $user_id LIMIT 1");
        if (mysqli_num_rows($own_check) > 0) {
            header("Location: artwork_view.php?id=" . $artwork_id . "&vote_error=own");
            exit;
        }
        $check_v = mysqli_query($conn, "SELECT id FROM artwork_votes WHERE artwork_id = $artwork_id AND user_id = $user_id LIMIT 1");
        if (mysqli_num_rows($check_v) == 0) {
            if (mysqli_query($conn, "INSERT IGNORE INTO artwork_votes (artwork_id, user_id) VALUES ($artwork_id, $user_id)")) {
                mysqli_query($conn, "UPDATE artworks SET votes_count = votes_count + 1 WHERE id = $artwork_id");
                mysqli_query($conn, "UPDATE users SET points = points + 5 WHERE id = $user_id");
                mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($user_id, 'التصويت لصالح عمل فني في معرض المواهب', 'artwork', 'fa-heart')");
            }
        }
        header("Location: artwork_view.php?id=" . $artwork_id);
        exit;
    }
}

header("Location: artworks.php");
exit;

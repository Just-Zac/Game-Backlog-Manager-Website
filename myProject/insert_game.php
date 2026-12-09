<?php
session_start();

require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

if (isset($_POST['title'])) {

    $uid = $_SESSION['user_id'];

    $title = trim($_POST['title']);
    $release_date = $_POST['release_date'];
    $release_status = $_POST['release_status'];

    $platform_id = (int) $_POST['platform_id'];
    $genre_id = (int) $_POST['genre_id'];

    $cover_url = !empty($_POST['cover_url'])
        ? trim($_POST['cover_url'])
        : 'default_cover.png';

    
    mysqli_begin_transaction($conn);

    try {

       
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO games 
            (title, release_date, release_status, cover_url)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $title,
            $release_date,
            $release_status,
            $cover_url
        );

        mysqli_stmt_execute($stmt);

      
        $game_id = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);


      
         
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO game_platform (game_id, platform_id)
             VALUES (?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $game_id,
            $platform_id
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);


      
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO game_genre (game_id, genre_id)
             VALUES (?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $game_id,
            $genre_id
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);


        
        mysqli_commit($conn);

        logActivity(
            $conn,
            $uid,
            'game_add',
            "Added new game 🎮 <strong>" .
            htmlspecialchars($title) .
            "</strong> to the database."
        );

    } catch (mysqli_sql_exception $e) {

       
        mysqli_rollback($conn);

        die("Error adding game: " . $e->getMessage());
    }

    header("Location: home.php");
    exit();
}
?>

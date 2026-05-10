<link rel="stylesheet" href="style.css">
<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати ставку</a>
    <a href="view.php">📋 Переглянути ставки</a>
</div>
<?php

$conn = new mysqli("localhost", "root", "", "bookmaker_db");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM bets WHERE id=$id");

$row = $result->fetch_assoc();

if(isset($_POST['update'])) {

    $player = $_POST['player_name'];
    $event = $_POST['sport_event'];
    $team = $_POST['team'];

    $sql = "UPDATE bets 
            SET player_name='$player',
                sport_event='$event',
                team='$team'
            WHERE id=$id";

    if($conn->query($sql) === TRUE) {
        header("Location: view.php");
    }
}

?>

<h2>Редагування ставки</h2>

<form method="POST">

Ім'я:<br>
<input type="text" name="player_name"
value="<?= $row['player_name'] ?>"><br><br>

Подія:<br>
<input type="text" name="sport_event"
value="<?= $row['sport_event'] ?>"><br><br>

Команда:<br>
<input type="text" name="team"
value="<?= $row['team'] ?>"><br><br>

<input type="submit" name="update" value="Оновити">

</form>
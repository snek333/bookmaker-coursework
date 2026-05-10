<link rel="stylesheet" href="style.css">
<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати ставку</a>
    <a href="view.php">📋 Переглянути ставки</a>
</div>
<?php
$conn = new mysqli("localhost", "root", "", "bookmaker_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $player = $_POST['player_name'];
    $event = $_POST['sport_event'];
    $team = $_POST['team'];
    $coef = $_POST['coefficient'];
    $amount = $_POST['bet_amount'];
    $result = $_POST['result'];

    $sql = "INSERT INTO bets 
    (player_name, sport_event, team, coefficient, bet_amount, result)
    VALUES 
    ('$player', '$event', '$team', '$coef', '$amount', '$result')";

    if ($conn->query($sql) === TRUE) {
        echo "Ставку додано!";
    } else {
        echo "Помилка: " . $conn->error;
    }
}
?>

<h2>Додати ставку</h2>

<form method="POST">

    Ім'я гравця:<br>
    <input type="text" name="player_name"><br><br>

    Подія:<br>
    <input type="text" name="sport_event"><br><br>

    Команда:<br>
    <input type="text" name="team"><br><br>

    Коефіцієнт:<br>
    <input type="number" step="0.01" name="coefficient"><br><br>

    Сума ставки:<br>
    <input type="number" step="0.01" name="bet_amount"><br><br>

    Результат:<br>
    <input type="text" name="result"><br><br>

    <input type="submit" value="Додати">

</form>
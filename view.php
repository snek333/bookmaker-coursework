<link rel="stylesheet" href="style.css">
<div class="navbar">
    <a href="index.php">🏠 Головна</a>
    <a href="add.php">➕ Додати ставку</a>
    <a href="view.php">📋 Переглянути ставки</a>
</div>
<?php
$conn = new mysqli("localhost", "root", "", "bookmaker_db");

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

if(isset($_GET['search'])) {

    $search = $_GET['search'];

    $result = $conn->query("SELECT * FROM bets 
    WHERE player_name LIKE '%$search%'
    OR sport_event LIKE '%$search%'
    OR team LIKE '%$search%'");

} elseif(isset($_GET['sort'])) {
    $sort = $_GET['sort'];

    $result = $conn->query("SELECT * FROM bets ORDER BY coefficient $sort");

} else {

    $filter = $_GET['result_filter'] ?? '';

$sql = "SELECT * FROM bets";

if ($filter != '') {
    $sql .= " WHERE result='$filter'";
}

$result = $conn->query($sql);
}

$sumResult = $conn->query("SELECT SUM(bet_amount) AS total FROM bets");

$sum = $sumResult->fetch_assoc();

$maxBetResult = $conn->query("SELECT MAX(bet_amount) AS max_bet FROM bets");
$maxBet = $maxBetResult->fetch_assoc();

$topPlayerResult = $conn->query("SELECT player_name, SUM(bet_amount) AS total_bet 
FROM bets 
GROUP BY player_name 
ORDER BY total_bet DESC 
LIMIT 1");

$topPlayer = $topPlayerResult->fetch_assoc();

$winCountResult = $conn->query("SELECT COUNT(*) AS win_count FROM bets WHERE result='Win'");
$winCount = $winCountResult->fetch_assoc();

$lossCountResult = $conn->query("SELECT COUNT(*) AS loss_count FROM bets WHERE result='Loss'");
$lossCount = $lossCountResult->fetch_assoc();

?>

<h2>Ставки</h2>
<div class="hero">
    <h1>BetMaster Pro</h1>
    <p>Система обліку ставок букмекерської контори</p>
</div>
<h3>Загальна сума ставок: <?= $sum['total'] ?></h3>
<h3>💰 Найбільша ставка: <?= number_format($maxBet['max_bet'], 2) ?></h3>

<h3>🏆 Топ-гравець: <?= $topPlayer['player_name'] ?> — <?= number_format($topPlayer['total_bet'], 2) ?></h3>

<div class="chart">

    <h3>📊 Графік результатів</h3>

    <div class="bar win-bar"
    style="width: <?= $winCount['win_count'] * 40 ?>px;">

        Win: <?= $winCount['win_count'] ?>

    </div>

    <div class="bar loss-bar"
    style="width: <?= $lossCount['loss_count'] * 40 ?>px;">

        Loss: <?= $lossCount['loss_count'] ?>

    </div>

</div>
<h3>
Кількість виграшів:
<?php
$winResult = $conn->query("SELECT COUNT(*) AS wins FROM bets WHERE result='Win'");
$wins = $winResult->fetch_assoc();
echo $wins['wins'];
?>
</h3>
<div class="buttons">

    <a class="btn" href="view.php?sort=asc">Сортувати ↑</a>

    <a class="btn" href="view.php?sort=desc">Сортувати ↓</a>

    <a class="btn" href="add.php">Додати ставку</a>

</div>

<br><br>

<form method="GET">

<input type="text" name="search">

<select name="result_filter">
    <option value="">Усі</option>
    <option value="Win">Win</option>
    <option value="Loss">Loss</option>
</select>

<input type="submit" value="Пошук">

</form>
<br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Гравець</th>
        <th>Подія</th>
        <th>Команда</th>
        <th>Коефіцієнт</th>
        <th>Сума</th>
        <th>Результат</th>
        <th>Дія</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['player_name'] ?></td>
        <td><?= $row['sport_event'] ?></td>
        <td><?= $row['team'] ?></td>
        <td><?= $row['coefficient'] ?></td>
        <td><?= $row['bet_amount'] ?></td>
        <td>
<?php
if($row['result'] == 'Win') {
    echo "<span class='win'>WIN</span>";
} else {
    echo "<span class='loss'>LOSS</span>";
}
?>
</td>
<td>
    <a href="delete.php?id=<?= $row['id'] ?>">Видалити</a>
<br>
<a href="edit.php?id=<?= $row['id'] ?>">Редагувати</a>
</td>
    </tr>
    <?php endwhile; ?>
</table>
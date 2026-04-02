<?php
session_start();

// Ініціалізація/скидання гри
if (!isset($_SESSION['board']) || isset($_GET['reset'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['winner'] = null;
}

$board = &$_SESSION['board'];
$winner = &$_SESSION['winner'];

// Перевірка переможця
function check_winner($b) {
    $win_lines = [
        [0, 1, 2], [3, 4, 5], [6, 7, 8], // Рядки
        [0, 3, 6], [1, 4, 7], [2, 5, 8], // Стовпці
        [0, 4, 8], [2, 4, 6]             // Діагоналі
    ];
    
    foreach ($win_lines as $line) {
        if ($b[$line[0]] !== '' && $b[$line[0]] === $b[$line[1]] && $b[$line[1]] === $b[$line[2]]) {
            return $b[$line[0]];
        }
    }
    // Перевірка на нічию
    if (!in_array('', $b)) return 'Draw';
    
    return null;
}

// Обробка ходу ігрока
if (isset($_GET['move']) && $winner === null) {
    $move = (int)$_GET['move'];
    
    // Якщо клітина порожня
    if (isset($board[$move]) && $board[$move] === '') {
        $board[$move] = 'X'; // Хід ігрока
        $winner = check_winner($board);

        // Хід бота, якщо гра не закінчилася
        if ($winner === null) {
            $empty_cells = array_keys($board, '');
            if (!empty($empty_cells)) {
                // Вибір випадкової порожньої клітинки
                $bot_move = $empty_cells[array_rand($empty_cells)];
                $board[$bot_move] = 'O';
                $winner = check_winner($board);
            }
        }
    }
    
    // Перенаправлення для очищення URL-параметрів
    $base_url = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: " . $base_url);
    exit;
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tic-tac-toe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="status">
        <?php
            if ($winner === 'X') {
                echo "<span class='win'>You won!</span>";
            } elseif ($winner === 'O') {
                echo "<span class='loss'>Bot won!</span>";
            } elseif ($winner === 'Draw') {
                echo "It's a draw!";
            } else {
                echo "Your move (X's turn)";
            }
        ?>
    </div>

    <table>
        <?php for ($row = 0; $row < 3; $row++): ?>
            <tr>
                <?php for ($col = 0; $col < 3; $col++): 
                    $index = $row * 3 + $col;
                    $value = $board[$index];
                    $class = $value !== '' ? "cell-$value" : "";
                ?>
                    <td class="<?= $class ?>">
                        <?php if ($value === '' && $winner === null): ?>
                            <a href="?move=<?= $index ?>">.</a>
                        <?php else: ?>
                            <?= $value ?>
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

    <a href="?reset=1" class="btn-reset">Start again</a>

</body>
</html>
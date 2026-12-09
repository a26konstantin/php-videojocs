<?php

// Connectem amb MySQL
require "db.php";

// Consultem tots els videojocs
$sql = "SELECT * FROM games ORDER BY id DESC";

$stmt = $pdo->query($sql);

// Recuperem els resultats en un array
$games = $stmt->fetchAll();

require "header.php";

?>

<h1>La meva col·lecció de videojocs</h1>

<?php if (count($games) === 0): ?>

    <p>Encara no has afegit cap videojoc.</p>

<?php else: ?>

    <?php foreach ($games as $game): ?>

        <article class="game">

            <h2>
                <?= htmlspecialchars($game["title"]) ?>
            </h2>

            <p>
                <strong>Gènere:</strong>
                <?= htmlspecialchars($game["genre"]) ?>
            </p>

            <p>
                <strong>Estat:</strong>
                <?= htmlspecialchars($game["status"]) ?>
            </p>

            <p>
                <?= nl2br(htmlspecialchars($game["description"])) ?>
            </p>

            <small>
                Afegit el: <?= $game["created_at"] ?>
            </small>

        </article>

    <?php endforeach; ?>

<?php endif; ?>

<?php include "footer.php"; ?>
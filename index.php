<?php
require 'config/db.php';

$page_title = "Accueil";

$stmt = $pdo->query("
    SELECT t.*, 
           m.home_team, m.away_team, m.stadium, m.city, m.match_date
    FROM trips t
    JOIN matches m ON m.id = t.match_id
    WHERE t.status = 'open'
    ORDER BY m.match_date
    LIMIT 6
");

$trips = $stmt->fetchAll();

require 'includes/header.php';
?>

<<section class="hero-v2" style="background-image: linear-gradient(90deg, rgba(0,0,0,.55), rgba(0,0,0,.20)), url('/MatchTrip_MorocoV2/assets/images/savanna.jpg') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important;">
    <div class="hero-content-V2">
        <span class="hero-badge">⚽ Déplacements sportifs au Maroc</span>

        <h1>
            Va au match.<br>
            <span>Nous gérons le trajet.</span>
        </h1>

        <p>
            Réserve facilement ton déplacement entre les villes marocaines
            pour assister aux grands matchs.
        </p>

        <div class="hero-actions">
            <a class="btn" href="trips.php">Voir les voyages</a>
            <a class="btn secondary" href="track.php">Suivre ma réservation</a>
        </div>
    </div>
</section>

<section class="section">
    <h2>Prochains déplacements</h2>

    <div class="grid">

        <?php foreach ($trips as $t): ?>

            <div class="card trip">

                <div class="match">
                    ⚽ <?= htmlspecialchars($t['home_team']) ?>
                    —
                    <?= htmlspecialchars($t['away_team']) ?>
                </div>

                <div class="route">
                    📍 <?= htmlspecialchars($t['departure_city']) ?>
                    →
                    <?= htmlspecialchars($t['arrival_city']) ?>
                </div>

                <p class="muted">
                    🏟️ <?= htmlspecialchars($t['stadium']) ?><br>

                    🗓️ <?= date(
                        'd/m/Y H:i',
                        strtotime($t['departure_time'])
                    ) ?>
                </p>

                <div class="price">
                    <?= number_format($t['price'], 2) ?> DH
                </div>

                <br>

                <a class="btn" href="book.php?id=<?= $t['id'] ?>">
                    Réserver
                </a>

            </div>

        <?php endforeach; ?>

    </div>
</section>

<?php
require 'includes/footer.php';
?>
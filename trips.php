<?php
require 'config/db.php';

$page_title = "Voyages";

$trips = $pdo->query("
    SELECT
        t.*,
        m.home_team,
        m.away_team,
        m.stadium,
        m.city,
        m.match_date
    FROM trips t
    JOIN matches m ON m.id = t.match_id
    ORDER BY m.match_date
")->fetchAll();

require 'includes/header.php';
?>

<section class="section trips-page">

    <div class="trips-heading">

        <div>
            <span class="mini-title">MATCHTRIP MOROCCO</span>

            <h1>
                Tous les <span>déplacements</span>
            </h1>

            <p>
                Choisis ton trajet, réserve ta place
                et rejoins le stade avec nous.
            </p>
        </div>

        <div class="trip-count">
            <?= count($trips) ?>
            <small>voyages disponibles</small>
        </div>

    </div>


    <?php if (count($trips) > 0): ?>

        <div class="trips-grid-v2">

            <?php foreach ($trips as $t): ?>

                <article class="trip-card-v2">

                    <!-- TOP -->

                    <div class="trip-top">

                        <span class="match-label">
                            ⚽ MATCH
                        </span>

                        <span class="bus-number">
                            🚌 <?= htmlspecialchars($t['bus_number']) ?>
                        </span>

                    </div>


                    <!-- MATCH -->

                    <div class="teams">

                        <div class="team">

                            <div class="team-icon">
                                ⚽
                            </div>

                            <strong>
                                <?= htmlspecialchars($t['home_team']) ?>
                            </strong>

                        </div>


                        <div class="vs">
                            VS
                        </div>


                        <div class="team">

                            <div class="team-icon">
                                ⚽
                            </div>

                            <strong>
                                <?= htmlspecialchars($t['away_team']) ?>
                            </strong>

                        </div>

                    </div>


                    <!-- ROUTE -->

                    <div class="route-box">

                        <span>
                            📍 ITINÉRAIRE
                        </span>

                        <strong>
                            <?= htmlspecialchars($t['departure_city']) ?>

                            <b>→</b>

                            <?= htmlspecialchars($t['arrival_city']) ?>
                        </strong>

                    </div>


                    <!-- INFO -->

                    <div class="trip-info">

                        <div>

                            <span>
                                🗓️ Départ
                            </span>

                            <strong>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($t['departure_time'])
                                ) ?>
                            </strong>

                        </div>


                        <div>

                            <span>
                                🏟️ Stade
                            </span>

                            <strong>
                                <?= htmlspecialchars($t['stadium']) ?>
                            </strong>

                        </div>


                        <div>

                            <span>
                                💺 Places restantes
                            </span>

                            <strong>
                                <?= htmlspecialchars($t['seats_available']) ?>
                            </strong>

                        </div>

                    </div>


                    <!-- BOTTOM -->

                    <div class="trip-bottom">

                        <div>

                            <small>
                                À partir de
                            </small>

                            <strong class="price-v2">
                                <?= number_format(
                                    $t['price'],
                                    2
                                ) ?>

                                <span>
                                    DH
                                </span>
                            </strong>

                        </div>


                        <?php if (
                            $t['status'] === 'open'
                            && $t['seats_available'] > 0
                        ): ?>

                            <a
                                class="reserve-btn"
                                href="/MatchTrip_MorocoV2/book.php?id=<?= $t['id'] ?>"
                            >
                                Réserver →
                            </a>

                        <?php else: ?>

                            <span class="status">
                                Indisponible
                            </span>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-trips">

            <div>
                🚌
            </div>

            <h2>
                Aucun voyage disponible
            </h2>

            <p>
                De nouveaux déplacements seront ajoutés prochainement.
            </p>

        </div>

    <?php endif; ?>

</section>


<?php
require 'includes/footer.php';
?>

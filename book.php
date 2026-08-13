<?php
require 'includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare("
    SELECT
        t.*,
        m.home_team,
        m.away_team,
        m.stadium,
        m.match_date
    FROM trips t
    JOIN matches m ON m.id = t.match_id
    WHERE t.id = ?
");

$st->execute([$id]);
$t = $st->fetch();

if (!$t) {
    die("Voyage introuvable.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $seats = max(1, (int)$_POST['seats']);

    if ($seats > $t['seats_available']) {

        $error = "Pas assez de places disponibles.";

    } else {

        $code =
            'MT-' .
            date('Ymd') .
            '-' .
            strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        $total = $seats * $t['price'];

        $st = $pdo->prepare("
            INSERT INTO bookings
            (
                booking_code,
                user_id,
                trip_id,
                seats,
                passenger_name,
                passenger_phone,
                total_price
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $st->execute([
            $code,
            $_SESSION['user']['id'],
            $id,
            $seats,
            $_POST['passenger_name'],
            $_POST['passenger_phone'],
            $total
        ]);

        $pdo->prepare("
            UPDATE trips
            SET seats_available = seats_available - ?
            WHERE id = ?
        ")->execute([
            $seats,
            $id
        ]);

        header(
            "Location: confirmation.php?code=" .
            urlencode($code)
        );

        exit;
    }
}

$page_title = "Réserver";

require 'includes/header.php';
?>


<section class="booking-page">

    <div class="booking-container">


        <!-- LEFT : TRIP -->

        <div class="booking-trip">

            <span class="mini-title">
                MATCHTRIP MOROCCO
            </span>

            <h1>
                Réserver votre
                <span>voyage</span>
            </h1>

            <p class="booking-intro">
                Réserve ta place et rejoins le stade
                avec MatchTrip.
            </p>


            <div class="booking-match">

                <div class="booking-team">

                    <div class="booking-team-icon">
                        ⚽
                    </div>

                    <strong>
                        <?= htmlspecialchars($t['home_team']) ?>
                    </strong>

                </div>


                <div class="booking-vs">
                    VS
                </div>


                <div class="booking-team">

                    <div class="booking-team-icon">
                        ⚽
                    </div>

                    <strong>
                        <?= htmlspecialchars($t['away_team']) ?>
                    </strong>

                </div>

            </div>


            <div class="booking-route">

                <div>
                    <small>
                        DÉPART
                    </small>

                    <strong>
                        📍 <?= htmlspecialchars($t['departure_city']) ?>
                    </strong>
                </div>

                <div class="route-arrow">
                    →
                </div>

                <div>
                    <small>
                        ARRIVÉE
                    </small>

                    <strong>
                        📍 <?= htmlspecialchars($t['arrival_city']) ?>
                    </strong>
                </div>

            </div>


            <div class="booking-details">

                <div>
                    <span>🗓️ Départ</span>

                    <strong>
                        <?= date(
                            'd/m/Y H:i',
                            strtotime($t['departure_time'])
                        ) ?>
                    </strong>
                </div>

                <div>
                    <span>🏟️ Stade</span>

                    <strong>
                        <?= htmlspecialchars($t['stadium']) ?>
                    </strong>
                </div>

                <div>
                    <span>🚌 Bus</span>

                    <strong>
                        <?= htmlspecialchars($t['bus_number']) ?>
                    </strong>
                </div>

                <div>
                    <span>💺 Places restantes</span>

                    <strong class="available">
                        <?= htmlspecialchars($t['seats_available']) ?>
                    </strong>
                </div>

            </div>

        </div>


        <!-- RIGHT : FORM -->

        <div class="booking-form-card">

            <span class="mini-title">
                RÉSERVATION
            </span>

            <h2>
                Tes informations
            </h2>

            <p class="booking-muted">
                Remplis les informations du passager.
            </p>


            <?php if ($error): ?>

                <div class="alert">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <form method="post">


                <div class="form-group">

                    <label>
                        Nom du passager
                    </label>

                    <input
                        type="text"
                        name="passenger_name"
                        value="<?= htmlspecialchars(
                            $_SESSION['user']['name']
                        ) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Téléphone
                    </label>

                    <input
                        type="tel"
                        name="passenger_phone"
                        value="<?= htmlspecialchars(
                            $_SESSION['user']['phone'] ?? ''
                        ) ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Nombre de places
                    </label>

                    <input
                        type="number"
                        name="seats"
                        min="1"
                        max="<?= $t['seats_available'] ?>"
                        value="1"
                        required
                    >

                </div>


                <div class="booking-price">

                    <span>
                        Prix par place
                    </span>

                    <strong>
                        <?= number_format(
                            $t['price'],
                            2
                        ) ?>
                        DH
                    </strong>

                </div>


                <button
                    type="submit"
                    class="btn booking-submit"
                >
                    🎫 Confirmer la réservation
                </button>

            </form>


            <div class="booking-security">
                🔒 Tes informations sont protégées.
            </div>

        </div>

    </div>

</section>


<?php
require 'includes/footer.php';
?>


<?php

require_once "functions.php";

$error = "";

try {

    $bookings = getBookings();

} catch (RuntimeException $exception) {

    $bookings = [];

    $error = "Unable to load bookings.";
}

$totalBookings = count($bookings);

$upcomingBookings = 0;
$pastBookings = 0;

$now = new DateTimeImmutable(
    "now",
    new DateTimeZone(APP_TIMEZONE)
);

foreach ($bookings as $booking) {

    $appointment = toKabulTime(
        $booking["appointment_utc"]
    );

    if ($appointment > $now) {

        $upcomingBookings++;

    } else {

        $pastBookings++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Scheduled Appointments</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container wide">

    <header>

        <span class="tag">
            APPOINTMENT MANAGEMENT
        </span>

        <h1>Scheduled Appointments</h1>

        <p>View all registered appointments</p>

        <div class="timezone">
            Asia/Kabul | UTC<?= e($now->format("P")) ?>
        </div>

    </header>

    <nav>

        <a href="index.php">
            Book Appointment
        </a>

        <a href="bookings.php" class="active">
            View Bookings
        </a>

    </nav>

    <main>

        <?php if ($error !== ""): ?>

            <div class="error-box">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <div class="stats">

            <div class="stat-card">

                <p>Total Bookings</p>

                <h2><?= $totalBookings ?></h2>

            </div>

            <div class="stat-card">

                <p>Upcoming Appointments</p>

                <h2 class="green">
                    <?= $upcomingBookings ?>
                </h2>

            </div>

            <div class="stat-card">

                <p>Past Appointments</p>

                <h2 class="orange">
                    <?= $pastBookings ?>
                </h2>

            </div>

        </div>

        <h2>Appointment Records</h2>

        <p class="description">
            Appointments are displayed in chronological order.
        </p>

        <?php if (empty($bookings)): ?>

            <div class="empty-state">

                <h3>No appointments found</h3>

                <p>
                    Book your first appointment to get started.
                </p>

                <a href="index.php" class="button">
                    Book Appointment
                </a>

            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Full Name</th>

                            <th>Email</th>

                            <th>Appointment</th>

                            <th>Days Until</th>

                            <th>Time Remaining</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach (
                            $bookings as $index => $booking
                        ): ?>

                            <?php

                            $appointment = toKabulTime(
                                $booking["appointment_utc"]
                            );

                            $isUpcoming =
                                isFutureDate($appointment);

                            ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= e($booking["name"]) ?>
                                </td>

                                <td>
                                    <?= e($booking["email"]) ?>
                                </td>

                                <td>
                                    <?= e(
                                        formatAppointment(
                                            $appointment
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <?= daysUntil($appointment) ?>
                                </td>

                                <td>
                                    <?= e(
                                        timeRemaining(
                                            $appointment
                                        )
                                    ) ?>
                                </td>

                                <td>

                                    <?php if ($isUpcoming): ?>

                                        <span class="status upcoming">
                                            Upcoming
                                        </span>

                                    <?php else: ?>

                                        <span class="status past">
                                            Past
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

        <p class="refresh-note">

            Refresh this page to update the remaining time.

        </p>

    </main>

    <footer>

        Web Development II | Lecture 05 | PHP Mini Project

    </footer>

</div>

</body>

</html>


<?php

date_default_timezone_set("Asia/Kabul");

define("APP_TIMEZONE", "Asia/Kabul");

define(
    "STORAGE_DIR",
    dirname(__DIR__, 2) . "/appointment-storage"
);

define("BOOKING_FILE", STORAGE_DIR . "/bookings.txt");


function initializeStorage() {

    if (!is_dir(STORAGE_DIR)) {

        if (!mkdir(STORAGE_DIR, 0750, true)
            && !is_dir(STORAGE_DIR)) {

            throw new RuntimeException(
                "Unable to create storage directory."
            );
        }
    }
}


function e($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}


function input($key) {

    $value = $_POST[$key] ?? "";

    return is_string($value)
        ? trim($value)
        : "";
}


function parseAppointment(
    $date,
    $time,
    $timezone
): ?DateTimeImmutable {

    $zone = new DateTimeZone($timezone);

    $value = $date . " " . $time;

    $appointment = DateTimeImmutable::createFromFormat(
        "!Y-m-d H:i",
        $value,
        $zone
    );

    $errors = DateTimeImmutable::getLastErrors();

    if ($appointment === false) {
        return null;
    }

    if ($errors !== false &&
        ($errors["warning_count"] > 0 ||
         $errors["error_count"] > 0)) {

        return null;
    }

    if ($appointment->format("Y-m-d H:i") !== $value) {
        return null;
    }

    return $appointment;
}


function isFutureDate(
    DateTimeInterface $date
): bool {

    $now = new DateTimeImmutable(
        "now",
        new DateTimeZone(APP_TIMEZONE)
    );

    return $date > $now;
}

// Format appointment for users
function formatAppointment(
    DateTimeInterface $date
): string {

    return $date->format("l, F j, Y - h:i A");
}


function daysUntil(
    DateTimeInterface $date
): int {

    $seconds = $date->getTimestamp() - time();

    return intdiv(max(0, $seconds), 86400);
}

// Calculate detailed remaining time
function timeRemaining(
    DateTimeInterface $date
): string {

    $seconds = $date->getTimestamp() - time();

    if ($seconds <= 0) {
        return "Appointment time has passed";
    }

    $days = intdiv($seconds, 86400);

    $hours = intdiv($seconds % 86400, 3600);

    $minutes = intdiv($seconds % 3600, 60);

    return $days . " days, "
         . $hours . " hours, "
         . $minutes . " minutes";
}

// Validate booking information
function validateBooking(
    $name,
    $email,
    $date,
    $time
): array {

    $errors = [];

    if ($name === "") {
        $errors[] = "Full name is required.";
    }

    if ($email === "") {

        $errors[] = "Email is required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = "Please enter a valid email address.";
    }

    if ($date === "") {
        $errors[] = "Appointment date is required.";
    }

    if ($time === "") {
        $errors[] = "Appointment time is required.";
    }

    if ($date !== "" && $time !== "") {

        $appointment = parseAppointment(
            $date,
            $time,
            APP_TIMEZONE
        );

        if ($appointment === null) {

            $errors[] = "Invalid appointment date or time.";

        } elseif (!isFutureDate($appointment)) {

            $errors[] = "Appointment must be in the future.";
        }
    }

    return $errors;
}


function saveBooking($booking): bool {

    initializeStorage();

    $line = json_encode(
        $booking,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($line === false) {
        return false;
    }

    $line .= PHP_EOL;

    return file_put_contents(
        BOOKING_FILE,
        $line,
        FILE_APPEND | LOCK_EX
    ) === strlen($line);
}

// Read and sort bookings
function getBookings(): array {

    if (!file_exists(BOOKING_FILE)) {
        return [];
    }

    $handle = fopen(BOOKING_FILE, "r");

    if ($handle === false) {
        throw new RuntimeException(
            "Unable to read booking file."
        );
    }

    if (!flock($handle, LOCK_SH)) {

        fclose($handle);

        throw new RuntimeException(
            "Unable to lock booking file."
        );
    }

    $bookings = [];

    while (($line = fgets($handle)) !== false) {

        $booking = json_decode($line, true);

        if (is_array($booking) &&
            isset(
                $booking["id"],
                $booking["name"],
                $booking["email"],
                $booking["appointment_utc"],
                $booking["created_at_utc"]
            )) {

            $bookings[] = $booking;
        }
    }

    flock($handle, LOCK_UN);

    fclose($handle);


    usort($bookings, function ($a, $b) {

        return strcmp(
            $a["appointment_utc"],
            $b["appointment_utc"]
        );
    });

    return $bookings;
}

// Convert stored UTC date to Kabul time
function toKabulTime(
    string $utcDate
): DateTimeImmutable {

    $date = new DateTimeImmutable(
        $utcDate,
        new DateTimeZone("UTC")
    );

    return $date->setTimezone(
        new DateTimeZone(APP_TIMEZONE)
    );
}

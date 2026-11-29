
# Appointment Booking System

## Web Development II - Lecture 05 Mini Project

A PHP-based appointment booking system that demonstrates
date, time, and time-zone management in web applications.

## Project Description

The system allows users to schedule appointments by
providing their full name, email address, appointment
date, and appointment time.

The application validates user input, rejects past
appointments, calculates remaining time, and stores
booking records in a text file.

All appointments are entered and displayed using
the Asia/Kabul time zone and stored in UTC.

## Features

- Appointment booking form
- Required-field validation
- Email validation
- Strict date and time parsing
- Asia/Kabul time-zone management
- UTC date and time storage
- Past appointment rejection
- Remaining days calculation
- Remaining hours and minutes calculation
- Text-file storage
- Chronological appointment sorting
- Human-readable date formatting
- Upcoming and past appointment status
- Booking statistics
- Reusable PHP functions
- Safe HTML output
- CSRF token validation
- Responsive user interface

## Technologies Used

- PHP 8
- HTML5
- CSS3
- XAMPP
- Apache
- DateTimeImmutable
- DateTimeZone
- PHP File Handling
- JSON Lines

## Project Structure

    appointment-booking-system/
        index.php
        functions.php
        bookings.php
        style.css
        README.md
        .gitignore

## Storage Structure

    appointment-storage/
        bookings.txt

The storage directory is automatically created
outside the htdocs directory.

## How to Run

1. Install XAMPP.
2. Copy the project folder directly into htdocs.
3. Start Apache.
4. Open the following URL:

   http://localhost/appointment-booking-system/

5. Enter fictional user information.
6. Select a future appointment date and time.
7. Submit the booking.
8. Open the View Bookings page.

## Main Functions

- parseAppointment()
- isFutureDate()
- formatAppointment()
- daysUntil()
- saveBooking()
- validateBooking()
- timeRemaining()
- getBookings()
- toKabulTime()

## Learning Objectives

- Understanding date and time management
- Working with PHP DateTimeImmutable
- Using named time zones
- Converting local time to UTC
- Validating date and time input
- Comparing dates
- Calculating remaining time
- Sorting appointments chronologically
- Reading and writing text files
- Creating reusable PHP functions

## Course Information

Course: Web Development II

Lecture: 05

Topic: Date, Time & Time Zone Management in PHP

Instructor: Assistant Professor Roheed Khaliqyar

## Limitations

This project is intended for local educational use.

Authentication, authorization, appointment conflict
prevention, cancellation, and email notifications
are not implemented.

Do not publish real booking records or personal
information to GitHub.

## Author

Developed as an academic mini project.

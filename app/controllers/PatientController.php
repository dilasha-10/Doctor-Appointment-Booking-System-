<?php

require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

// /categories
function categories_page($blade) {
    $categories = get_all_categories();
    $doctors    = get_all_doctors();

    render($blade, 'pages.categories', [
        'categories' => $categories,
        'doctors'    => $doctors,
        'selected'   => $_GET['category'] ?? 'all',
        'search'     => $_GET['search']   ?? '',
    ]);
}

// /dashboard
function dashboard_page($blade) {
    session_start();

    // Auth guard — uncomment when auth is live
    // if (empty($_SESSION['user_id'])) { redirect('/login'); }

    $patient_id   = $_SESSION['user_id']   ?? 1;   // fallback id=1 for dev
    $patient_name = $_SESSION['user_name'] ?? 'Patient';

    $upcoming = get_upcoming_appointments($patient_id);
    $past     = get_past_appointments($patient_id);
    $stats    = get_appointment_stats($patient_id);

    render($blade, 'pages.dashboard', [
        'patient_name' => $patient_name,
        'upcoming'     => $upcoming,
        'past'         => $past,
        'stats'        => $stats,
    ]);
}

//  /booking/confirm
function booking_confirm_page($blade) {
    session_start();

    $appointment = $_SESSION['booking_confirmation'] ?? [
        'reference_number' => 'DBK-STUB-001',
        'doctor_name'      => 'Dr. Sarah Lim',
        'specialty'        => 'General Physician',
        'date'             => '2025-03-25',
        'time'             => '10:00 AM',
        'fee'              => '50.00',
        'status'           => 'Pending',
    ];

    render($blade, 'pages.booking-confirm', [
        'appointment' => $appointment,
    ]);
}

//  GET /api/categories
function api_get_categories() {
    $categories = get_all_categories();
    json_response(['success' => true, 'data' => $categories]);
}

//  GET /api/doctors
function api_get_doctors() {
    $category = $_GET['category'] ?? null;
    $search   = $_GET['search']   ?? null;
    $doctors  = get_filtered_doctors($category, $search);
    json_response(['success' => true, 'data' => $doctors]);
}

//  POST /api/appointments/:id/reschedule  (Week 2)
function api_reschedule_appointment($id) {}

//  PATCH /api/appointments/:id/cancel  (Week 2)
function api_cancel_appointment($id) {}

//  POST /api/appointments  (Dev 2 owns core logic)
function api_book_appointment() {}
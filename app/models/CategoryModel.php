<?php

function get_all_categories() {
    return [
        ['id' => 1, 'name' => 'General Physician',  'icon' => 'fa-stethoscope'],
        ['id' => 2, 'name' => 'Cardiologist',        'icon' => 'fa-heart-pulse'],
        ['id' => 3, 'name' => 'Dermatologist',       'icon' => 'fa-hand-dots'],
        ['id' => 4, 'name' => 'Neurologist',         'icon' => 'fa-brain'],
        ['id' => 5, 'name' => 'Pediatrician',        'icon' => 'fa-baby'],
        ['id' => 6, 'name' => 'Orthopedic',          'icon' => 'fa-bone'],
        ['id' => 7, 'name' => 'Psychiatrist',        'icon' => 'fa-head-side-brain'],
        ['id' => 8, 'name' => 'Ophthalmologist',     'icon' => 'fa-eye'],
    ];
}

function get_all_doctors() {
    return [
        ['id' => 1, 'name' => 'Dr. Sarah Lim',      'category' => 'General Physician', 'rating' => 4.8, 'fee' => 50,  'available' => true],
        ['id' => 2, 'name' => 'Dr. James Okoro',    'category' => 'Cardiologist',       'rating' => 4.9, 'fee' => 120, 'available' => true],
        ['id' => 3, 'name' => 'Dr. Priya Nair',     'category' => 'Dermatologist',      'rating' => 4.7, 'fee' => 80,  'available' => false],
        ['id' => 4, 'name' => 'Dr. Ahmed Hassan',   'category' => 'Neurologist',        'rating' => 4.6, 'fee' => 110, 'available' => true],
        ['id' => 5, 'name' => 'Dr. Emily Chen',     'category' => 'Pediatrician',       'rating' => 4.9, 'fee' => 70,  'available' => true],
        ['id' => 6, 'name' => 'Dr. Mark Rivera',    'category' => 'Orthopedic',         'rating' => 4.5, 'fee' => 100, 'available' => true],
        ['id' => 7, 'name' => 'Dr. Aisha Kamara',   'category' => 'Psychiatrist',       'rating' => 4.8, 'fee' => 90,  'available' => false],
        ['id' => 8, 'name' => 'Dr. Tom Nguyen',     'category' => 'Ophthalmologist',    'rating' => 4.7, 'fee' => 85,  'available' => true],
    ];
}

function get_filtered_doctors($category = null, $search = null) {
    $doctors = get_all_doctors();

    if ($category && $category !== 'all') {
        $doctors = array_filter($doctors, fn($d) =>
            strtolower($d['category']) === strtolower($category)
        );
    }

    if ($search) {
        $doctors = array_filter($doctors, fn($d) =>
            stripos($d['name'], $search) !== false ||
            stripos($d['category'], $search) !== false
        );
    }

    return array_values($doctors);
}
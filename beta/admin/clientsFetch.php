<?php
require_once __DIR__ . '/auth.php';
require_admin_api();

$response = [];
foreach (db_all('SELECT id, first_name, last_name, email, phone, address FROM clients ORDER BY id DESC') as $row) {
    $response[] = [
        'clientID' => $row['id'],
        'clientFirstName' => $row['first_name'],
        'clientLastName' => $row['last_name'],
        'clientEmail' => $row['email'],
        'clientPhone' => $row['phone'],
        'clientAddress' => $row['address'],
    ];
}
json_response(['response' => $response]);

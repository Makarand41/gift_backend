<?php
// utils/response.php

function jsonResponse($status, $message, $data = null)
{
    header("Content-Type: application/json");

    $response = [
        "status" => $status,
        "message" => $message
    ];

    if ($data !== null) {
        $response["data"] = $data;
    }

    echo json_encode($response);
    exit;
}

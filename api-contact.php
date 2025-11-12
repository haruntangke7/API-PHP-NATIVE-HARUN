<?php
$api_contract = [
    [
        "endpoint" => "/api/v1/health",
        "method" => "GET",
        "description" => "Mengambil daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1" ],
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "description" => "Autentikasi user menggunakan email dan password",
        "request_body" => [
            "email" => "string",
            "password" => "string"
        ],
        "response" => [
            "status" => "success",
            "token" => "string"
        ],
        "status_code" => 200,
        "version" => "v1" ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "description" => "Mengambil daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"], 
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"],
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1" ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "DELETE",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1" ],
    [
        "endpoint" => "/api/v1/version",
        "method" => "DELETE",
        "description" => "Menghapus daftar seluruh user yang terdaftar",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"
  ],
];

header('Content-Type: application/json');
echo json_encode($api_contract, JSON_PRETTY_PRINT);
?>
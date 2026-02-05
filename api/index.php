<?php
include_once __DIR__ . '/middlewares/jsonMiddleware.php';
include_once __DIR__ . '/controllers/patientController.php';

$method = $_SERVER['REQUEST_METHOD'];

$controller = new PatientController($pdo);
// Normalize URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = rtrim($uri, '/');

// Strip project base path
$basePath = '/patient-api';
if (str_starts_with($url, $basePath)) {
    $url = substr($url, strlen($basePath));
}

// ---------------- ROUTES ----------------

// GET /api/patients
if ($method === 'GET' && $url === '/api/patients') {
    $controller->getPatients();
    exit;
}

// GET /api/patients/{id}
if ($method === 'GET' && preg_match('#^/api/patients/(\d+)$#', $url, $matches)) {
    $controller->getPatientById((int)$matches[1]);
    exit;
}

// POST /api/patients
if ($method === 'POST' && $url === '/api/patients') {
    $data = json_decode(file_get_contents('php://input'), true);
    $controller->createPatient($data);
    exit;
}

// PUT /api/patients/{id}
if ($method === 'PUT' && preg_match('#^/api/patients/(\d+)$#', $url, $matches)) {
    $data = json_decode(file_get_contents('php://input'), true);
    $controller->updatePatient((int)$matches[1], $data);
    exit;
}

// DELETE /api/patients/{id}
if ($method === 'DELETE' && preg_match('#^/api/patients/(\d+)$#', $url, $matches)) {
    $controller->deletePatient((int)$matches[1]);
    exit;
}

// DELETE /api/patients
if ($method === 'DELETE' && $url === '/api/patients') {
    $controller->deleteAllPatients();
    exit;
}

// -------------- FALLBACK --------------
errorResponse('Endpoint not found', 404);

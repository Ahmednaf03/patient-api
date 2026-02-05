<?php
include_once 'models/patient.php';
include_once 'helpers/response.php';

class PatientController
{
    private Patient $patientModel;

    public function __construct(PDO $pdo)
    {
        $this->patientModel = new Patient($pdo);
    }

    public function getPatients()
    {
        $users = $this->patientModel->getAll();

        if ($users === false) {
            errorResponse('Database error', 500);
            return;
        }

        successResponse($users, 'Patients retrieved successfully', 200);
        exit;
    }

    public function getPatientById($id)
    {
        if (!ctype_digit((string)$id)) {
            errorResponse('Invalid patient id', 400);
            return;
        }

        $user = $this->patientModel->getById((int)$id);

        if (!$user) {
            errorResponse('Patient not found', 404);
            return;
        }

        successResponse($user, 'Patient retrieved successfully', 200);
    }

    public function createPatient($data)
    {
        if (!is_array($data) || empty($data)) {
            errorResponse('Invalid JSON body', 400);
            return;
        }

        $name   = trim($data['name']   ?? '');
        $age    = trim($data['age']    ?? '');
        $gender = trim($data['gender'] ?? '');
        $phone  = trim($data['phone']  ?? '');

        if ($name === '' || $age === '' || $gender === '' || $phone === '') {
            errorResponse('All fields are required', 400);
            return;
        }

        $patientData = [
            'name'   => $name,
            'age'    => $age,
            'gender' => $gender,
            'phone'  => $phone
        ];

        $newId = $this->patientModel->create($patientData);

        successResponse($newId, 'Patient created successfully', 201);
    }

    public function updatePatient(int $id, array $data)
    {
        if ($id <= 0) {
            errorResponse('Invalid patient id', 400);
            return;
        }

        if (empty($data)) {
            errorResponse('No data provided for update', 400);
            return;
        }

        $updatedRows = $this->patientModel->update($id, $data);

        if ($updatedRows === 0 || $updatedRows === false) {
            errorResponse('Patient not found or no changes made', 404);
            return;
        }

        successResponse($updatedRows, 'Patient updated successfully', 200);
    }

    public function deletePatient(int $id)
    {
        if ($id <= 0) {
            errorResponse('Invalid patient id', 400);
            return;
        }

        $deletedRows = $this->patientModel->delete($id);

        if ($deletedRows === 0 || $deletedRows === false) {
            errorResponse('Patient not found', 404);
            return;
        }

        successResponse($deletedRows, 'Patient deleted successfully', 200);
    }

    public function deleteAllPatients()
    {
        $deletedRows = $this->patientModel->deleteAll();

        successResponse($deletedRows, 'All patients deleted successfully', 200);
    }
}
?>
<?php

require_once __DIR__ . "/../models/Patient.php";
require_once __DIR__ . "/../helpers/Response.php";
require_once __DIR__ . "/../middlewares/CsrfMiddleware.php";

class PatientController
{
    private $patient;

    public function __construct($conn)
    {
        $this->patient = new Patient($conn);
    }

    public function handle($method, $id = null)
    {
        switch (strtoupper($method)) {
            case "GET":
                $this->get($id);
                break;

            case "POST":
                $this->create();
                break;

            case "PUT":
                $this->update($id);
                break;

            case "DELETE":
                $this->delete($id);
                break;

            default:
                Response::json(
                    false,
                    "Method not allowed",
                    null,
                    405
                );
        }
    }

    public function getCsrfToken()
    {
        $token = CsrfMiddleware::getToken();
        Response::json(
            true,
            "CSRF token generated successfully",
            ["csrf_token" => $token],
            200
        );
    }

    private function get($id)
    {
        if ($id === null) {
            $data = $this->patient->getAllPatients();

            Response::json(
                true,
                "Patients fetched successfully",
                $data,
                200
            );
        } else {
            $data = $this->patient->getPatientById($id);

            if (!$data) {
                Response::json(
                    false,
                    "Patient not found",
                    null,
                    404
                );
            }

            Response::json(
                true,
                "Patient fetched successfully",
                $data,
                200
            );
        }
    }

    private function create()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || !is_array($data)) {
            $data = $_POST;
        }

        if (
            !isset($data['name']) || trim($data['name']) === '' ||
            !isset($data['age']) || !is_numeric($data['age']) ||
            !isset($data['gender']) || trim($data['gender']) === '' ||
            !isset($data['phone']) || trim($data['phone']) === ''
        ) {
            Response::json(
                false,
                "All fields are required (name, age, gender, phone)",
                null,
                400
            );
        }

        $patient = $this->patient->createPatient($data);

        if (!$patient) {
            Response::json(
                false,
                "Failed to create patient",
                null,
                500
            );
        }

        Response::json(
            true,
            "Patient created successfully",
            $patient,
            201
        );
    }

    private function update($id)
    {
        if ($id === null) {
            Response::json(
                false,
                "Patient ID is required",
                null,
                400
            );
        }

        if (!$this->patient->getPatientById($id)) {
            Response::json(
                false,
                "Patient not found",
                null,
                404
            );
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || !is_array($data)) {
            parse_str(file_get_contents("php://input"), $data);
        }

        if (
            !isset($data['name']) || trim($data['name']) === '' ||
            !isset($data['age']) || !is_numeric($data['age']) ||
            !isset($data['gender']) || trim($data['gender']) === '' ||
            !isset($data['phone']) || trim($data['phone']) === ''
        ) {
            Response::json(
                false,
                "All fields are required (name, age, gender, phone)",
                null,
                400
            );
        }

        $patient = $this->patient->updatePatient($id, $data);

        if (!$patient) {
            Response::json(
                false,
                "Failed to update patient",
                null,
                500
            );
        }

        Response::json(
            true,
            "Patient updated successfully",
            $patient,
            200
        );
    }

    private function delete($id)
    {
        if ($id === null) {
            Response::json(
                false,
                "Patient ID is required",
                null,
                400
            );
        }

        if (!$this->patient->getPatientById($id)) {
            Response::json(
                false,
                "Patient not found",
                null,
                404
            );
        }

        $deleted = $this->patient->deletePatient($id);

        if (!$deleted) {
            Response::json(
                false,
                "Failed to delete patient",
                null,
                500
            );
        }

        Response::json(
            true,
            "Patient deleted successfully",
            null,
            200
        );
    }
}
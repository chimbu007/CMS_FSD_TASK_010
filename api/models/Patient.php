<?php

require_once __DIR__ . "/../helpers/AESHelper.php";

class Patient
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllPatients()
    {
        $sql = "SELECT id, name, age, gender, phone, created_at FROM patients ORDER BY id DESC";

        $result = $this->conn->query($sql);

        $patients = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                if (isset($row['id'])) {
                    $row['id'] = (int)$row['id'];
                }
                if (isset($row['age'])) {
                    $row['age'] = (int)$row['age'];
                }
                if (isset($row['phone'])) {
                    $row['phone'] = AESHelper::decryptData($row['phone']);
                }
                $patients[] = $row;
            }
        }

        return $patients;
    }

    public function getPatientById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, name, age, gender, phone, created_at FROM patients WHERE id = ?"
        );

        if (!$stmt) {
            return null;
        }

        $id = (int)$id;
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $patient = $result->fetch_assoc();

        if ($patient) {
            if (isset($patient['id'])) {
                $patient['id'] = (int)$patient['id'];
            }
            if (isset($patient['age'])) {
                $patient['age'] = (int)$patient['age'];
            }
            if (isset($patient['phone'])) {
                $patient['phone'] = AESHelper::decryptData($patient['phone']);
            }
            return $patient;
        }

        return null;
    }

    public function createPatient($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO patients (name, age, gender, phone) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            return false;
        }

        $age = (int)$data['age'];
        $encryptedPhone = AESHelper::encryptData($data['phone']);

        $stmt->bind_param(
            "siss",
            $data['name'],
            $age,
            $data['gender'],
            $encryptedPhone
        );

        if ($stmt->execute()) {
            return $this->getPatientById($stmt->insert_id);
        }

        return false;
    }

    public function updatePatient($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE patients SET name = ?, age = ?, gender = ?, phone = ? WHERE id = ?"
        );

        if (!$stmt) {
            return false;
        }

        $age = (int)$data['age'];
        $id = (int)$id;
        $encryptedPhone = AESHelper::encryptData($data['phone']);

        $stmt->bind_param(
            "sissi",
            $data['name'],
            $age,
            $data['gender'],
            $encryptedPhone,
            $id
        );

        if ($stmt->execute()) {
            return $this->getPatientById($id);
        }

        return false;
    }

    public function deletePatient($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM patients WHERE id = ?"
        );

        if (!$stmt) {
            return false;
        }

        $id = (int)$id;
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
<?php
include_once 'config/db.php';

class Patient{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    // GET all patients
    public function getAll(): array{
        $stmt = $this->pdo->prepare("SELECT * FROM patients");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET patient by ID
    public function getById(int $id): array|false{
        $stmt = $this->pdo->prepare(
            "SELECT * FROM patients WHERE id = :id"
        );
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE patient
    public function create(array $data): array{
        $stmt = $this->pdo->prepare(
            "INSERT INTO patients (name, age, gender, phone)
             VALUES (:name, :age, :gender, :phone)"
        );

        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':age', $data['age']);
        $stmt->bindParam(':gender', $data['gender']);
        $stmt->bindParam(':phone', $data['phone']);

        $stmt->execute();
        $id = (int)$this->pdo->lastInsertId();

    // fetch the inserted row
    $stmt1 = $this->pdo->prepare(
     "SELECT * FROM patients WHERE id = :id"
     );
    $stmt1->execute([':id' => $id]);

    return $stmt1->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE patient
    public function update(int $id, array $data): array|bool{
        $fields = [];
        $params = ['id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[$key] = $value;
        }

        $sql = "UPDATE patients SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $stmt1 = $this->pdo->prepare(
            "SELECT * FROM patients WHERE id = :id"
        );
        $stmt1->execute([':id' => $id]);
        return $stmt1->fetch(PDO::FETCH_ASSOC);
    }

    // DELETE patient
    public function delete(int $id): array|bool{
        $stmt1 = $this->pdo->prepare(
            "SELECT * FROM patients WHERE id = :id"
        );
        $stmt1->execute([':id' => $id]);
        

        $stmt = $this->pdo->prepare(
            "DELETE FROM patients WHERE id = :id"
        );
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt1->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteAll(): array|bool{
        $stmt1 = $this->pdo->prepare("SELECT * FROM patients");
        $stmt1->execute();
        $allPatients = $stmt1->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare("DELETE FROM patients");
        $stmt->execute();

        return $allPatients;
    }
}

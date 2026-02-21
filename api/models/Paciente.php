
<?php
class Paciente {
    private $conn;
    private $table = "paciente";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
        (tipo_documento_id, numero_documento, nombre1, nombre2, apellido1, apellido2, genero_id, departamento_id, municipio_id, correo)
        VALUES (:tipo_documento_id, :numero_documento, :nombre1, :nombre2, :apellido1, :apellido2 :genero_id, :departamento_id, :municipio_id, :correo)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nombre1=:nombre1, apellido1=:apellido1, correo=:correo WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $data["id"] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>

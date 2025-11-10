<?php
require_once 'Database.php';

class Aluno {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM alunos ORDER BY nome");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM alunos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO alunos (matricula, nome, curso, email, telefone) 
                VALUES (:matricula, :nome, :curso, :email, :telefone)";
        $stmt = $this->db->prepare($sql);
        
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':curso', $data['curso']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':telefone', $data['telefone']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $sql = "UPDATE alunos SET 
                    matricula = :matricula, 
                    nome = :nome, 
                    curso = :curso, 
                    email = :email, 
                    telefone = :telefone 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':curso', $data['curso']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':telefone', $data['telefone']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM alunos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>

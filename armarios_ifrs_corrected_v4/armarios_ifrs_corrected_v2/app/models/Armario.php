<?php
require_once 'Database.php';

class Armario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT a.*, al.nome as aluno_nome, al.matricula as aluno_matricula 
                                  FROM armarios a 
                                  LEFT JOIN alunos al ON a.aluno_id = al.id 
                                  ORDER BY a.numero");
        return $stmt->fetchAll();
    }

	    public function getById($id) {
	        $stmt = $this->db->prepare("SELECT a.*, al.nome as aluno_nome, al.matricula as aluno_matricula 
	                                  FROM armarios a 
	                                  LEFT JOIN alunos al ON a.aluno_id = al.id 
	                                  WHERE a.id = :id");
	        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
	        $stmt->execute();
	        return $stmt->fetch();
	    }

    public function create($data) {
        $sql = "INSERT INTO armarios (numero, localizacao, status, aluno_id, data_ocupacao, data_devolucao, observacoes) 
                VALUES (:numero, :localizacao, :status, :aluno_id, :data_ocupacao, :data_devolucao, :observacoes)";
        $stmt = $this->db->prepare($sql);
        
        // O status já está sendo validado no controller, mas vamos garantir que seja salvo corretamente
        $status = $data['status'];
        $aluno_id = empty($data['aluno_id']) ? null : $data['aluno_id'];
        $data_ocupacao = empty($data['data_ocupacao']) ? null : $data['data_ocupacao'];
        $data_devolucao = empty($data['data_devolucao']) ? null : $data['data_devolucao'];

        $stmt->bindParam(':numero', $data['numero']);
        $stmt->bindParam(':localizacao', $data['localizacao']);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':data_ocupacao', $data_ocupacao);
        $stmt->bindParam(':data_devolucao', $data_devolucao);
        $stmt->bindParam(':observacoes', $data['observacoes']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $sql = "UPDATE armarios SET 
                    numero = :numero, 
                    localizacao = :localizacao, 
                    status = :status, 
                    aluno_id = :aluno_id, 
                    data_ocupacao = :data_ocupacao, 
                    data_devolucao = :data_devolucao, 
                    observacoes = :observacoes 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        // O status já está sendo validado no controller, mas vamos garantir que seja salvo corretamente
        $status = $data['status'];
        
        // Tratar aluno_id, data_ocupacao e data_devolucao para NULL se vazios
        $aluno_id = empty($data['aluno_id']) ? null : $data['aluno_id'];
        $data_ocupacao = empty($data['data_ocupacao']) ? null : $data['data_ocupacao'];
        $data_devolucao = empty($data['data_devolucao']) ? null : $data['data_devolucao'];

        $stmt->bindParam(':numero', $data['numero']);
        $stmt->bindParam(':localizacao', $data['localizacao']);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':data_ocupacao', $data_ocupacao);
        $stmt->bindParam(':data_devolucao', $data_devolucao);
        $stmt->bindParam(':observacoes', $data['observacoes']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM armarios WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function searchAlunos($term) {
        $stmt = $this->db->prepare("SELECT id, nome, matricula FROM alunos WHERE nome LIKE :term OR matricula LIKE :term LIMIT 10");
        $searchTerm = '%' . $term . '%';
        $stmt->bindParam(':term', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getAlunoById($id) {
        $stmt = $this->db->prepare("SELECT id, nome, matricula FROM alunos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>

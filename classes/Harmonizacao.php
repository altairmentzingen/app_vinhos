<?php
/**
 * Classe Harmonizacao
 * Gerencia operações com harmonizações no banco de dados
 */

class Harmonizacao {
    private $conn;
    private $table = 'harmonizacoes';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obter todas as harmonizações ativas
     */
    public function getAll() {
        $query = "SELECT * FROM {$this->table} WHERE ativo = TRUE ORDER BY ordem ASC";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Obter harmonização por ID
     */
    public function getById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM {$this->table} WHERE id = {$id} AND ativo = TRUE";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Criar nova harmonização
     */
    public function create($data) {
        $nome = $this->conn->real_escape_string($data['nome']);
        $descricao = $this->conn->real_escape_string($data['descricao'] ?? '');
        $icone = $this->conn->real_escape_string($data['icone'] ?? '🍽️');
        $ordem = (int)($data['ordem'] ?? 0);
        
        $query = "
            INSERT INTO {$this->table} (nome, descricao, icone, ordem)
            VALUES ('{$nome}', '{$descricao}', '{$icone}', {$ordem})
        ";
        
        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * Atualizar harmonização
     */
    public function update($id, $data) {
        $id = (int)$id;
        $nome = $this->conn->real_escape_string($data['nome']);
        $descricao = $this->conn->real_escape_string($data['descricao'] ?? '');
        $icone = $this->conn->real_escape_string($data['icone'] ?? '🍽️');
        $ordem = (int)($data['ordem'] ?? 0);
        
        $query = "
            UPDATE {$this->table} SET
            nome = '{$nome}',
            descricao = '{$descricao}',
            icone = '{$icone}',
            ordem = {$ordem}
            WHERE id = {$id}
        ";
        
        return $this->conn->query($query);
    }
    
    /**
     * Deletar harmonização (soft delete)
     */
    public function delete($id) {
        $id = (int)$id;
        $query = "UPDATE {$this->table} SET ativo = FALSE WHERE id = {$id}";
        return $this->conn->query($query);
    }
}
?>

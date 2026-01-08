<?php
/**
 * Classe ClientePJ
 * Gerencia operações com clientes pessoa jurídica
 */

class ClientePJ {
    private $conn;
    private $table = 'clientes_pj';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obter todos os clientes ativos
     */
    public function getAll($filtro = null) {
        $query = "SELECT * FROM {$this->table} WHERE ativo = TRUE";
        
        if ($filtro) {
            $filtro = $this->conn->real_escape_string($filtro);
            $query .= " AND (razao_social LIKE '%{$filtro}%' OR nome_fantasia LIKE '%{$filtro}%' OR cnpj LIKE '%{$filtro}%')";
        }
        
        $query .= " ORDER BY razao_social ASC";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Obter cliente por ID
     */
    public function getById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM {$this->table} WHERE id = {$id} AND ativo = TRUE";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Criar novo cliente
     */
    public function create($data) {
        $razao_social = $this->conn->real_escape_string($data['razao_social']);
        $nome_fantasia = $this->conn->real_escape_string($data['nome_fantasia'] ?? '');
        $cnpj = $this->conn->real_escape_string($data['cnpj']);
        $email = $this->conn->real_escape_string($data['email'] ?? '');
        $telefone = $this->conn->real_escape_string($data['telefone'] ?? '');
        $whatsapp = $this->conn->real_escape_string($data['whatsapp'] ?? '');
        $endereco = $this->conn->real_escape_string($data['endereco'] ?? '');
        $cidade = $this->conn->real_escape_string($data['cidade'] ?? '');
        $estado = $this->conn->real_escape_string($data['estado'] ?? '');
        $cep = $this->conn->real_escape_string($data['cep'] ?? '');
        $contato_principal = $this->conn->real_escape_string($data['contato_principal'] ?? '');
        
        $query = "
            INSERT INTO {$this->table} 
            (razao_social, nome_fantasia, cnpj, email, telefone, whatsapp, endereco, cidade, estado, cep, contato_principal)
            VALUES 
            ('{$razao_social}', '{$nome_fantasia}', '{$cnpj}', '{$email}', '{$telefone}', '{$whatsapp}', '{$endereco}', '{$cidade}', '{$estado}', '{$cep}', '{$contato_principal}')
        ";
        
        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * Atualizar cliente
     */
    public function update($id, $data) {
        $id = (int)$id;
        $razao_social = $this->conn->real_escape_string($data['razao_social']);
        $nome_fantasia = $this->conn->real_escape_string($data['nome_fantasia'] ?? '');
        $cnpj = $this->conn->real_escape_string($data['cnpj']);
        $email = $this->conn->real_escape_string($data['email'] ?? '');
        $telefone = $this->conn->real_escape_string($data['telefone'] ?? '');
        $whatsapp = $this->conn->real_escape_string($data['whatsapp'] ?? '');
        $endereco = $this->conn->real_escape_string($data['endereco'] ?? '');
        $cidade = $this->conn->real_escape_string($data['cidade'] ?? '');
        $estado = $this->conn->real_escape_string($data['estado'] ?? '');
        $cep = $this->conn->real_escape_string($data['cep'] ?? '');
        $contato_principal = $this->conn->real_escape_string($data['contato_principal'] ?? '');
        
        $query = "
            UPDATE {$this->table} SET
            razao_social = '{$razao_social}',
            nome_fantasia = '{$nome_fantasia}',
            cnpj = '{$cnpj}',
            email = '{$email}',
            telefone = '{$telefone}',
            whatsapp = '{$whatsapp}',
            endereco = '{$endereco}',
            cidade = '{$cidade}',
            estado = '{$estado}',
            cep = '{$cep}',
            contato_principal = '{$contato_principal}'
            WHERE id = {$id}
        ";
        
        return $this->conn->query($query);
    }
    
    /**
     * Deletar cliente (soft delete)
     */
    public function delete($id) {
        $id = (int)$id;
        $query = "UPDATE {$this->table} SET ativo = FALSE WHERE id = {$id}";
        return $this->conn->query($query);
    }
}
?>

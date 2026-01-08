<?php
/**
 * Classe Pedido
 * Gerencia operações com pedidos
 */

class Pedido {
    private $conn;
    private $table = 'pedidos';
    private $table_itens = 'pedido_itens';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obter todos os pedidos
     */
    public function getAll($cliente_id = null, $status = null) {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        
        if ($cliente_id) {
            $cliente_id = (int)$cliente_id;
            $query .= " AND cliente_pj_id = {$cliente_id}";
        }
        
        if ($status) {
            $status = $this->conn->real_escape_string($status);
            $query .= " AND status = '{$status}'";
        }
        
        $query .= " ORDER BY criado_em DESC";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Obter pedido por ID
     */
    public function getById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM {$this->table} WHERE id = {$id}";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Criar novo pedido
     */
    public function create($data) {
        $cliente_pj_id = !empty($data['cliente_pj_id']) ? (int)$data['cliente_pj_id'] : 'NULL';
        $numero_pedido = $this->conn->real_escape_string($data['numero_pedido']);
        $data_pedido = $this->conn->real_escape_string($data['data_pedido']);
        $observacoes = $this->conn->real_escape_string($data['observacoes'] ?? '');
        
        $query = "
            INSERT INTO {$this->table} 
            (cliente_pj_id, numero_pedido, data_pedido, observacoes, status)
            VALUES 
            ({$cliente_pj_id}, '{$numero_pedido}', '{$data_pedido}', '{$observacoes}', 'rascunho')
        ";
        
        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * Adicionar item ao pedido
     */
    public function addItem($pedido_id, $vinho_id, $quantidade, $preco_unitario) {
        $pedido_id = (int)$pedido_id;
        $vinho_id = (int)$vinho_id;
        $quantidade = (int)$quantidade;
        $preco_unitario = (float)$preco_unitario;
        
        $query = "
            INSERT INTO {$this->table_itens} 
            (pedido_id, vinho_id, quantidade, preco_unitario)
            VALUES 
            ({$pedido_id}, {$vinho_id}, {$quantidade}, {$preco_unitario})
        ";
        
        return $this->conn->query($query);
    }
    
    /**
     * Obter itens do pedido
     */
    public function getItens($pedido_id) {
        $pedido_id = (int)$pedido_id;
        $query = "
            SELECT pi.*, v.nome as vinho_nome, v.tipo, v.uva
            FROM {$this->table_itens} pi
            INNER JOIN vinhos v ON pi.vinho_id = v.id
            WHERE pi.pedido_id = {$pedido_id}
            ORDER BY pi.criado_em ASC
        ";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Atualizar status do pedido
     */
    public function updateStatus($id, $status) {
        $id = (int)$id;
        $status = $this->conn->real_escape_string($status);
        
        $query = "UPDATE {$this->table} SET status = '{$status}' WHERE id = {$id}";
        return $this->conn->query($query);
    }
    
    /**
     * Calcular total do pedido
     */
    public function calcularTotal($pedido_id) {
        $pedido_id = (int)$pedido_id;
        $query = "SELECT SUM(subtotal) as total FROM {$this->table_itens} WHERE pedido_id = {$pedido_id}";
        $result = $this->conn->query($query);
        $row = $result ? $result->fetch_assoc() : null;
        return $row['total'] ?? 0;
    }
    
    /**
     * Remover item do pedido
     */
    public function removeItem($item_id) {
        $item_id = (int)$item_id;
        $query = "DELETE FROM {$this->table_itens} WHERE id = {$item_id}";
        return $this->conn->query($query);
    }
}
?>

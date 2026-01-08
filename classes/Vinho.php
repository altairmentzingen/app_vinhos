<?php
/**
 * Classe Vinho
 * Gerencia operações com vinhos no banco de dados
 */

class Vinho {
    private $conn;
    private $table = 'vinhos';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obter todos os vinhos ativos
     */
    public function getAll($filtro = null) {
        $query = "SELECT * FROM {$this->table} WHERE ativo = TRUE";
        
        if ($filtro) {
            $filtro = $this->conn->real_escape_string($filtro);
            $query .= " AND (nome LIKE '%{$filtro}%' OR uva LIKE '%{$filtro}%' OR tipo LIKE '%{$filtro}%')";
        }
        
        $query .= " ORDER BY nome ASC";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Obter vinho por ID
     */
    public function getById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM {$this->table} WHERE id = {$id} AND ativo = TRUE";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Obter vinhos por múltiplas harmonizações
     */
    public function getByMultiplesHarmonizacoes($harmonizacao_ids = []) {
        if (empty($harmonizacao_ids)) {
            return $this->getAll();
        }
        
        $ids = array_map('intval', $harmonizacao_ids);
        $ids_str = implode(',', $ids);
        $total_harmonizacoes = count($ids);
        
        $query = "SELECT DISTINCT v.* FROM {$this->table} v
            INNER JOIN vinho_harmonizacao vh ON v.id = vh.vinho_id
            WHERE vh.harmonizacao_id IN ({$ids_str}) AND v.ativo = TRUE
            GROUP BY v.id
            HAVING COUNT(DISTINCT vh.harmonizacao_id) = {$total_harmonizacoes}
            ORDER BY v.nome ASC";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Criar novo vinho
     */
    public function create($data) {
        $nome = $this->conn->real_escape_string($data['nome']);
        $tipo = $this->conn->real_escape_string($data['tipo']);
        $uva = $this->conn->real_escape_string($data['uva'] ?? '');
        $produtor = $this->conn->real_escape_string($data['produtor'] ?? '');
        $pais = $this->conn->real_escape_string($data['pais'] ?? '');
        $regiao = $this->conn->real_escape_string($data['regiao'] ?? '');
        $teor_alcoolico = !empty($data['teor_alcoolico']) ? (float)$data['teor_alcoolico'] : 'NULL';
        $classificacao = $this->conn->real_escape_string($data['classificacao'] ?? '');
        $descricao = $this->conn->real_escape_string($data['descricao'] ?? '');
        $notas_degustacao = $this->conn->real_escape_string($data['notas_degustacao'] ?? '');
        $imagem_url = $this->conn->real_escape_string($data['imagem_url'] ?? '');
        $video_url = $this->conn->real_escape_string($data['video_url'] ?? '');
        $estoque = (int)($data['estoque'] ?? 0);
        $preco = !empty($data['preco']) ? (float)$data['preco'] : 'NULL';
        $exibir_preco = isset($data['exibir_preco']) ? (int)$data['exibir_preco'] : 1;
        
        $query = "
            INSERT INTO {$this->table} 
            (nome, tipo, uva, produtor, pais, regiao, teor_alcoolico, classificacao, descricao, notas_degustacao, imagem_url, video_url, estoque, preco, exibir_preco)
            VALUES 
            ('{$nome}', '{$tipo}', '{$uva}', '{$produtor}', '{$pais}', '{$regiao}', {$teor_alcoolico}, '{$classificacao}', '{$descricao}', '{$notas_degustacao}', '{$imagem_url}', '{$video_url}', {$estoque}, {$preco}, {$exibir_preco})
        ";
        
        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * Atualizar vinho
     */
    public function update($id, $data) {
        $id = (int)$id;
        $nome = $this->conn->real_escape_string($data['nome']);
        $tipo = $this->conn->real_escape_string($data['tipo']);
        $uva = $this->conn->real_escape_string($data['uva'] ?? '');
        $produtor = $this->conn->real_escape_string($data['produtor'] ?? '');
        $pais = $this->conn->real_escape_string($data['pais'] ?? '');
        $regiao = $this->conn->real_escape_string($data['regiao'] ?? '');
        $teor_alcoolico = !empty($data['teor_alcoolico']) ? (float)$data['teor_alcoolico'] : 'NULL';
        $classificacao = $this->conn->real_escape_string($data['classificacao'] ?? '');
        $descricao = $this->conn->real_escape_string($data['descricao'] ?? '');
        $notas_degustacao = $this->conn->real_escape_string($data['notas_degustacao'] ?? '');
        $imagem_url = $this->conn->real_escape_string($data['imagem_url'] ?? '');
        $video_url = $this->conn->real_escape_string($data['video_url'] ?? '');
        $estoque = (int)($data['estoque'] ?? 0);
        $preco = !empty($data['preco']) ? (float)$data['preco'] : 'NULL';
        $exibir_preco = isset($data['exibir_preco']) ? (int)$data['exibir_preco'] : 1;
        
        $query = "
            UPDATE {$this->table} SET
            nome = '{$nome}',
            tipo = '{$tipo}',
            uva = '{$uva}',
            produtor = '{$produtor}',
            pais = '{$pais}',
            regiao = '{$regiao}',
            teor_alcoolico = {$teor_alcoolico},
            classificacao = '{$classificacao}',
            descricao = '{$descricao}',
            notas_degustacao = '{$notas_degustacao}',
            imagem_url = '{$imagem_url}',
            video_url = '{$video_url}',
            estoque = {$estoque},
            preco = {$preco},
            exibir_preco = {$exibir_preco}
            WHERE id = {$id}
        ";
        
        return $this->conn->query($query);
    }
    
    /**
     * Deletar vinho (soft delete)
     */
    public function delete($id) {
        $id = (int)$id;
        $query = "UPDATE {$this->table} SET ativo = FALSE WHERE id = {$id}";
        return $this->conn->query($query);
    }
    
    /**
     * Atualizar estoque
     */
    public function updateEstoque($id, $quantidade) {
        $id = (int)$id;
        $quantidade = (int)$quantidade;
        $query = "UPDATE {$this->table} SET estoque = {$quantidade} WHERE id = {$id}";
        return $this->conn->query($query);
    }
    
    /**
     * Obter harmonizações de um vinho
     */
    public function getHarmonizacoes($vinho_id) {
        $vinho_id = (int)$vinho_id;
        $query = "
            SELECT h.* FROM harmonizacoes h
            INNER JOIN vinho_harmonizacao vh ON h.id = vh.harmonizacao_id
            WHERE vh.vinho_id = {$vinho_id}
            ORDER BY h.ordem ASC
        ";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Adicionar harmonização a um vinho
     */
    public function addHarmonizacao($vinho_id, $harmonizacao_id, $notas = '') {
        $vinho_id = (int)$vinho_id;
        $harmonizacao_id = (int)$harmonizacao_id;
        $notas = $this->conn->real_escape_string($notas);
        
        $query = "
            INSERT INTO vinho_harmonizacao (vinho_id, harmonizacao_id, notas)
            VALUES ({$vinho_id}, {$harmonizacao_id}, '{$notas}')
            ON DUPLICATE KEY UPDATE notas = '{$notas}'
        ";
        
        return $this->conn->query($query);
    }
    
    /**
     * Remover harmonização de um vinho
     */
    public function removeHarmonizacao($vinho_id, $harmonizacao_id) {
        $vinho_id = (int)$vinho_id;
        $harmonizacao_id = (int)$harmonizacao_id;
        
        $query = "
            DELETE FROM vinho_harmonizacao 
            WHERE vinho_id = {$vinho_id} AND harmonizacao_id = {$harmonizacao_id}
        ";
        
        return $this->conn->query($query);
    }
}
?>

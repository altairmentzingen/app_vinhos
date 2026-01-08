-- Banco de Dados: Sistema de Gerenciamento de Vinhos v2
-- Compatível com Hostinger e phpMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- ========================================
-- 1. TABELA DE HARMONIZAÇÕES
-- ========================================

CREATE TABLE IF NOT EXISTS `harmonizacoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  `icone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '🍽️',
  `ordem` int(11) DEFAULT 0,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados iniciais de harmonizações
INSERT INTO `harmonizacoes` (`nome`, `descricao`, `icone`, `ordem`, `ativo`) VALUES
('Carne Vermelha', 'Carnes vermelhas, grelhadas e assadas', '🥩', 1, 1),
('Carne Branca', 'Frango, peixe e peixes brancos', '🍗', 2, 1),
('Queijos', 'Queijos variados, duros e moles', '🧀', 3, 1),
('Massas', 'Massas, risotos e pratos italianos', '🍝', 4, 1),
('Frutos do Mar', 'Peixes, camarão, moluscos', '🦐', 5, 1),
('Sobremesas', 'Doces, chocolates e frutas', '🍰', 6, 1),
('Aperitivos', 'Tábuas de frios, salgadinhos', '🥂', 7, 1),
('Comida Picante', 'Pratos com temperos e pimenta', '🌶️', 8, 1);

-- ========================================
-- 2. TABELA DE VINHOS
-- ========================================

CREATE TABLE IF NOT EXISTS `vinhos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uva` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `produtor` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regiao` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `teor_alcoolico` decimal(4,1) DEFAULT NULL,
  `classificacao` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  `notas_degustacao` text COLLATE utf8mb4_unicode_ci,
  `imagem_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estoque` int(11) DEFAULT 0,
  `preco` decimal(10,2) DEFAULT NULL,
  `exibir_preco` tinyint(1) DEFAULT 1,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_tipo` (`tipo`),
  KEY `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 3. TABELA DE RELAÇÃO VINHO-HARMONIZAÇÃO
-- ========================================

CREATE TABLE IF NOT EXISTS `vinho_harmonizacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vinho_id` int(11) NOT NULL,
  `harmonizacao_id` int(11) NOT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vinho_harmonizacao` (`vinho_id`, `harmonizacao_id`),
  KEY `idx_vinho` (`vinho_id`),
  KEY `idx_harmonizacao` (`harmonizacao_id`),
  CONSTRAINT `fk_vh_vinho` FOREIGN KEY (`vinho_id`) REFERENCES `vinhos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vh_harmonizacao` FOREIGN KEY (`harmonizacao_id`) REFERENCES `harmonizacoes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 4. TABELA DE CLIENTES PJ
-- ========================================

CREATE TABLE IF NOT EXISTS `clientes_pj` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `razao_social` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nome_fantasia` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cnpj` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endereco` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contato_principal` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `cnpj_unique` (`cnpj`),
  KEY `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 5. TABELA DE PEDIDOS
-- ========================================

CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_pj_id` int(11) DEFAULT NULL,
  `numero_pedido` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_pedido` date NOT NULL,
  `status` enum('rascunho','pendente','confirmado','enviado','entregue','cancelado') COLLATE utf8mb4_unicode_ci DEFAULT 'rascunho',
  `valor_total` decimal(10,2) DEFAULT 0.00,
  `observacoes` text COLLATE utf8mb4_unicode_ci,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_pedido_unique` (`numero_pedido`),
  KEY `idx_cliente` (`cliente_pj_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_pedidos_cliente` FOREIGN KEY (`cliente_pj_id`) REFERENCES `clientes_pj` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 6. TABELA DE ITENS DO PEDIDO
-- ========================================

CREATE TABLE IF NOT EXISTS `pedido_itens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pedido_id` int(11) NOT NULL,
  `vinho_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) GENERATED ALWAYS AS (quantidade * preco_unitario) STORED,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pedido` (`pedido_id`),
  KEY `idx_vinho` (`vinho_id`),
  CONSTRAINT `fk_itens_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_itens_vinho` FOREIGN KEY (`vinho_id`) REFERENCES `vinhos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 7. TABELA DE PREÇOS POR CLIENTE
-- ========================================

CREATE TABLE IF NOT EXISTS `vinho_preco` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vinho_id` int(11) NOT NULL,
  `cliente_pj_id` int(11) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade_minima` int(11) DEFAULT 1,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vinho` (`vinho_id`),
  KEY `idx_cliente` (`cliente_pj_id`),
  CONSTRAINT `fk_preco_vinho` FOREIGN KEY (`vinho_id`) REFERENCES `vinhos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_preco_cliente` FOREIGN KEY (`cliente_pj_id`) REFERENCES `clientes_pj` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

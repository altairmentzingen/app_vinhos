# Sistema de Gerenciamento de Vinhos v2

Um sistema completo de gerenciamento de vinhos com interface para clientes (descobrir harmonizações) e painel administrativo (gestão de estoque e pedidos).

## 📋 Requisitos

- PHP 7.4+
- MySQL 5.7+
- Servidor Web (Apache, Nginx, etc.)

## 🚀 Instalação Rápida

### 1. Criar o Banco de Dados

1. Acesse o phpMyAdmin da sua hospedagem
2. Crie um novo banco de dados chamado `vinho_system`
3. Selecione o banco e importe o arquivo `database.sql`

### 2. Configurar Credenciais

Edite o arquivo `config.php` com suas credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'vinho_system');
```

### 3. Fazer Upload dos Arquivos

Faça upload de todos os arquivos para `public_html` ou o diretório raiz do seu site.

### 4. Acessar o Sistema

- **Página Principal:** `https://seu-dominio.com/`
- **Área do Cliente:** `https://seu-dominio.com/public/`
- **Painel Admin:** `https://seu-dominio.com/admin/`

## 📁 Estrutura de Pastas

```
vinho-system-v2/
├── config.php              # Configuração do banco de dados
├── database.sql            # Script SQL do banco
├── index.php               # Página de entrada
├── classes/
│   ├── Vinho.php
│   ├── Harmonizacao.php
│   ├── ClientePJ.php
│   └── Pedido.php
├── admin/                  # Painel administrativo
│   ├── index.php
│   ├── vinhos/
│   ├── harmonizacoes/
│   ├── clientes/
│   └── pedidos/
└── public/                 # Área do cliente
    ├── index.php
    ├── css/
    ├── js/
    └── images/
```

## 🎯 Funcionalidades

### Área do Cliente
- ✅ Filtros por tipo de prato (até 3 combinações)
- ✅ Exibição de vinhos compatíveis
- ✅ Vídeos de harmonização
- ✅ Carrinho com envio via WhatsApp
- ✅ Detalhes completos dos vinhos

### Painel Administrativo
- ✅ Cadastro e edição de vinhos
- ✅ Gestão de harmonizações
- ✅ Controle de estoque
- ✅ Gestão de preços (com opção de ocultar)
- ✅ Cadastro de clientes PJ
- ✅ Criação e acompanhamento de pedidos

## 🔧 Configurações Importantes

### Número do WhatsApp

Edite o arquivo `public/index.php` e altere:

```php
$whatsapp_numero = '5585999999999'; // Seu número com código do país
```

## 📝 Notas

- Todos os dados são armazenados em banco de dados MySQL
- Use soft delete para manter histórico de dados
- Preços podem ser ocultados da visualização pública
- Suporte a múltiplas harmonizações por vinho

## 🆘 Suporte

Para dúvidas ou problemas, entre em contato com o desenvolvedor.

---

**Desenvolvido com ❤️ - 2026**

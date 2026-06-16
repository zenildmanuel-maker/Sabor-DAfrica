<?php
/**
 * helpers.php — Funções utilitárias partilhadas do Sabor D'África.
 *
 * Inclua este ficheiro uma única vez nos scripts que precisarem
 * de qualquer uma das funções abaixo.  Ele já carrega conexao.php
 * internamente, portanto NÃO inclua conexao.php separadamente
 * quando helpers.php já estiver incluído.
 */

require_once __DIR__ . '/conexao.php';

/* ------------------------------------------------------------------ */
/*  Formatação                                                        */
/* ------------------------------------------------------------------ */

/**
 * Formata um valor numérico como moeda angolana (Kz).
 * Ex.: format_kz(1500) => "Kz 1.500,00"
 */
function format_kz(float $valor): string
{
    return 'Kz ' . number_format($valor, 2, ',', '.');
}

/* ------------------------------------------------------------------ */
/*  Estoque / Ingredientes                                            */
/* ------------------------------------------------------------------ */

/**
 * Calcula quantas unidades de um produto podem ser feitas
 * com base nos ingredientes disponíveis (receita).
 */
function calcular_estoque_produto(mysqli $conn, int $produto_id): int
{
    $sql = "SELECT r.quantidade_usada, i.quantidade_estoque
            FROM receitas r
            JOIN ingredientes i ON r.ingrediente_id = i.id
            WHERE r.produto_id = $produto_id";
    $res = $conn->query($sql);

    $possivel = [];
    if ($res && $res->num_rows > 0) {
        while ($rec = $res->fetch_assoc()) {
            if ($rec['quantidade_usada'] > 0) {
                $possivel[] = floor($rec['quantidade_estoque'] / $rec['quantidade_usada']);
            }
        }
        return (count($possivel) > 0) ? (int) min($possivel) : 0;
    }
    return 0;
}

/**
 * Procura um ingrediente pelo nome.
 * Se não existir, cria-o com estoque inicial.
 * Retorna o ID do ingrediente.
 */
function find_or_create_ingrediente(mysqli $conn, string $nome, string $unidade, float $qtd_inicial = 0): int
{
    $nome_esc = $conn->real_escape_string($nome);
    $check = $conn->query("SELECT id FROM ingredientes WHERE nome = '$nome_esc'");

    if ($check && $check->num_rows > 0) {
        return (int) $check->fetch_assoc()['id'];
    }

    $unidade_esc = $conn->real_escape_string($unidade);
    $conn->query("INSERT INTO ingredientes (nome, unidade_medida, quantidade_estoque)
                  VALUES ('$nome_esc', '$unidade_esc', $qtd_inicial)");
    return (int) $conn->insert_id;
}

/**
 * Soma uma quantidade ao estoque de um ingrediente (por ID).
 */
function adicionar_estoque_ingrediente(mysqli $conn, int $id, float $quantidade): bool
{
    $sql = "UPDATE ingredientes
            SET quantidade_estoque = quantidade_estoque + $quantidade
            WHERE id = $id";
    return (bool) $conn->query($sql);
}

/* ------------------------------------------------------------------ */
/*  Vendas                                                            */
/* ------------------------------------------------------------------ */

/**
 * Retorna o total (soma) das vendas do dia corrente.
 */
function get_total_vendas_hoje(mysqli $conn): float
{
    $res = $conn->query("SELECT SUM(total_venda) as total FROM vendas WHERE DATE(data_venda) = CURDATE()");
    if ($res instanceof mysqli_result) {
        $row = $res->fetch_assoc();
        return (float) ($row['total'] ?? 0);
    }
    return 0;
}

/**
 * Retorna um array com os detalhes de cada venda do dia,
 * incluindo nome do produto e preço unitário.
 */
function get_detalhes_vendas_hoje(mysqli $conn): array
{
    $hoje = date('Y-m-d');
    $sql = "SELECT v.*, p.nome, p.preco_venda,
                   (v.quantidade * p.preco_venda) as subtotal
            FROM vendas v
            JOIN produtos p ON v.produto_id = p.id
            WHERE DATE(v.data_venda) = '$hoje'
            ORDER BY v.data_venda DESC";
    $res = $conn->query($sql);

    $vendas = [];
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $vendas[] = $row;
        }
    }
    return $vendas;
}

/**
 * Conta quantos ingredientes têm estoque em nível crítico (<= 5).
 */
function get_itens_criticos(mysqli $conn): int
{
    $res = $conn->query("SELECT COUNT(*) as total FROM ingredientes WHERE quantidade_estoque <= 5");
    if ($res instanceof mysqli_result) {
        $row = $res->fetch_assoc();
        return (int) ($row['total'] ?? 0);
    }
    return 0;
}

/* ------------------------------------------------------------------ */
/*  Renderização parcial (HTML)                                       */
/* ------------------------------------------------------------------ */

/**
 * Gera as <option> de um <datalist> com todos os nomes
 * de ingredientes cadastrados.
 */
function render_ingredientes_datalist(mysqli $conn): string
{
    $html = '';
    $res = $conn->query("SELECT nome FROM ingredientes");
    if ($res) {
        while ($i = $res->fetch_assoc()) {
            $html .= "<option value='" . htmlspecialchars($i['nome'], ENT_QUOTES) . "'>";
        }
    }
    return $html;
}
?>

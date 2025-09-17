<?php
// traducao.php  — SALVE SEM BOM e sem espaços antes de <?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=UTF-8');

$jsonPath = __DIR__ . '/dicionario.json';
if (!is_file($jsonPath)) {
    echo json_encode(['traducao'=>'Dicionário não encontrado','pronuncia'=>''], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents($jsonPath);
$dicionario = json_decode($raw, true);
if (!is_array($dicionario)) {
    echo json_encode(['traducao'=>'Dicionário inválido','pronuncia'=>''], JSON_UNESCAPED_UNICODE);
    exit;
}

$textoInput = $_POST['texto'] ?? '';
$direcao = $_POST['direcao'] ?? 'pt';

// Normaliza: lower, trim, remove BOM, translitera acentos, remove pontuação, colapsa espaços
function normaliza($s) {
    $s = (string)$s;
    $s = preg_replace('/^\x{FEFF}/u', '', $s); // remove BOM se houver
    $s = trim($s);
    $s = mb_strtolower($s, 'UTF-8');
    // translitera acentos para ascii (se disponível)
    $tmp = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    if ($tmp !== false) $s = $tmp;
    // remove caracteres não alfanuméricos (deixa apenas letras/números/espacos)
    $s = preg_replace('/[^a-z0-9\s]/i', '', $s);
    // colapsa espaços
    $s = preg_replace('/\s+/u', ' ', $s);
    return trim($s);
}

$texto = normaliza($textoInput);
$resultado = ['traducao' => 'Não encontrado', 'pronuncia' => ''];

// 1) procura em palavras: compara tanto a chave PT quanto o campo 'traducao' (EN)
if (!empty($dicionario['palavras']) && is_array($dicionario['palavras'])) {
    foreach ($dicionario['palavras'] as $pt => $dados) {
        if (normaliza($pt) === $texto) {
            // pt -> en (retorna tradução + pronúncia)
            $resultado = [
                'traducao' => $dados['traducao'] ?? '',
                'pronuncia' => $dados['pronuncia'] ?? ''
            ];
            echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (isset($dados['traducao']) && normaliza($dados['traducao']) === $texto) {
            // en -> pt (retorna a chave PT, sem pronúncia)
            $resultado = ['traducao' => $pt, 'pronuncia' => ''];
            echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}

// 2) procura em frases: mesma lógica
if (!empty($dicionario['frases']) && is_array($dicionario['frases'])) {
    foreach ($dicionario['frases'] as $pt => $dados) {
        if (normaliza($pt) === $texto) {
            $resultado = [
                'traducao' => $dados['traducao'] ?? '',
                'pronuncia' => $dados['pronuncia'] ?? ''
            ];
            echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (isset($dados['traducao']) && normaliza($dados['traducao']) === $texto) {
            $resultado = ['traducao' => $pt, 'pronuncia' => ''];
            echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}

// 3) nada encontrado
echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
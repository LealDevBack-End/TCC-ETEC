<?php
header("Content-Type: application/json; charset=utf-8");

// Conexão básica com o banco
$conn = new mysqli("localhost","root","","passe_virtual");
if ($conn->connect_error) {
    die(json_encode(["ok"=>false,"erro"=>"falha_conexao_banco"]));
}

// Chave secreta para autorização
$chave_secreta = "meu-segredo";
$chave_recebida = $_GET["k"] ?? $_POST["k"] ?? "";
if ($chave_recebida !== $chave_secreta) {
    http_response_code(401);
    echo json_encode(["ok"=>false,"erro"=>"não_autorizado"]);
    exit;
}

// Receber código do QR e tarifa
$codigo_qr = $_GET["code"] ?? $_POST["code"] ?? "";
$tarifa = floatval($_GET["fare"] ?? $_POST["fare"] ?? 4.50);
if (!$codigo_qr) {
    http_response_code(422);
    echo json_encode(["ok"=>false,"erro"=>"codigo_faltando"]);
    exit;
}

// Buscar QR code no banco
$resultado = $conn->query("SELECT * FROM qrcodes WHERE codigo='$codigo_qr' LIMIT 1");
$qr = $resultado->fetch_assoc();
if (!$qr) {
    echo json_encode(["ok"=>false,"erro"=>"codigo_nao_encontrado"]);
    exit;
}
if ($qr["usado_em"]) {
    echo json_encode(["ok"=>false,"erro"=>"ja_usado"]);
    exit;
}
if (strtotime($qr["expira_em"]) < time()) {
    echo json_encode(["ok"=>false,"erro"=>"expirado"]);
    exit;
}

// Cobrar tarifa e marcar QR como usado
$id_usuario = intval($qr["id_usuario"]);
$agora = date('Y-m-d H:i:s');
$conn->query("UPDATE usuarios SET saldo=saldo-$tarifa WHERE id=$id_usuario");
$conn->query("UPDATE qrcodes SET usado_em='$agora' WHERE id=".$qr["id"]);
$conn->query("INSERT INTO transacoes (id_usuario,tipo,valor,descricao) VALUES ($id_usuario,'debito',-$tarifa,'Passagem cobrada via QR')");

// Retornar sucesso
echo json_encode(["ok"=>true,"usuario_id"=>$id_usuario,"tarifa"=>$tarifa]);
?>

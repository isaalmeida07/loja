<?php
include("conexao.php");

$fornecedor_id = $_POST['fornecedor_id'];
$vendedor_id = $_POST['vendedor_id'];
$cliente_id = !empty($_POST['cliente_id']) ? $_POST['cliente_id'] : null;
$preco = isset($_POST['preco']) ? $_POST['preco'] : 0;
$qtd = isset($_POST['quantidade']) ? $_POST['quantidade'] : 0;


// 🔴 VALIDA FORNECEDOR (RESOLVE SEU ERRO)
$stmt = $conn->prepare("SELECT id FROM fornecedor WHERE id = ?");
$stmt->execute([$fornecedor_id]);

if ($stmt->rowCount() == 0) {
    echo "<script>
    alert('Fornecedor NÃO existe!');
    window.history.back();
    </script>";
    exit;
}


// INSERT (igual ao seu)
$sql = $conn->prepare("
    INSERT INTO estoque
    (fornecedor_id, vendedor_id, cliente_id, preco_produto, qtd_disponivel)
    VALUES
    (?, ?, ?, ?, ?)
");

$sql->execute([
    $fornecedor_id,
    $vendedor_id,
    $cliente_id,
    $preco,
    $qtd
]);

echo "<script>
alert('Estoque cadastrado!');
window.location='painel.php';
</script>";
?>
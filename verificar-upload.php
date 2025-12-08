<?php
/**
 * Script de diagnóstico e correção de permissões para upload
 * Acesse em: http://localhost/solum-tcc-main/verificar-upload.php
 */

echo "<h1>Diagnóstico de Upload de Loja</h1>";

$dirs = [
    'assets/lojas',
    'assets/produtos',
    'assets/imagens'
];

foreach ($dirs as $dir) {
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $dir;
    echo "<hr>";
    echo "<h3>Diretório: $dir</h3>";
    
    if (!is_dir($fullPath)) {
        echo "<p style='color: red;'>❌ Diretório não existe: $fullPath</p>";
        if (mkdir($fullPath, 0777, true)) {
            echo "<p style='color: green;'>✅ Diretório criado com sucesso</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Diretório existe</p>";
    }
    
    // Verifica se é gravável
    if (is_writable($fullPath)) {
        echo "<p style='color: green;'>✅ Diretório é gravável</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Diretório NÃO é gravável. Tentando corrigir permissões...</p>";
        if (chmod($fullPath, 0777)) {
            echo "<p style='color: green;'>✅ Permissões corrigidas</p>";
        } else {
            echo "<p style='color: red;'>❌ Falha ao corrigir permissões</p>";
        }
    }
    
    // Testa upload de arquivo
    echo "<p><strong>Teste de upload:</strong></p>";
    $testFile = $fullPath . DIRECTORY_SEPARATOR . 'teste_' . time() . '.txt';
    if (file_put_contents($testFile, 'teste de escrita')) {
        echo "<p style='color: green;'>✅ Arquivo de teste criado com sucesso</p>";
        unlink($testFile);
        echo "<p style='color: green;'>✅ Arquivo de teste removido com sucesso</p>";
    } else {
        echo "<p style='color: red;'>❌ Falha ao criar arquivo de teste</p>";
    }
}

echo "<hr>";
echo "<h3>Configurações do PHP relevantes:</h3>";
echo "<ul>";
echo "<li><strong>upload_tmp_dir:</strong> " . (ini_get('upload_tmp_dir') ?: 'padrão') . "</li>";
echo "<li><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</li>";
echo "<li><strong>post_max_size:</strong> " . ini_get('post_max_size') . "</li>";
echo "<li><strong>file_uploads:</strong> " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='index.php'>Voltar ao início</a></p>";
?>

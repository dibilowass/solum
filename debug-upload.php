<?php
/**
 * Script de DEBUG - Mostra caminhos e informações do servidor
 * Acesse em: https://solum.hubsapiens.com.br/debug-upload.php
 */

echo "<h1>🔍 Debug - Informações de Upload</h1>";
echo "<style>
    body { font-family: Arial; margin: 20px; }
    .info-box { background: #f0f0f0; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #2196F3; }
    code { background: #e0e0e0; padding: 2px 5px; border-radius: 3px; font-weight: bold; }
    .path { background: #fff; padding: 10px; border: 1px solid #ddd; border-radius: 3px; word-break: break-all; font-family: monospace; }
</style>";

echo "<div class='info-box'>";
echo "<h2>📁 Caminhos Detectados:</h2>";
echo "<p><strong>__FILE__:</strong><br><code class='path'>" . __FILE__ . "</code></p>";
echo "<p><strong>dirname(__FILE__):</strong><br><code class='path'>" . dirname(__FILE__) . "</code></p>";
echo "<p><strong>\$_SERVER['DOCUMENT_ROOT']:</strong><br><code class='path'>" . $_SERVER['DOCUMENT_ROOT'] . "</code></p>";
echo "<p><strong>getcwd():</strong><br><code class='path'>" . getcwd() . "</code></p>";
echo "</div>";

echo "<div class='info-box'>";
echo "<h2>📊 Informações do Servidor:</h2>";
echo "<ul>";
echo "<li><strong>PHP Version:</strong> " . phpversion() . "</li>";
echo "<li><strong>OS:</strong> " . php_uname() . "</li>";
echo "<li><strong>Servidor Web:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "<li><strong>Host:</strong> " . $_SERVER['HTTP_HOST'] . "</li>";
echo "<li><strong>User Atual:</strong> " . get_current_user() . "</li>";
echo "</ul>";
echo "</div>";

echo "<div class='info-box'>";
echo "<h2>✅ Verificação de Pastas:</h2>";

$uploadDir = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'lojas';
echo "<p><strong>Caminho de Upload:</strong><br><code class='path'>" . $uploadDir . "</code></p>";

if (is_dir($uploadDir)) {
    echo "<p style='color: green;'>✅ Pasta existe</p>";
} else {
    echo "<p style='color: red;'>❌ Pasta NÃO existe</p>";
}

if (is_writable($uploadDir)) {
    echo "<p style='color: green;'>✅ Pasta é gravável</p>";
} else {
    echo "<p style='color: red;'>❌ Pasta NÃO é gravável</p>";
    echo "<p>Permissões atuais: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "</p>";
}

// Testa escrita
$testFile = $uploadDir . DIRECTORY_SEPARATOR . 'teste_' . time() . '.txt';
if (@file_put_contents($testFile, 'teste')) {
    echo "<p style='color: green;'>✅ Teste de escrita bem-sucedido</p>";
    @unlink($testFile);
} else {
    echo "<p style='color: red;'>❌ Falha ao escrever arquivo de teste</p>";
}

echo "</div>";

echo "<div class='info-box'>";
echo "<h2>📋 Configuração PHP Relevante:</h2>";
echo "<ul>";
echo "<li><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</li>";
echo "<li><strong>post_max_size:</strong> " . ini_get('post_max_size') . "</li>";
echo "<li><strong>file_uploads:</strong> " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</li>";
echo "<li><strong>max_file_uploads:</strong> " . ini_get('max_file_uploads') . "</li>";
echo "</ul>";
echo "</div>";

echo "<hr>";
echo "<p><a href='pag-cadastro-loja.php'>← Voltar ao cadastro de loja</a> | <a href='index.php'>← Voltar ao início</a></p>";
?>

<?php
/**
 * Script para CORRIGIR permissões de upload
 * Acesse em: https://solum.hubsapiens.com.br/corrigir-upload.php
 */

echo "<h1>🔧 Corrigindo Permissões de Upload</h1>";
echo "<style>
    body { font-family: Arial; margin: 20px; background: #f5f5f5; }
    .success { background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin: 10px 0; border-radius: 5px; color: #155724; }
    .error { background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; margin: 10px 0; border-radius: 5px; color: #721c24; }
    .info { background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; margin: 10px 0; border-radius: 5px; color: #0c5460; }
    code { background: #e0e0e0; padding: 2px 5px; border-radius: 3px; }
</style>";

$dirs = [
    'assets',
    'assets/lojas',
    'assets/produtos',
    'assets/imagens'
];

$baseDir = __DIR__;

echo "<div class='info'>";
echo "<strong>📁 Diretório Base:</strong> <code>$baseDir</code>";
echo "</div>";

foreach ($dirs as $dir) {
    $fullPath = $baseDir . DIRECTORY_SEPARATOR . $dir;
    echo "<hr>";
    echo "<h3>Processando: <code>$dir</code></h3>";
    echo "<p>Caminho completo: <code>$fullPath</code></p>";
    
    // Verifica se existe
    if (!is_dir($fullPath)) {
        echo "<div class='error'>❌ Diretório não existe</div>";
        echo "<p>Criando...</p>";
        if (@mkdir($fullPath, 0777, true)) {
            echo "<div class='success'>✅ Diretório criado com sucesso</div>";
            @chmod($fullPath, 0777);
        } else {
            echo "<div class='error'>❌ Falha ao criar diretório</div>";
            continue;
        }
    } else {
        echo "<div class='success'>✅ Diretório existe</div>";
    }
    
    // Verifica permissões
    $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
    echo "<p>Permissões atuais: <code>$perms</code></p>";
    
    // Verifica se é gravável
    if (is_writable($fullPath)) {
        echo "<div class='success'>✅ Diretório é gravável</div>";
    } else {
        echo "<div class='error'>⚠️ Diretório NÃO é gravável. Tentando corrigir...</div>";
        if (@chmod($fullPath, 0777)) {
            echo "<div class='success'>✅ Permissões corrigidas para 0777</div>";
        } else {
            echo "<div class='error'>❌ Falha ao mudar permissões</div>";
        }
    }
    
    // Testa escrita
    $testFile = $fullPath . DIRECTORY_SEPARATOR . '.test_' . time() . '_write.txt';
    if (@file_put_contents($testFile, 'teste de escrita')) {
        echo "<div class='success'>✅ Teste de escrita bem-sucedido</div>";
        @unlink($testFile);
    } else {
        echo "<div class='error'>❌ Falha ao testar escrita - Verifique as permissões do servidor</div>";
    }
}

echo "<hr>";
echo "<h2>📋 Configuração PHP</h2>";
echo "<ul>";
echo "<li><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</li>";
echo "<li><strong>post_max_size:</strong> " . ini_get('post_max_size') . "</li>";
echo "<li><strong>file_uploads:</strong> " . (ini_get('file_uploads') ? 'ON' : 'OFF') . "</li>";
echo "<li><strong>User:</strong> " . get_current_user() . "</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='debug-upload.php'>← Debug</a> | <a href='pag-cadastro-loja.php'>← Cadastro Loja</a> | <a href='index.php'>← Início</a></p>";
?>

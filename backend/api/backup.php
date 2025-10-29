<?php
/**
 * API de Backup e Restore Manual
 * Permite administradores fazer backup e restauração do banco de dados
 */

require_once '../config/config.php';

// Requer autenticação de administrador
requireAuth('admin');

$method = $_SERVER['REQUEST_METHOD'];
$security = $GLOBALS['security'];
$db = $GLOBALS['db']->getConnection();

// Diretórios
$dbPath = DB_PATH;
$backupDir = dirname(__DIR__) . '/data/backups';

// Criar diretório de backups se não existir
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

try {
    switch ($method) {
        case 'GET':
            // Listar backups disponíveis
            listarBackups();
            break;
            
        case 'POST':
            // Criar novo backup
            criarBackup();
            break;
            
        case 'PUT':
            // Restaurar backup
            restaurarBackup();
            break;
            
        case 'DELETE':
            // Deletar backup
            deletarBackup();
            break;
            
        default:
            jsonResponse(false, 'Método não permitido', null, 405);
    }
    
} catch (Exception $e) {
    error_log("Erro no backup: " . $e->getMessage());
    jsonResponse(false, 'Erro ao processar operação de backup: ' . $e->getMessage());
}

/**
 * Lista todos os backups disponíveis
 */
function listarBackups() {
    global $backupDir;
    
    $backups = [];
    $files = glob($backupDir . '/backup_*.db');
    
    foreach ($files as $file) {
        $backups[] = [
            'nome' => basename($file),
            'tamanho' => formatarTamanho(filesize($file)),
            'tamanho_bytes' => filesize($file),
            'data_criacao' => date('Y-m-d H:i:s', filemtime($file)),
            'timestamp' => filemtime($file)
        ];
    }
    
    // Ordenar por data mais recente
    usort($backups, function($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });
    
    jsonResponse(true, 'Backups listados com sucesso', [
        'backups' => $backups,
        'total' => count($backups),
        'espaco_total' => formatarTamanho(array_sum(array_column($backups, 'tamanho_bytes')))
    ]);
}

/**
 * Cria um novo backup do banco de dados
 */
function criarBackup() {
    global $dbPath, $backupDir, $security;
    
    if (!file_exists($dbPath)) {
        jsonResponse(false, 'Banco de dados não encontrado');
    }
    
    // Nome do backup com timestamp
    $timestamp = date('Y-m-d_H-i-s');
    $backupName = "backup_{$timestamp}.db";
    $backupPath = $backupDir . '/' . $backupName;
    
    // Copiar banco de dados
    if (!copy($dbPath, $backupPath)) {
        jsonResponse(false, 'Erro ao criar backup');
    }
    
    // Verificar integridade do backup
    try {
        $testDb = new PDO('sqlite:' . $backupPath);
        $testDb->query("SELECT COUNT(*) FROM usuarios");
        $testDb = null;
    } catch (Exception $e) {
        unlink($backupPath);
        jsonResponse(false, 'Backup criado mas falhou na verificação de integridade');
    }
    
    // Registrar auditoria
    $userId = $_SESSION['user_id'] ?? 0;
    $userName = $_SESSION['user_name'] ?? 'Sistema';
    $ip = $security->getClientIP();
    
    $logDb = new PDO('sqlite:' . $dbPath);
    $stmt = $logDb->prepare("
        INSERT INTO audit_log (usuario_id, usuario_nome, acao, detalhes, ip, created_at)
        VALUES (?, ?, ?, ?, ?, datetime('now'))
    ");
    $stmt->execute([
        $userId,
        $userName,
        'backup_criado',
        "Backup manual criado: {$backupName}",
        $ip
    ]);
    
    // Limpar backups antigos (manter apenas últimos 10)
    limparBackupsAntigos();
    
    jsonResponse(true, 'Backup criado com sucesso', [
        'backup' => [
            'nome' => $backupName,
            'tamanho' => formatarTamanho(filesize($backupPath)),
            'data_criacao' => date('Y-m-d H:i:s')
        ]
    ]);
}

/**
 * Restaura um backup específico
 */
function restaurarBackup() {
    global $dbPath, $backupDir, $security;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $backupName = $security->sanitizeInput($input['backup'] ?? '');
    
    if (empty($backupName)) {
        jsonResponse(false, 'Nome do backup é obrigatório');
    }
    
    // Validar nome do arquivo (segurança)
    if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.db$/', $backupName)) {
        jsonResponse(false, 'Nome de backup inválido');
    }
    
    $backupPath = $backupDir . '/' . $backupName;
    
    if (!file_exists($backupPath)) {
        jsonResponse(false, 'Backup não encontrado');
    }
    
    // Criar backup de segurança antes de restaurar
    $safetyBackup = $dbPath . '.before_restore_' . time();
    if (!copy($dbPath, $safetyBackup)) {
        jsonResponse(false, 'Erro ao criar backup de segurança');
    }
    
    // Verificar integridade do backup a ser restaurado
    try {
        $testDb = new PDO('sqlite:' . $backupPath);
        $result = $testDb->query("SELECT COUNT(*) FROM usuarios");
        if (!$result) {
            throw new Exception('Backup corrompido');
        }
        $testDb = null;
    } catch (Exception $e) {
        jsonResponse(false, 'Backup corrompido ou inválido');
    }
    
    // Fechar todas as conexões
    $GLOBALS['db'] = null;
    
    // Aguardar um pouco para garantir que conexões sejam fechadas
    usleep(100000); // 100ms
    
    // Restaurar backup
    if (!copy($backupPath, $dbPath)) {
        // Restaurar backup de segurança em caso de erro
        copy($safetyBackup, $dbPath);
        unlink($safetyBackup);
        jsonResponse(false, 'Erro ao restaurar backup');
    }
    
    // Remover backup de segurança
    unlink($safetyBackup);
    
    // Registrar auditoria
    $userId = $_SESSION['user_id'] ?? 0;
    $userName = $_SESSION['user_name'] ?? 'Sistema';
    $ip = $security->getClientIP();
    
    try {
        $logDb = new PDO('sqlite:' . $dbPath);
        $stmt = $logDb->prepare("
            INSERT INTO audit_log (usuario_id, usuario_nome, acao, detalhes, ip, created_at)
            VALUES (?, ?, ?, ?, ?, datetime('now'))
        ");
        $stmt->execute([
            $userId,
            $userName,
            'backup_restaurado',
            "Backup restaurado: {$backupName}",
            $ip
        ]);
    } catch (Exception $e) {
        // Silenciar erro de auditoria após restore
    }
    
    jsonResponse(true, 'Backup restaurado com sucesso', [
        'backup' => $backupName,
        'mensagem' => 'Sistema restaurado. Recomenda-se fazer logout e login novamente.'
    ]);
}

/**
 * Deleta um backup específico
 */
function deletarBackup() {
    global $backupDir, $security;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $backupName = $security->sanitizeInput($input['backup'] ?? '');
    
    if (empty($backupName)) {
        jsonResponse(false, 'Nome do backup é obrigatório');
    }
    
    // Validar nome do arquivo (segurança)
    if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.db$/', $backupName)) {
        jsonResponse(false, 'Nome de backup inválido');
    }
    
    $backupPath = $backupDir . '/' . $backupName;
    
    if (!file_exists($backupPath)) {
        jsonResponse(false, 'Backup não encontrado');
    }
    
    if (!unlink($backupPath)) {
        jsonResponse(false, 'Erro ao deletar backup');
    }
    
    // Registrar auditoria
    $userId = $_SESSION['user_id'] ?? 0;
    $userName = $_SESSION['user_name'] ?? 'Sistema';
    $ip = $security->getClientIP();
    
    $logDb = new PDO('sqlite:' . DB_PATH);
    $stmt = $logDb->prepare("
        INSERT INTO audit_log (usuario_id, usuario_nome, acao, detalhes, ip, created_at)
        VALUES (?, ?, ?, ?, ?, datetime('now'))
    ");
    $stmt->execute([
        $userId,
        $userName,
        'backup_deletado',
        "Backup deletado: {$backupName}",
        $ip
    ]);
    
    jsonResponse(true, 'Backup deletado com sucesso');
}

/**
 * Limpa backups antigos, mantendo apenas os últimos 10
 */
function limparBackupsAntigos() {
    global $backupDir;
    
    $files = glob($backupDir . '/backup_*.db');
    
    if (count($files) <= 10) {
        return;
    }
    
    // Ordenar por data de modificação
    usort($files, function($a, $b) {
        return filemtime($a) - filemtime($b);
    });
    
    // Deletar os mais antigos
    $paraRemover = array_slice($files, 0, count($files) - 10);
    foreach ($paraRemover as $file) {
        unlink($file);
    }
}

/**
 * Formata tamanho de arquivo em formato legível
 */
function formatarTamanho($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    
    return round($bytes, 2) . ' ' . $units[$pow];
}
?>

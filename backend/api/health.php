<?php
/**
 * API de Health Check e Monitoramento
 * Fornece informações sobre saúde e performance do sistema
 */

require_once '../config/config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    jsonResponse(false, 'Método não permitido', null, 405);
}

// Endpoint público de health check básico (sem autenticação)
// Para métricas detalhadas, requer autenticação admin
$endpoint = $_GET['endpoint'] ?? 'basic';

try {
    switch ($endpoint) {
        case 'basic':
            healthCheckBasico();
            break;
            
        case 'detailed':
            requireAuth('admin');
            healthCheckDetalhado();
            break;
            
        case 'metrics':
            requireAuth('admin');
            metricas();
            break;
            
        default:
            jsonResponse(false, 'Endpoint inválido', null, 404);
    }
    
} catch (Exception $e) {
    error_log("Erro no health check: " . $e->getMessage());
    jsonResponse(false, 'Erro ao verificar saúde do sistema', null, 500);
}

/**
 * Health check básico - público
 */
function healthCheckBasico() {
    $startTime = microtime(true);
    
    $checks = [
        'status' => 'operational',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => defined('CURRENT_VERSION') ? CURRENT_VERSION : '1.0.0'
    ];
    
    // Verificar banco de dados
    try {
        $db = $GLOBALS['db']->getConnection();
        $stmt = $db->query("SELECT 1");
        $checks['database'] = 'ok';
    } catch (Exception $e) {
        $checks['database'] = 'error';
        $checks['status'] = 'degraded';
    }
    
    // Verificar diretório de dados
    $dataDir = dirname(__DIR__) . '/data';
    $checks['data_directory'] = is_writable($dataDir) ? 'ok' : 'error';
    
    if ($checks['data_directory'] === 'error') {
        $checks['status'] = 'degraded';
    }
    
    // Tempo de resposta
    $responseTime = round((microtime(true) - $startTime) * 1000, 2);
    $checks['response_time_ms'] = $responseTime;
    
    $httpCode = $checks['status'] === 'operational' ? 200 : 503;
    
    jsonResponse(true, 'Health check concluído', $checks, $httpCode);
}

/**
 * Health check detalhado - requer admin
 */
function healthCheckDetalhado() {
    $startTime = microtime(true);
    $db = $GLOBALS['db']->getConnection();
    
    $checks = [
        'status' => 'operational',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => defined('CURRENT_VERSION') ? CURRENT_VERSION : '1.0.0',
        'checks' => []
    ];
    
    // 1. Verificar banco de dados
    try {
        $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
        $totalUsuarios = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        $checks['checks']['database'] = [
            'status' => 'ok',
            'usuarios_count' => $totalUsuarios,
            'database_file' => file_exists(DB_PATH) ? 'exists' : 'missing',
            'database_size' => formatarTamanho(filesize(DB_PATH)),
            'writable' => is_writable(DB_PATH) ? 'yes' : 'no'
        ];
    } catch (Exception $e) {
        $checks['checks']['database'] = [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
        $checks['status'] = 'degraded';
    }
    
    // 2. Verificar PHP
    $checks['checks']['php'] = [
        'status' => 'ok',
        'version' => PHP_VERSION,
        'extensions' => [
            'pdo' => extension_loaded('pdo') ? 'loaded' : 'missing',
            'sqlite3' => extension_loaded('sqlite3') ? 'loaded' : 'missing',
            'json' => extension_loaded('json') ? 'loaded' : 'missing'
        ],
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time')
    ];
    
    // Verificar extensões críticas
    if (!extension_loaded('pdo') || !extension_loaded('sqlite3')) {
        $checks['checks']['php']['status'] = 'error';
        $checks['status'] = 'critical';
    }
    
    // 3. Verificar sistema de arquivos
    $dataDir = dirname(__DIR__) . '/data';
    $backupDir = $dataDir . '/backups';
    $logsDir = dirname(__DIR__) . '/logs';
    
    $checks['checks']['filesystem'] = [
        'status' => 'ok',
        'directories' => [
            'data' => [
                'exists' => is_dir($dataDir),
                'writable' => is_writable($dataDir),
                'size' => is_dir($dataDir) ? formatarTamanho(getDirSize($dataDir)) : 'N/A'
            ],
            'backups' => [
                'exists' => is_dir($backupDir),
                'writable' => is_writable($backupDir),
                'count' => is_dir($backupDir) ? count(glob($backupDir . '/backup_*.db')) : 0
            ],
            'logs' => [
                'exists' => is_dir($logsDir),
                'writable' => is_writable($logsDir)
            ]
        ]
    ];
    
    // 4. Verificar sessões
    $checks['checks']['sessions'] = [
        'status' => 'ok',
        'handler' => ini_get('session.save_handler'),
        'gc_maxlifetime' => ini_get('session.gc_maxlifetime') . 's',
        'active_sessions' => contarSessoesAtivas()
    ];
    
    // 5. Verificar segurança
    $checks['checks']['security'] = [
        'status' => 'ok',
        'https' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'enabled' : 'disabled',
        'session_cookie_httponly' => ini_get('session.cookie_httponly') ? 'enabled' : 'disabled',
        'session_cookie_secure' => ini_get('session.cookie_secure') ? 'enabled' : 'disabled'
    ];
    
    // 6. Estatísticas do sistema
    $checks['checks']['statistics'] = [
        'status' => 'ok',
        'registros_hoje' => contarRegistrosHoje($db),
        'usuarios_ativos' => contarUsuariosAtivos($db),
        'ultimo_acesso' => getUltimoAcesso($db)
    ];
    
    // Tempo de resposta
    $responseTime = round((microtime(true) - $startTime) * 1000, 2);
    $checks['response_time_ms'] = $responseTime;
    
    // Performance
    $checks['performance'] = [
        'response_time_ms' => $responseTime,
        'memory_used' => formatarTamanho(memory_get_usage(true)),
        'memory_peak' => formatarTamanho(memory_get_peak_usage(true))
    ];
    
    $httpCode = $checks['status'] === 'operational' ? 200 : 503;
    
    jsonResponse(true, 'Health check detalhado concluído', $checks, $httpCode);
}

/**
 * Métricas de performance
 */
function metricas() {
    $db = $GLOBALS['db']->getConnection();
    
    $metricas = [
        'timestamp' => date('Y-m-d H:i:s'),
        'periodo' => '30 dias',
        'dados' => []
    ];
    
    // Registros por dia (últimos 30 dias)
    $stmt = $db->query("
        SELECT DATE(data) as dia, COUNT(*) as total
        FROM pontos
        WHERE data >= date('now', '-30 days')
        GROUP BY DATE(data)
        ORDER BY dia DESC
    ");
    $metricas['dados']['registros_por_dia'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Total de registros
    $stmt = $db->query("SELECT COUNT(*) as total FROM pontos");
    $metricas['dados']['total_registros'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Usuários ativos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE ativo = 1");
    $metricas['dados']['usuarios_ativos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Departamentos
    $stmt = $db->query("SELECT COUNT(*) as total FROM departamentos WHERE ativo = 1");
    $metricas['dados']['departamentos_ativos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Acessos por tipo (últimos 7 dias)
    $stmt = $db->query("
        SELECT acao, COUNT(*) as total
        FROM audit_log
        WHERE created_at >= datetime('now', '-7 days')
        AND acao IN ('login_success', 'login_failed')
        GROUP BY acao
    ");
    $metricas['dados']['acessos_ultimos_7_dias'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Top 5 usuários mais ativos (por registros de ponto)
    $stmt = $db->query("
        SELECT u.nome, COUNT(p.id) as total_registros
        FROM usuarios u
        LEFT JOIN pontos p ON u.id = p.usuario_id
        WHERE p.data >= date('now', '-30 days')
        GROUP BY u.id
        ORDER BY total_registros DESC
        LIMIT 5
    ");
    $metricas['dados']['usuarios_mais_ativos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Tamanho do banco de dados
    $metricas['dados']['database_size'] = formatarTamanho(filesize(DB_PATH));
    
    // Backups disponíveis
    $backupDir = dirname(__DIR__) . '/data/backups';
    $backupsCount = is_dir($backupDir) ? count(glob($backupDir . '/backup_*.db')) : 0;
    $metricas['dados']['backups_disponiveis'] = $backupsCount;
    
    jsonResponse(true, 'Métricas coletadas com sucesso', $metricas);
}

/**
 * Funções auxiliares
 */

function formatarTamanho($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    
    return round($bytes, 2) . ' ' . $units[$pow];
}

function getDirSize($dir) {
    $size = 0;
    foreach (glob(rtrim($dir, '/').'/*', GLOB_NOSORT) as $each) {
        $size += is_file($each) ? filesize($each) : getDirSize($each);
    }
    return $size;
}

function contarSessoesAtivas() {
    // Estimativa baseada em sessões no banco
    $db = $GLOBALS['db']->getConnection();
    $stmt = $db->query("
        SELECT COUNT(DISTINCT usuario_id) 
        FROM audit_log 
        WHERE acao = 'login_success' 
        AND created_at >= datetime('now', '-4 hours')
    ");
    return $stmt->fetchColumn();
}

function contarRegistrosHoje($db) {
    $stmt = $db->query("
        SELECT COUNT(*) 
        FROM pontos 
        WHERE data = date('now')
    ");
    return $stmt->fetchColumn();
}

function contarUsuariosAtivos($db) {
    $stmt = $db->query("
        SELECT COUNT(*) 
        FROM usuarios 
        WHERE ativo = 1
    ");
    return $stmt->fetchColumn();
}

function getUltimoAcesso($db) {
    $stmt = $db->query("
        SELECT created_at 
        FROM audit_log 
        WHERE acao = 'login_success' 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $result = $stmt->fetchColumn();
    return $result ? $result : 'Nenhum acesso registrado';
}
?>

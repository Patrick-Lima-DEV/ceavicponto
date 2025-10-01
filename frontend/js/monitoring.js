/**
 * Sistema de Health Check e Monitoramento
 * Exibe status e métricas do sistema
 */

let intervalHealthCheck = null;

/**
 * Inicializa o módulo de monitoramento
 */
function inicializarMonitoramento() {
    carregarHealthCheck();
    carregarMetricas();
    
    // Auto-refresh a cada 60 segundos
    intervalHealthCheck = setInterval(() => {
        carregarHealthCheck();
        carregarMetricas();
    }, 60000);
}

/**
 * Para o monitoramento automático
 */
function pararMonitoramento() {
    if (intervalHealthCheck) {
        clearInterval(intervalHealthCheck);
        intervalHealthCheck = null;
    }
}

/**
 * Carrega health check detalhado
 */
async function carregarHealthCheck() {
    try {
        const response = await fetch('../backend/api/health.php?endpoint=detailed', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            exibirHealthCheck(result.data);
        } else {
            console.error('Erro ao carregar health check:', result.message);
        }
        
    } catch (error) {
        console.error('Erro ao carregar health check:', error);
        exibirHealthCheckErro();
    }
}

/**
 * Exibe informações de health check
 */
function exibirHealthCheck(data) {
    const container = document.getElementById('healthCheckStatus');
    if (!container) return;
    
    const statusClass = data.status === 'operational' ? 'success' : 
                       data.status === 'degraded' ? 'warning' : 'error';
    
    const statusIcon = data.status === 'operational' ? 'check-circle' : 
                      data.status === 'degraded' ? 'exclamation-triangle' : 'times-circle';
    
    const statusText = data.status === 'operational' ? 'Sistema Operacional' : 
                      data.status === 'degraded' ? 'Sistema Degradado' : 'Sistema com Erros';
    
    let html = `
        <div class="health-status ${statusClass}">
            <div class="status-header">
                <i class="fas fa-${statusIcon}"></i>
                <h3>${statusText}</h3>
                <span class="timestamp">Atualizado em: ${data.timestamp}</span>
            </div>
            
            <div class="status-grid">
    `;
    
    // Database
    if (data.checks.database) {
        const dbStatus = data.checks.database.status === 'ok' ? 'success' : 'error';
        html += `
            <div class="status-card ${dbStatus}">
                <i class="fas fa-database"></i>
                <h4>Banco de Dados</h4>
                <p><strong>${data.checks.database.usuarios_count || 0}</strong> usuários</p>
                <p>Tamanho: ${data.checks.database.database_size || 'N/A'}</p>
                <span class="badge badge-${dbStatus}">${data.checks.database.status}</span>
            </div>
        `;
    }
    
    // PHP
    if (data.checks.php) {
        const phpStatus = data.checks.php.status === 'ok' ? 'success' : 'error';
        html += `
            <div class="status-card ${phpStatus}">
                <i class="fab fa-php"></i>
                <h4>PHP</h4>
                <p>Versão: ${data.checks.php.version}</p>
                <p>Memória: ${data.checks.php.memory_limit}</p>
                <span class="badge badge-${phpStatus}">${data.checks.php.status}</span>
            </div>
        `;
    }
    
    // Filesystem
    if (data.checks.filesystem) {
        const fsStatus = data.checks.filesystem.status === 'ok' ? 'success' : 'error';
        html += `
            <div class="status-card ${fsStatus}">
                <i class="fas fa-folder-open"></i>
                <h4>Sistema de Arquivos</h4>
                <p>Dados: ${data.checks.filesystem.directories.data.size || 'N/A'}</p>
                <p>Backups: ${data.checks.filesystem.directories.backups.count || 0}</p>
                <span class="badge badge-${fsStatus}">${data.checks.filesystem.status}</span>
            </div>
        `;
    }
    
    // Statistics
    if (data.checks.statistics) {
        html += `
            <div class="status-card info">
                <i class="fas fa-chart-line"></i>
                <h4>Estatísticas</h4>
                <p>Registros hoje: <strong>${data.checks.statistics.registros_hoje}</strong></p>
                <p>Usuários ativos: <strong>${data.checks.statistics.usuarios_ativos}</strong></p>
                <span class="badge badge-info">atualizado</span>
            </div>
        `;
    }
    
    html += `
            </div>
            
            <div class="performance-info">
                <div class="perf-item">
                    <i class="fas fa-clock"></i>
                    <span>Tempo de Resposta: <strong>${data.response_time_ms}ms</strong></span>
                </div>
                <div class="perf-item">
                    <i class="fas fa-memory"></i>
                    <span>Memória Usada: <strong>${data.performance.memory_used}</strong></span>
                </div>
                <div class="perf-item">
                    <i class="fas fa-server"></i>
                    <span>Pico de Memória: <strong>${data.performance.memory_peak}</strong></span>
                </div>
            </div>
        </div>
    `;
    
    container.innerHTML = html;
}

/**
 * Exibe erro no health check
 */
function exibirHealthCheckErro() {
    const container = document.getElementById('healthCheckStatus');
    if (!container) return;
    
    container.innerHTML = `
        <div class="health-status error">
            <div class="status-header">
                <i class="fas fa-exclamation-circle"></i>
                <h3>Erro ao Verificar Sistema</h3>
            </div>
            <p>Não foi possível obter informações do sistema. Verifique a conexão com o backend.</p>
        </div>
    `;
}

/**
 * Carrega métricas do sistema
 */
async function carregarMetricas() {
    try {
        const response = await fetch('../backend/api/health.php?endpoint=metrics', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            exibirMetricas(result.data);
        } else {
            console.error('Erro ao carregar métricas:', result.message);
        }
        
    } catch (error) {
        console.error('Erro ao carregar métricas:', error);
    }
}

/**
 * Exibe métricas do sistema
 */
function exibirMetricas(data) {
    const container = document.getElementById('metricas');
    if (!container) return;
    
    let html = `
        <div class="metrics-container">
            <h3><i class="fas fa-chart-bar"></i> Métricas do Sistema</h3>
            <p class="text-muted">Período: ${data.periodo}</p>
            
            <div class="metrics-grid">
    `;
    
    // Totais gerais
    html += `
        <div class="metric-card">
            <i class="fas fa-clipboard-check"></i>
            <h4>Total de Registros</h4>
            <p class="metric-value">${data.dados.total_registros || 0}</p>
        </div>
        
        <div class="metric-card">
            <i class="fas fa-users"></i>
            <h4>Usuários Ativos</h4>
            <p class="metric-value">${data.dados.usuarios_ativos || 0}</p>
        </div>
        
        <div class="metric-card">
            <i class="fas fa-building"></i>
            <h4>Departamentos Ativos</h4>
            <p class="metric-value">${data.dados.departamentos_ativos || 0}</p>
        </div>
        
        <div class="metric-card">
            <i class="fas fa-database"></i>
            <h4>Tamanho do Banco</h4>
            <p class="metric-value">${data.dados.database_size || 'N/A'}</p>
        </div>
    `;
    
    html += `
            </div>
    `;
    
    // Usuários mais ativos
    if (data.dados.usuarios_mais_ativos && data.dados.usuarios_mais_ativos.length > 0) {
        html += `
            <div class="metric-section">
                <h4><i class="fas fa-trophy"></i> Top 5 Usuários Mais Ativos (30 dias)</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Registros</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        data.dados.usuarios_mais_ativos.forEach((usuario, index) => {
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${usuario.nome}</td>
                    <td><strong>${usuario.total_registros}</strong></td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
    }
    
    // Registros por dia (gráfico simples)
    if (data.dados.registros_por_dia && data.dados.registros_por_dia.length > 0) {
        html += `
            <div class="metric-section">
                <h4><i class="fas fa-calendar-alt"></i> Registros por Dia (últimos 7 dias)</h4>
                <div class="chart-container">
        `;
        
        const ultimos7 = data.dados.registros_por_dia.slice(0, 7);
        const maxRegistros = Math.max(...ultimos7.map(r => r.total));
        
        ultimos7.forEach(registro => {
            const percentual = (registro.total / maxRegistros) * 100;
            const dataFormatada = new Date(registro.dia).toLocaleDateString('pt-BR');
            
            html += `
                <div class="chart-bar">
                    <span class="chart-label">${dataFormatada}</span>
                    <div class="chart-bar-bg">
                        <div class="chart-bar-fill" style="width: ${percentual}%"></div>
                    </div>
                    <span class="chart-value">${registro.total}</span>
                </div>
            `;
        });
        
        html += `
                </div>
            </div>
        `;
    }
    
    html += `
        </div>
    `;
    
    container.innerHTML = html;
}

/**
 * Força atualização manual
 */
function atualizarMonitoramento() {
    carregarHealthCheck();
    carregarMetricas();
    mostrarNotificacao('Monitoramento atualizado', 'success');
}

/**
 * Mostra notificação
 */
function mostrarNotificacao(mensagem, tipo) {
    // Tentar usar a função global se existir
    if (typeof window.mostrarNotificacao === 'function') {
        window.mostrarNotificacao(mensagem, tipo);
        return;
    }
    
    console.log(`[${tipo.toUpperCase()}] ${mensagem}`);
}

// Exportar funções para uso global
window.inicializarMonitoramento = inicializarMonitoramento;
window.pararMonitoramento = pararMonitoramento;
window.atualizarMonitoramento = atualizarMonitoramento;

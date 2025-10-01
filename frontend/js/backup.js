/**
 * Sistema de Backup e Restore Manual
 * Interface para administradores gerenciarem backups do banco de dados
 */

let backupsDisponiveis = [];

/**
 * Inicializa o módulo de backup
 */
function inicializarBackup() {
    carregarBackups();
    configurarEventListenersBackup();
}

/**
 * Configura event listeners
 */
function configurarEventListenersBackup() {
    // Botão criar backup
    const btnCriarBackup = document.getElementById('btnCriarBackup');
    if (btnCriarBackup) {
        btnCriarBackup.addEventListener('click', criarNovoBackup);
    }
    
    // Auto-refresh a cada 30 segundos
    setInterval(carregarBackups, 30000);
}

/**
 * Carrega lista de backups disponíveis
 */
async function carregarBackups() {
    try {
        const response = await fetch('../backend/api/backup.php', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            backupsDisponiveis = result.data.backups || [];
            exibirBackups(result.data);
        } else {
            console.error('Erro ao carregar backups:', result.message);
        }
        
    } catch (error) {
        console.error('Erro ao carregar backups:', error);
    }
}

/**
 * Exibe lista de backups na interface
 */
function exibirBackups(data) {
    const container = document.getElementById('listaBackups');
    if (!container) return;
    
    const infoContainer = document.getElementById('infoBackups');
    if (infoContainer) {
        infoContainer.innerHTML = `
            <div class="backup-info">
                <i class="fas fa-database"></i>
                <strong>${data.total}</strong> backup(s) disponível(is)
                <span style="margin-left: 20px;">
                    <i class="fas fa-hdd"></i>
                    Espaço total: <strong>${data.espaco_total}</strong>
                </span>
            </div>
        `;
    }
    
    if (backupsDisponiveis.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Nenhum backup disponível</p>
                <p class="text-muted">Clique em "Criar Backup" para fazer o primeiro backup do sistema</p>
            </div>
        `;
        return;
    }
    
    let html = `
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Data de Criação</th>
                    <th>Tamanho</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    backupsDisponiveis.forEach(backup => {
        html += `
            <tr>
                <td><i class="fas fa-file-archive"></i> ${backup.nome}</td>
                <td>${formatarDataHora(backup.data_criacao)}</td>
                <td>${backup.tamanho}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="restaurarBackup('${backup.nome}')" title="Restaurar">
                        <i class="fas fa-undo"></i> Restaurar
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deletarBackup('${backup.nome}')" title="Deletar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
        </table>
    `;
    
    container.innerHTML = html;
}

/**
 * Cria um novo backup
 */
async function criarNovoBackup() {
    const btn = document.getElementById('btnCriarBackup');
    if (!btn) return;
    
    // Confirmar ação
    if (!confirm('Deseja criar um backup do banco de dados atual?')) {
        return;
    }
    
    // Desabilitar botão
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Criando...';
    
    try {
        const response = await fetch('../backend/api/backup.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            mostrarNotificacao('Backup criado com sucesso!', 'success');
            await carregarBackups();
        } else {
            mostrarNotificacao('Erro ao criar backup: ' + result.message, 'error');
        }
        
    } catch (error) {
        console.error('Erro ao criar backup:', error);
        mostrarNotificacao('Erro ao criar backup', 'error');
    } finally {
        // Reabilitar botão
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus"></i> Criar Backup';
    }
}

/**
 * Restaura um backup
 */
async function restaurarBackup(backupName) {
    // Confirmar com aviso forte
    const confirmacao = confirm(
        '⚠️ ATENÇÃO: Esta ação irá substituir todos os dados atuais!\n\n' +
        `Deseja realmente restaurar o backup "${backupName}"?\n\n` +
        'Um backup de segurança será criado automaticamente antes da restauração.\n\n' +
        'Clique em OK para continuar ou Cancelar para abortar.'
    );
    
    if (!confirmacao) {
        return;
    }
    
    // Segunda confirmação
    const segundaConfirmacao = confirm(
        'Tem certeza ABSOLUTA?\n\n' +
        'Esta é sua última chance de cancelar!'
    );
    
    if (!segundaConfirmacao) {
        return;
    }
    
    try {
        mostrarNotificacao('Restaurando backup...', 'info');
        
        const response = await fetch('../backend/api/backup.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                backup: backupName
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            mostrarNotificacao(
                'Backup restaurado com sucesso! A página será recarregada em 3 segundos...',
                'success'
            );
            
            // Recarregar página após 3 segundos
            setTimeout(() => {
                window.location.reload();
            }, 3000);
        } else {
            mostrarNotificacao('Erro ao restaurar backup: ' + result.message, 'error');
        }
        
    } catch (error) {
        console.error('Erro ao restaurar backup:', error);
        mostrarNotificacao('Erro ao restaurar backup', 'error');
    }
}

/**
 * Deleta um backup
 */
async function deletarBackup(backupName) {
    // Confirmar ação
    if (!confirm(`Deseja realmente deletar o backup "${backupName}"?\n\nEsta ação não pode ser desfeita!`)) {
        return;
    }
    
    try {
        const response = await fetch('../backend/api/backup.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                backup: backupName
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            mostrarNotificacao('Backup deletado com sucesso!', 'success');
            await carregarBackups();
        } else {
            mostrarNotificacao('Erro ao deletar backup: ' + result.message, 'error');
        }
        
    } catch (error) {
        console.error('Erro ao deletar backup:', error);
        mostrarNotificacao('Erro ao deletar backup', 'error');
    }
}

/**
 * Formata data e hora
 */
function formatarDataHora(dataHora) {
    if (!dataHora) return 'N/A';
    
    const data = new Date(dataHora);
    return data.toLocaleString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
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
    
    // Fallback: alert simples
    alert(mensagem);
}

// Exportar funções para uso global
window.inicializarBackup = inicializarBackup;
window.criarNovoBackup = criarNovoBackup;
window.restaurarBackup = restaurarBackup;
window.deletarBackup = deletarBackup;

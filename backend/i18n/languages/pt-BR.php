<?php
/**
 * Traduções em Português do Brasil
 */

return [
    // Geral
    'app' => [
        'name' => 'Tech-Ponto',
        'description' => 'Sistema de Controle de Ponto Eletrônico',
        'welcome' => 'Bem-vindo ao Tech-Ponto'
    ],
    
    // Autenticação
    'auth' => [
        'login' => 'Entrar',
        'logout' => 'Sair',
        'username' => 'Usuário',
        'password' => 'Senha',
        'pin' => 'PIN',
        'login_success' => 'Login realizado com sucesso',
        'login_failed' => 'Credenciais inválidas',
        'logout_success' => 'Logout realizado com sucesso',
        'session_expired' => 'Sessão expirada. Faça login novamente.',
        'unauthorized' => 'Acesso não autorizado'
    ],
    
    // Usuários
    'users' => [
        'list' => 'Lista de Usuários',
        'add' => 'Adicionar Usuário',
        'edit' => 'Editar Usuário',
        'delete' => 'Excluir Usuário',
        'name' => 'Nome',
        'email' => 'E-mail',
        'cpf' => 'CPF',
        'department' => 'Departamento',
        'status' => 'Status',
        'active' => 'Ativo',
        'inactive' => 'Inativo',
        'type' => 'Tipo',
        'admin' => 'Administrador',
        'employee' => 'Funcionário'
    ],
    
    // Ponto
    'punch' => [
        'clock_in' => 'Entrada',
        'lunch_out' => 'Saída para Almoço',
        'lunch_in' => 'Volta do Almoço',
        'clock_out' => 'Saída',
        'success' => 'Ponto registrado com sucesso',
        'already_registered' => 'Ponto já registrado',
        'invalid_sequence' => 'Sequência inválida de registros',
        'time' => 'Horário',
        'date' => 'Data',
        'records' => 'Registros'
    ],
    
    // Relatórios
    'reports' => [
        'title' => 'Relatórios',
        'generate' => 'Gerar Relatório',
        'export' => 'Exportar',
        'period' => 'Período',
        'from' => 'De',
        'to' => 'Até',
        'employee' => 'Funcionário',
        'all_employees' => 'Todos os Funcionários',
        'worked_hours' => 'Horas Trabalhadas',
        'overtime' => 'Horas Extras',
        'absences' => 'Faltas',
        'total' => 'Total'
    ],
    
    // Departamentos
    'departments' => [
        'list' => 'Departamentos',
        'add' => 'Adicionar Departamento',
        'edit' => 'Editar Departamento',
        'delete' => 'Excluir Departamento',
        'name' => 'Nome',
        'code' => 'Código',
        'description' => 'Descrição'
    ],
    
    // Backup
    'backup' => [
        'title' => 'Backup e Restauração',
        'create' => 'Criar Backup',
        'restore' => 'Restaurar',
        'delete' => 'Excluir',
        'list' => 'Backups Disponíveis',
        'created' => 'Backup criado com sucesso',
        'restored' => 'Backup restaurado com sucesso',
        'deleted' => 'Backup excluído com sucesso',
        'confirm_restore' => 'Tem certeza que deseja restaurar este backup?',
        'confirm_delete' => 'Tem certeza que deseja excluir este backup?'
    ],
    
    // Monitoramento
    'monitoring' => [
        'title' => 'Monitoramento do Sistema',
        'health_check' => 'Status do Sistema',
        'metrics' => 'Métricas',
        'operational' => 'Operacional',
        'degraded' => 'Degradado',
        'error' => 'Com Erros',
        'database' => 'Banco de Dados',
        'filesystem' => 'Sistema de Arquivos',
        'performance' => 'Performance',
        'response_time' => 'Tempo de Resposta'
    ],
    
    // Mensagens
    'messages' => [
        'success' => 'Operação realizada com sucesso',
        'error' => 'Erro ao realizar operação',
        'confirm' => 'Confirmar',
        'cancel' => 'Cancelar',
        'save' => 'Salvar',
        'delete' => 'Excluir',
        'edit' => 'Editar',
        'close' => 'Fechar',
        'search' => 'Pesquisar',
        'filter' => 'Filtrar',
        'loading' => 'Carregando...',
        'no_data' => 'Nenhum dado disponível',
        'confirm_delete' => 'Tem certeza que deseja excluir?'
    ],
    
    // Validações
    'validation' => [
        'required' => 'Este campo é obrigatório',
        'invalid_email' => 'E-mail inválido',
        'invalid_cpf' => 'CPF inválido',
        'invalid_pin' => 'PIN deve conter 4 dígitos',
        'password_min_length' => 'Senha deve ter no mínimo {min} caracteres',
        'passwords_not_match' => 'As senhas não coincidem'
    ],
    
    // Dias da semana
    'days' => [
        'monday' => 'Segunda-feira',
        'tuesday' => 'Terça-feira',
        'wednesday' => 'Quarta-feira',
        'thursday' => 'Quinta-feira',
        'friday' => 'Sexta-feira',
        'saturday' => 'Sábado',
        'sunday' => 'Domingo'
    ],
    
    // Meses
    'months' => [
        'january' => 'Janeiro',
        'february' => 'Fevereiro',
        'march' => 'Março',
        'april' => 'Abril',
        'may' => 'Maio',
        'june' => 'Junho',
        'july' => 'Julho',
        'august' => 'Agosto',
        'september' => 'Setembro',
        'october' => 'Outubro',
        'november' => 'Novembro',
        'december' => 'Dezembro'
    ]
];
?>

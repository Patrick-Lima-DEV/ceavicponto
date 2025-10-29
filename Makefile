.PHONY: help install test server backup clean stats deploy health lint

# Cores para output
GREEN := \033[0;32m
YELLOW := \033[1;33m
NC := \033[0m

help: ## Mostra este menu de ajuda
	@echo "=========================================="
	@echo "  Tech-Ponto - Comandos Disponíveis"
	@echo "=========================================="
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'
	@echo ""

install: ## Configura permissões e ambiente
	@echo "$(YELLOW)🔧 Configurando ambiente...$(NC)"
	@chmod +x run-tests.sh 2>/dev/null || true
	@chmod +x run-tests.bat 2>/dev/null || true
	@chmod +x deploy-release.sh 2>/dev/null || true
	@chmod 755 backend/api/*.php 2>/dev/null || true
	@chmod 644 backend/data/*.db 2>/dev/null || true
	@mkdir -p backend/data 2>/dev/null || true
	@mkdir -p backend/logs 2>/dev/null || true
	@mkdir -p backups 2>/dev/null || true
	@echo "$(GREEN)✓ Ambiente configurado!$(NC)"

test: ## Executa todos os testes unitários
	@echo "$(YELLOW)🧪 Executando testes...$(NC)"
	@./run-tests.sh

test-time: ## Executa apenas testes de tempo
	@echo "$(YELLOW)🧪 Executando testes de tempo...$(NC)"
	@php tests/TimeUtilsTest.php

test-security: ## Executa apenas testes de segurança
	@echo "$(YELLOW)🧪 Executando testes de segurança...$(NC)"
	@php tests/SecurityTest.php

server: ## Inicia o servidor PHP na porta 8000
	@echo "$(GREEN)🚀 Iniciando servidor em http://localhost:8000$(NC)"
	@echo "$(YELLOW)Pressione Ctrl+C para parar$(NC)"
	@php -S localhost:8000 -t .

server-dev: ## Inicia servidor em modo desenvolvimento (porta 8080)
	@echo "$(GREEN)🚀 Iniciando servidor DEV em http://localhost:8080$(NC)"
	@echo "$(YELLOW)Pressione Ctrl+C para parar$(NC)"
	@php -S localhost:8080 -t .

backup: ## Cria backup do banco de dados
	@echo "$(YELLOW)💾 Criando backup...$(NC)"
	@mkdir -p backups
	@cp backend/data/tech_ponto.db "backups/backup-$$(date +%Y%m%d-%H%M%S).db" 2>/dev/null || \
	 cp backend/data/techponto.db "backups/backup-$$(date +%Y%m%d-%H%M%S).db" 2>/dev/null || \
	 echo "$(YELLOW)⚠ Banco de dados não encontrado$(NC)"
	@echo "$(GREEN)✓ Backup criado em backups/$(NC)"
	@ls -lht backups/ | head -5

clean: ## Remove arquivos temporários e sessões antigas
	@echo "$(YELLOW)🧹 Limpando arquivos temporários...$(NC)"
	@find backend/sessions -type f -mtime +7 -delete 2>/dev/null || true
	@find backend/logs -type f -mtime +30 -delete 2>/dev/null || true
	@find . -name "*.log" -mtime +30 -delete 2>/dev/null || true
	@find . -name "*~" -delete 2>/dev/null || true
	@echo "$(GREEN)✓ Limpeza concluída!$(NC)"

stats: ## Mostra estatísticas do projeto
	@echo "=========================================="
	@echo "  📊 Estatísticas do Tech-Ponto"
	@echo "=========================================="
	@echo ""
	@echo "$(YELLOW)Arquivos PHP:$(NC)"
	@find . -name "*.php" -not -path "./vendor/*" | wc -l
	@echo ""
	@echo "$(YELLOW)Linhas de código PHP:$(NC)"
	@find . -name "*.php" -not -path "./vendor/*" | xargs wc -l 2>/dev/null | tail -1 || echo "0"
	@echo ""
	@echo "$(YELLOW)Arquivos JavaScript:$(NC)"
	@find . -name "*.js" | wc -l
	@echo ""
	@echo "$(YELLOW)Tamanho do banco de dados:$(NC)"
	@du -h backend/data/*.db 2>/dev/null || echo "Banco não encontrado"
	@echo ""
	@echo "$(YELLOW)Backups disponíveis:$(NC)"
	@ls -1 backups/*.db 2>/dev/null | wc -l || echo "0"
	@echo ""
	@echo "$(YELLOW)Tamanho total do projeto:$(NC)"
	@du -sh . 2>/dev/null
	@echo ""

lint: ## Verifica sintaxe de todos os arquivos PHP
	@echo "$(YELLOW)🔍 Verificando sintaxe PHP...$(NC)"
	@echo ""
	@ERROR_COUNT=0; \
	for file in $$(find . -name "*.php" -not -path "./vendor/*"); do \
		php -l "$$file" > /dev/null 2>&1 || { \
			echo "$(RED)✗ Erro em: $$file$(NC)"; \
			php -l "$$file"; \
			ERROR_COUNT=$$((ERROR_COUNT + 1)); \
		}; \
	done; \
	if [ $$ERROR_COUNT -eq 0 ]; then \
		echo "$(GREEN)✓ Todos os arquivos PHP estão válidos!$(NC)"; \
	else \
		echo ""; \
		echo "$(RED)✗ $$ERROR_COUNT arquivo(s) com erro$(NC)"; \
		exit 1; \
	fi

health: ## Verifica o health check do sistema
	@echo "$(YELLOW)🏥 Verificando saúde do sistema...$(NC)"
	@echo ""
	@curl -s http://localhost:8000/backend/api/health.php?endpoint=basic | python3 -m json.tool 2>/dev/null || \
	 echo "$(YELLOW)⚠ Servidor não está rodando. Execute: make server$(NC)"

deploy: ## Faz deploy completo (testes + commit + push + release)
	@echo "$(YELLOW)🚀 Iniciando deploy...$(NC)"
	@chmod +x deploy-release.sh
	@./deploy-release.sh

git-status: ## Mostra status do Git
	@git status

git-log: ## Mostra últimos 10 commits
	@git log --oneline --graph --all -10

git-diff: ## Mostra diferenças não commitadas
	@git diff

update: ## Atualiza código do repositório
	@echo "$(YELLOW)📥 Atualizando código...$(NC)"
	@git pull origin master || git pull origin main
	@echo "$(GREEN)✓ Código atualizado!$(NC)"

db-check: ## Verifica integridade do banco SQLite
	@echo "$(YELLOW)🔍 Verificando integridade do banco...$(NC)"
	@sqlite3 backend/data/tech_ponto.db "PRAGMA integrity_check;" 2>/dev/null || \
	 sqlite3 backend/data/techponto.db "PRAGMA integrity_check;" 2>/dev/null || \
	 echo "$(YELLOW)⚠ Banco de dados não encontrado ou SQLite3 não instalado$(NC)"

db-info: ## Mostra informações do banco
	@echo "$(YELLOW)📊 Informações do banco de dados:$(NC)"
	@echo ""
	@echo "Tabelas:"
	@sqlite3 backend/data/tech_ponto.db ".tables" 2>/dev/null || \
	 sqlite3 backend/data/techponto.db ".tables" 2>/dev/null || \
	 echo "$(YELLOW)⚠ Banco de dados não encontrado$(NC)"

watch-logs: ## Monitora logs em tempo real
	@echo "$(YELLOW)📋 Monitorando logs (Ctrl+C para parar)...$(NC)"
	@tail -f backend/logs/*.log 2>/dev/null || \
	 echo "$(YELLOW)⚠ Nenhum log encontrado$(NC)"

security-check: ## Verifica permissões e segurança
	@echo "$(YELLOW)🔒 Verificando segurança...$(NC)"
	@echo ""
	@echo "Arquivos com permissão de escrita (pode ser risco):"
	@find backend -type f -perm /o+w 2>/dev/null || echo "Nenhum encontrado"
	@echo ""
	@echo "Verificando uso de funções perigosas:"
	@grep -r "eval\|exec\|system\|passthru" backend/ --include="*.php" 2>/dev/null || \
	 echo "$(GREEN)✓ Nenhuma função perigosa encontrada$(NC)"

count-users: ## Conta usuários no banco
	@echo "$(YELLOW)👥 Contando usuários...$(NC)"
	@sqlite3 backend/data/tech_ponto.db "SELECT COUNT(*) || ' usuários cadastrados' FROM usuarios;" 2>/dev/null || \
	 sqlite3 backend/data/techponto.db "SELECT COUNT(*) || ' usuários cadastrados' FROM usuarios;" 2>/dev/null || \
	 echo "$(YELLOW)⚠ Erro ao acessar banco$(NC)"

count-punches: ## Conta registros de ponto
	@echo "$(YELLOW)🕒 Contando registros de ponto...$(NC)"
	@sqlite3 backend/data/tech_ponto.db "SELECT COUNT(*) || ' registros de ponto' FROM registros;" 2>/dev/null || \
	 sqlite3 backend/data/techponto.db "SELECT COUNT(*) || ' registros de ponto' FROM registros;" 2>/dev/null || \
	 echo "$(YELLOW)⚠ Erro ao acessar banco$(NC)"

version: ## Mostra versão do sistema
	@echo "$(GREEN)Tech-Ponto v1.1.0$(NC)"
	@echo ""
	@php -v | head -1
	@git --version 2>/dev/null || echo "Git não instalado"

all: install lint test ## Executa install + lint + test

dev: install server ## Setup completo e inicia servidor

prod: install lint test backup deploy ## Pipeline completo de produção

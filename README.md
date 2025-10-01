# 🕒 Tech-Ponto - Sistema de Controle de Ponto Eletrônico# 🕒 Tech-Ponto - Sistema de Controle de Ponto Eletrônico



> Sistema completo de controle de ponto eletrônico para pequenas e médias empresas  > Sistema completo de controle de ponto eletrônico para pequenas e médias empresas  

> **Versão:** 1.1.0 | **Licença:** MIT | **PHP:** 8.2+> **Versão:** 1.1.0 | **Licença:** MIT | **PHP:** 8.2+



---## 🚀 Início Rápido



## 🚀 Início Rápido```bash

# 1. Clone o projeto

```bashgit clone https://github.com/Patrick-Lima-DEV/ceavicponto.git

# 1. Clone o projetocd ceavicponto

git clone https://github.com/Patrick-Lima-DEV/ceavicponto.git

cd ceavicponto# 2. Inicie o servidor

php -S localhost:8000 -t .

# 2. Inicie o servidor

php -S localhost:8000 -t .# 3. Acesse no navegador

http://localhost:8000

# 3. Acesse no navegador```

http://localhost:8000

```**Login padrão:** `admin` / `admin123`



**Login padrão:** `admin` / `admin123`  ## 📋 Características Principais

⚠️ **Importante:** Altere as senhas padrão imediatamente!

### Core Features

---- ✅ **Interface Moderna**: Design responsivo e intuitivo

- ✅ **Autenticação Dual**: Admin (login/senha) + Funcionário (PIN)

## 📋 Características Principais- ✅ **Banco SQLite**: Sistema local, sem dependências externas

- ✅ **Cálculos Automáticos**: Horas trabalhadas, extras e faltas

### ⚡ Core Features- ✅ **Relatórios Profissionais**: Cartão de ponto em HTML/PDF

- ✅ **Interface Moderna**: Design responsivo e intuitivo- ✅ **Segurança Robusta**: Auditoria, rate limiting, validações

- ✅ **Autenticação Dual**: Admin (login/senha) + Funcionário (PIN 4 dígitos)

- ✅ **Banco SQLite**: Sistema local, sem dependências externas### Novidades v1.1.0 ✨

- ✅ **Cálculos Automáticos**: Horas trabalhadas, extras e faltas- ✅ **💾 Backup Manual**: Sistema completo de backup e restauração

- ✅ **Relatórios Profissionais**: Cartão de ponto em HTML/PDF- ✅ **📊 Monitoramento**: Health check e métricas em tempo real

- ✅ **Segurança Robusta**: Auditoria, rate limiting, prepared statements- ✅ **🧪 Testes Automatizados**: 45+ testes unitários

- ✅ **Sistema de Atualizações**: Auto-update via GitHub- ✅ **🌍 Internacionalização**: Suporte pt-BR e en-US

- ✅ **📚 Documentação Completa**: Guia unificado em `DOCUMENTACAO.md`

### ✨ Novidades v1.1.0

## 🚀 Instalação Rápida

| Feature | Descrição |

|---------|-----------|### Pré-requisitos

| 💾 **Backup Manual** | Sistema completo de backup/restore com verificação de integridade |- PHP 8.2+ (com extensões: PDO, SQLite3, JSON)

| 📊 **Monitoramento** | Health check e métricas em tempo real com dashboard visual |- Navegador web moderno

| 🧪 **Testes** | 45+ testes unitários automatizados (tempo, segurança) |- Windows/Linux/macOS

| 🌍 **i18n** | Suporte multi-idioma (pt-BR, en-US) com auto-detecção |- Git (para sistema de atualizações)



---### Instalação

1. **Clone/Baixe** o projeto

## 📚 Documentação2. **Navegue** até a pasta do projeto

3. **Execute** o servidor PHP:

### 📖 Documentação Completa   ```bash

**👉 Consulte [`DOCUMENTACAO.md`](DOCUMENTACAO.md)** para:   php -S localhost:8000 -t .

- ✅ Guia completo de instalação   ```

- ✅ Todas as funcionalidades detalhadas4. **Acesse** no navegador: `http://localhost:8000`

- ✅ API Reference (Backup, Health Check)

- ✅ Guia de testes### Primeiro Acesso

- ✅ Sistema de internacionalização- **Login Admin**: `admin` / `admin123`

- ✅ Integração visual (UI)- **Altere** a senha padrão imediatamente

- ✅ Troubleshooting- **Configure** os dados da empresa em "Configurações"

- ✅ Changelog completo

## 🏗️ Arquitetura do Sistema

### 🎯 Links Rápidos

### **Estrutura Unificada (PHP Puro)**

- **Instalação Detalhada**: Ver seção "Instalação" em `DOCUMENTACAO.md````

- **Usar Backup**: Ver seção "Sistema de Backup" em `DOCUMENTACAO.md`┌─────────────────────────────────────┐

- **Monitoramento**: Ver seção "Health Check" em `DOCUMENTACAO.md`│           FRONTEND                  │

- **Executar Testes**: `./run-tests.sh` (Linux/Mac) ou `run-tests.bat` (Windows)│  HTML + CSS + JavaScript           │

- **Trocar Idioma**: Ver seção "Internacionalização" em `DOCUMENTACAO.md`│  (Interface + Validações)          │

├─────────────────────────────────────┤

---│           BACKEND                   │

│  PHP 8.2 + SQLite                  │

## 🏗️ Arquitetura│  (API + Dados + Cálculos + PDF)    │

├─────────────────────────────────────┤

```│           DEPLOY                    │

┌──────────────────────────────────┐│  php -S localhost:8000             │

│  Frontend (HTML/CSS/JS)          ││  (1 comando, 1 servidor)           │

│  ↓                               │└─────────────────────────────────────┘

│  Backend (PHP 8.2 + SQLite)      │```

│  ↓                               │

│  Deploy (php -S localhost:8000)  │### **Benefícios da Unificação:**

└──────────────────────────────────┘- **6x menos uso de RAM** (100MB → 15MB)

```- **Manutenção 10x mais simples**

- **Deploy instantâneo** (1 comando)

**Stack Tecnológico:**- **Zero complexidade** desnecessária

- Backend: PHP 8.2+ (puro, sem frameworks)- **Performance perfeita** para 3-4 usuários

- Frontend: HTML5, CSS3, JavaScript vanilla

- Banco: SQLite (local)## 📁 Estrutura do Projeto

- Deploy: Servidor embutido PHP

```

**Benefícios:**ceavicponto/

- 🚀 6x menos uso de RAM├── 📁 frontend/                    # Interface do usuário

- 🔧 Manutenção 10x mais simples│   ├── 📄 *.html                   # Páginas web

- ⚡ Deploy instantâneo (1 comando)│   ├── 📁 css/                     # Estilos

- 💪 Performance perfeita para PMEs│   └── 📁 js/                      # JavaScript

├── 📁 backend/                     # Servidor PHP

---│   ├── 📁 api/                     # APIs PHP

│   ├── 📁 config/                  # Configurações

## 📁 Estrutura do Projeto│   ├── 📁 data/                    # Banco SQLite

│   ├── 📁 updates/                 # Sistema de atualizações

```│   └── 📁 migrations/              # Migrações

ceavicponto/└── 📄 *.bat                        # Scripts Windows

├── backend/```

│   ├── api/              # Endpoints REST

│   │   ├── backup.php    # ✨ Sistema de backup## 🔧 Funcionalidades Detalhadas

│   │   ├── health.php    # ✨ Health check

│   │   └── ...### **1. Controle de Ponto**

│   ├── config/           # Configurações- **Registro automático** por PIN

│   ├── data/             # Banco SQLite- **Edição manual** de registros

│   ├── i18n/             # ✨ Internacionalização- **Validação de horários** (entrada, almoço, volta, saída)

│   └── utils/            # Utilitários- **Cálculo automático** de horas trabalhadas

├── frontend/- **Detecção de faltas/extras**

│   ├── js/

│   │   ├── backup.js     # ✨ Interface backup### **2. Gerenciamento de Usuários**

│   │   ├── monitoring.js # ✨ Dashboard monitoramento- **Criação/edição** de funcionários

│   │   └── ...- **Atribuição de departamentos**

│   ├── css/- **Configuração de grupos de jornada**

│   └── *.html- **Controle de status** (ativo/inativo)

├── tests/                # ✨ Testes unitários- **Reset de senhas/PINs**

│   ├── SimpleTest.php

│   ├── TimeUtilsTest.php### **3. Relatórios**

│   └── SecurityTest.php- **Relatório mensal** completo

├── DOCUMENTACAO.md       # 📚 Documentação completa- **Filtros por funcionário/período**

└── README.md             # Este arquivo- **Exportação** em HTML/PDF

```- **Cartão de Ponto** profissional

- **Totais e estatísticas**

✨ = **Novo em v1.1.0**

### **4. Configurações**

---- **Dados da empresa** (nome, CNPJ, endereço)

- **Logo personalizado**

## 🎯 Uso Rápido- **Informações de contato**

- **Preview em tempo real**

### Para Funcionários

1. Acesse: `http://localhost:8000/frontend/funcionario.html`### **5. Segurança**

2. Digite seu PIN de 4 dígitos- **Autenticação** robusta

3. Clique no tipo de registro (Entrada, Almoço, Volta, Saída)- **Rate limiting** (3 tentativas/minuto)

- **Auditoria** completa

### Para Administradores- **Validação** de inputs

1. Acesse: `http://localhost:8000/frontend/login.html`- **Prepared statements**

2. Login: `admin` / `admin123`- **Sistema inteligente** de verificação de sessão

3. Gerencie usuários, relatórios, backups e monitoramento

## 🔄 Sistema de Atualizações Automáticas

### Criar Backup (Admin)

```bash### **Características de Segurança**

# Via interface web- ✅ **Backup Automático**: Cria backup antes de cada atualização

Painel Admin → Aba Backup → Criar Backup- ✅ **Rollback Automático**: Reverte em caso de erro

- ✅ **Verificação de Integridade**: Valida arquivos antes da instalação

# Via API- ✅ **Preservação de Dados**: Mantém banco de dados e configurações

curl -X POST http://localhost:8000/backend/api/backup.php- ✅ **Logs Completos**: Registra todas as operações

```- ✅ **Confirmação Admin**: Requer confirmação do administrador



### Ver Status do Sistema### **Como Funciona**

```bash1. **Modificar código** e alterar versão em `backend/updates/config.php`

# Via interface web2. **Commit e push** para GitHub

Painel Admin → Aba Monitoramento3. **Criar release** no GitHub com tag (ex: `v2.0.1`)

4. **Sistema detecta** automaticamente a nova versão

# Via API (público)5. **Admin confirma** instalação no painel

curl http://localhost:8000/backend/api/health.php?endpoint=basic6. **Backup automático** + instalação + verificação

```

### **Configuração Inicial**

### Executar Testes```php

```bash// backend/updates/config.php

# Linux/Macdefine('GITHUB_REPO_OWNER', 'seuusuario'); // Seu usuário GitHub

./run-tests.shdefine('GITHUB_REPO_NAME', 'ceavicponto'); // Nome do repositório

define('CURRENT_VERSION', '2.0.1'); // Versão atual

# Windows```

run-tests.bat

```### **Como Usar**

1. Acesse o painel admin → Aba "Atualizações"

---2. Clique em "Verificar Agora"

3. Se houver atualização, clique em "Instalar"

## 🔧 Requisitos do Sistema4. Confirme a instalação



### Mínimos## 🧠 Sistema Inteligente de Sessão

- PHP 8.2+ com extensões: PDO, SQLite3, JSON

- Navegador web moderno (Chrome, Firefox, Edge)### **Características**

- 50 MB de espaço em disco- ✅ **Verificação por Atividade**: Só verifica quando há interação do usuário

- 15 MB de RAM- ✅ **Modal com Countdown**: Aviso antes do redirecionamento

- ✅ **Avisos Discretos**: Notificação 10 minutos antes da expiração

### Recomendados- ✅ **Renovação de Sessão**: Botão para renovar sem logout

- PHP 8.3+- ✅ **Página Funcionário Especial**: Permanece ativa mesmo com sessão expirada

- Git (para sistema de atualizações)- ✅ **Logs de Auditoria**: Registra todas as verificações

- 100 MB de espaço (para backups)

### **Benefícios**

---- **Não perde trabalho**: Usuário não é redirecionado inesperadamente

- **Mais seguro**: Timeout de 4 horas em vez de 8

## 📊 Estatísticas v1.1.0- **Melhor UX**: Avisos elegantes e não intrusivos

- **Controle manual**: Botão para verificar sessão quando necessário

| Métrica | Valor |

|---------|-------|## 🎯 Cálculos de Ponto

| **Linhas de código** | ~12.000 |

| **Arquivos PHP** | 35+ |### **Lógica Unificada em PHP:**

| **Testes unitários** | 45+ |```php

| **Cobertura** | Funções críticas |// Cálculo de horas trabalhadas (com almoço)

| **APIs** | 15+ endpoints |function calcularHorasTrabalhadas($entrada, $saidaAlmoco, $voltaAlmoco, $saida)

| **Idiomas** | 2 (pt-BR, en-US) |

| **Performance** | <50ms resposta |// Cálculo de saldo diário (faltas/extras)

| **Tamanho** | ~2 MB (sem backups) |function calcularSaldoDiario($horasTrabalhadas, $cargaDiaria = '08:00')



---// Processamento completo de dados

function gerarRelatorioCompleto($usuario, $pontos, $dataInicio, $dataFim)

## 🧪 Testes```



Execute os testes para validar a instalação:### **Características:**

- **Carga diária padrão**: 8 horas

```bash- **Tolerância**: 10 minutos

# Executar todos os testes- **Cálculo de almoço**: Automático

./run-tests.sh              # Linux/Mac- **Detecção de faltas**: Baseada na carga diária

run-tests.bat               # Windows- **Horas extras**: Acima da carga + tolerância



# Testes individuais## 📊 Relatórios Disponíveis

php tests/TimeUtilsTest.php    # Testes de cálculos de tempo

php tests/SecurityTest.php     # Testes de segurança### **1. Relatório Mensal**

```- **Visualização** por funcionário

- **Filtros** por período

**Exemplo de saída:**- **Totais** de horas trabalhadas

```- **Detecção** de faltas/extras

==========================================- **Exportação** em HTML

  Executando Testes Unitários

==========================================### **2. Cartão de Ponto**

• Arredondar horário - 16 segundos ... ✓ PASSOU- **Formato profissional** tradicional

• Hash de PIN - deve gerar hash ... ✓ PASSOU- **Dados da empresa** configuráveis

...- **Informações do funcionário**

==========================================- **Registros diários** detalhados

Total: 45 | Passou: 45 | Falhou: 0- **Totais mensais** precisos

==========================================- **Assinaturas** para validação

```

## 🔐 Segurança e Auditoria

---

### **Medidas de Segurança:**

## 🌍 Suporte Multi-idioma- **Rate limiting**: 3 tentativas/minuto por IP

- **Validação de inputs**: Sanitização completa

O sistema suporta português (pt-BR) e inglês (en-US):- **Prepared statements**: Proteção SQL Injection

- **Sessões seguras**: Controle de acesso

```php- **Logs de auditoria**: Todas as ações registradas

// Tradução automática- **Sistema inteligente**: Verificação baseada em atividade

echo __('auth.login'); // "Entrar" ou "Sign In"

### **Logs de Auditoria:**

// Formatação de datas- **Login/logout** de usuários

$i18n->formatDate('2025-10-29');- **Criação/edição** de registros

// pt-BR: "29/10/2025"- **Alterações** de configurações

// en-US: "10/29/2025"- **Ações administrativas**

```- **Tentativas de acesso** não autorizado

- **Verificações de sessão** inteligentes

Ver [`DOCUMENTACAO.md`](DOCUMENTACAO.md) seção "Internacionalização" para detalhes.

## 🚀 Comandos de Uso

---

### **Iniciar Sistema:**

## 🔒 Segurança```bash

php -S localhost:8000 -t .

- ✅ **Autenticação robusta** com rate limiting```

- ✅ **Prepared statements** (anti SQL injection)

- ✅ **Sanitização** de todos os inputs### **Backup do Banco:**

- ✅ **Auditoria completa** de ações```bash

- ✅ **Sessões seguras** com regeneração de IDcopy backend\data\techponto.db backup_$(date).db

- ✅ **Headers de segurança** (XSS, CSRF)```

- ✅ **Validações** no frontend e backend

### **Restore do Banco:**

---```bash

copy backup_20250917.db backend\data\techponto.db

## 🚀 Deploy em Produção```



### Opção 1: Servidor Embutido PHP (Desenvolvimento/Pequenas equipes)### **Verificar Sintaxe PHP:**

```bash```bash

php -S 0.0.0.0:8000 -t .php -l backend\api\admin.php

``````



### Opção 2: Apache/Nginx (Produção)### **Sistema de Atualizações:**

```apache```bash

<VirtualHost *:80># Configurar repositório

    DocumentRoot /var/www/ceavicpontogit remote add origin https://github.com/seuusuario/ceavicponto.git

    <Directory /var/www/ceavicponto>

        AllowOverride All# Criar nova versão

        Require all grantedgit add .

    </Directory>git commit -m "Nova funcionalidade v2.0.1"

</VirtualHost>git push origin master

```

# Criar release no GitHub (via interface web)

### Opção 3: Docker (Recomendado para produção)```

```dockerfile

FROM php:8.2-apache## 📈 Métricas de Performance

RUN docker-php-ext-install pdo pdo_sqlite

COPY . /var/www/html### **Sistema Unificado (PHP Puro):**

EXPOSE 80- **RAM**: ~15MB (vs 100MB híbrido)

```- **CPU**: Mínimo

- **Deploy**: 1 comando

---- **Manutenção**: 1 tecnologia

- **Complexidade**: Baixa

## 📝 Changelog

### **Capacidade:**

### [1.1.0] - 2025-10-29- **Usuários simultâneos**: 3-4 (ideal para pequenas empresas)

**Adicionado:**- **Funcionários**: Até 10

- 💾 Sistema de backup manual completo- **Registros**: Ilimitados (SQLite)

- 📊 Health check e monitoramento- **Performance**: Excelente para uso local

- 🧪 Framework de testes (45+ testes)

- 🌍 Internacionalização (pt-BR, en-US)## 🛠️ Manutenção

- 📚 Documentação unificada

### **Logs do Sistema:**

**Ver [`DOCUMENTACAO.md`](DOCUMENTACAO.md) seção "Changelog" para histórico completo**- **Auditoria**: `backend/logs/audit.log`

- **Erros**: `backend/logs/error.log`

### [1.0.0] - 2025-10-XX- **Atualizações**: `backend/updates/logs/`

- Sistema base completo de controle de ponto- **Acesso**: Logs do servidor PHP



---### **Backup Recomendado:**

- **Banco de dados**: `backend/data/techponto.db`

## 🤝 Contribuindo- **Configurações**: `backend/config/`

- **Logs**: `backend/logs/`

1. Fork o projeto- **Backups automáticos**: `backend/updates/backups/`

2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)

3. Commit suas mudanças (`git commit -m 'Adiciona nova funcionalidade'`)### **Atualizações:**

4. Push para a branch (`git push origin feature/nova-funcionalidade`)- **Automáticas**: Via sistema de atualizações

5. Abra um Pull Request- **Manuais**: Substituir arquivos

- **Banco**: Executar migrações

**Executar testes antes de enviar:**- **Configurações**: Manter backups

```bash

./run-tests.sh  # Deve passar 100%## 🆘 Solução de Problemas

```

### **Erro 403 (Proibido):**

---- Verificar se está logado

- Confirmar permissões de admin

## 📞 Suporte- Verificar sessão ativa



- **Documentação Completa**: [`DOCUMENTACAO.md`](DOCUMENTACAO.md)### **Erro 500 (Servidor):**

- **Issues**: [GitHub Issues](https://github.com/Patrick-Lima-DEV/ceavicponto/issues)- Verificar logs de erro

- **Testes**: Execute `./run-tests.sh` para validar- Confirmar sintaxe PHP: `php -l arquivo.php`

- Verificar permissões de arquivo

---

### **Banco não encontrado:**

## 📜 Licença- Verificar se `backend/data/techponto.db` existe

- Executar migrações se necessário

Este projeto está sob a licença MIT.- Restaurar backup se disponível



---### **Servidor não inicia:**

- Verificar se porta 8000 está livre

## 🏆 Conclusão- Confirmar instalação do PHP

- Verificar permissões de diretório

**Tech-Ponto v1.1.0** é um sistema completo, robusto e profissional:

### **Sistema de Atualizações:**

✅ **Pronto para produção**  - Verificar conectividade com GitHub

✅ **Totalmente documentado**  - Confirmar configuração do repositório

✅ **Testado e validado**  - Verificar logs em `backend/updates/logs/`

✅ **Fácil de manter**  - Restaurar backup se necessário

✅ **Performance otimizada**  

## 📞 Suporte

**Desenvolvido com extremo cuidado e atenção aos detalhes!** 🎯

### **Em caso de problemas:**

---1. **Verificar logs**: `backend/logs/` e `backend/updates/logs/`

2. **Testar sintaxe**: `php -l arquivo.php`

<div align="center">3. **Reiniciar servidor**: Parar e iniciar novamente

4. **Restaurar backup**: Se disponível

**[📚 Documentação Completa](DOCUMENTACAO.md)** | **[🐛 Reportar Bug](https://github.com/Patrick-Lima-DEV/ceavicponto/issues)** | **[✨ Sugerir Feature](https://github.com/Patrick-Lima-DEV/ceavicponto/issues)**5. **Verificar sistema de atualizações**: Logs e configurações



Made with ❤️ by Patrick Lima### **Informações do Sistema:**

- **Versão PHP**: 8.2+

</div>- **Banco**: SQLite 3

- **Arquitetura**: PHP Puro (unificada)
- **Sistema de Atualizações**: GitHub
- **Última atualização**: 24/09/2025

## 🎉 Histórico de Versões

### **v1.0.0 - Sistema de Atualizações (24/09/2025)**
- ✅ **Sistema de atualizações** via GitHub
- ✅ **Backup automático** antes de atualizações
- ✅ **Rollback automático** em caso de erro
- ✅ **Verificação de integridade** de arquivos
- ✅ **Logs completos** de operações
- ✅ **Interface admin** para gerenciar atualizações

### **v0.9 - Unificação PHP (17/09/2025)**
- ✅ **Unificação completa** em PHP
- ✅ **Remoção** de código Python
- ✅ **Simplificação** da arquitetura
- ✅ **Otimização** de recursos
- ✅ **Performance** melhorada
- ✅ **Sistema inteligente** de sessão

### **v0.1 - Sistema Híbrido**
- ✅ **Controle de ponto** básico
- ✅ **Interface** moderna
- ✅ **Autenticação** segura
- ✅ **Relatórios** funcionais

---

## 🏆 Conclusão

**Tech-Ponto v1.0.0** é um sistema completo, moderno e eficiente para controle de ponto eletrônico, ideal para pequenas e médias empresas que precisam de uma solução local, segura e fácil de manter.

**Características principais:**
- 🚀 **Performance otimizada** (6x mais leve)
- 🔧 **Manutenção simplificada** (1 tecnologia)
- 🛡️ **Segurança robusta** (auditoria completa)
- 📊 **Relatórios profissionais** (cartão de ponto)
- ⚡ **Deploy instantâneo** (1 comando)
- 🔄 **Atualizações automáticas** (via GitHub)
- 🧠 **Sistema inteligente** (verificação de sessão)
- 💾 **Backup e restore** (manual e automático)
- 📈 **Monitoramento completo** (health check e métricas)
- 🧪 **Testes automatizados** (garantia de qualidade)
- 🌍 **Multi-idioma** (pt-BR e en-US)

**Sistema pronto para produção!** ✅

---

## 📚 Documentação Adicional

- **[MELHORIAS.md](MELHORIAS.md)** - Documentação completa das melhorias implementadas
- **[GUIA-RAPIDO.md](GUIA-RAPIDO.md)** - Guia rápido de uso das novas funcionalidades
- **[COMO_INSTALAR.txt](COMO_INSTALAR.txt)** - Instruções de instalação simplificadas

---

---

*Desenvolvido com ❤️ para empresas que valorizam simplicidade e eficiência.*
# 1. Configurar ambiente
make install

# 2. Ver estatísticas
make stats

# 3. Executar testes
make test

# 4. Iniciar servidor
make server#!/bin/bash

echo "=========================================="
echo "  Tech-Ponto - Executando Testes"
echo "=========================================="
echo ""

# Cores para output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Contador de testes
TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0

# Função para executar teste
run_test() {
    local test_file=$1
    local test_name=$2
    
    echo -e "${YELLOW}Executando: ${test_name}${NC}"
    echo ""
    
    php "$test_file"
    local exit_code=$?
    
    if [ $exit_code -eq 0 ]; then
        echo -e "${GREEN}✓ ${test_name} - PASSOU${NC}"
        ((PASSED_TESTS++))
    else
        echo -e "${RED}✗ ${test_name} - FALHOU${NC}"
        ((FAILED_TESTS++))
    fi
    
    ((TOTAL_TESTS++))
    echo ""
}

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo -e "${RED}Erro: PHP não encontrado. Instale o PHP para executar os testes.${NC}"
    exit 1
fi

# Verificar versão do PHP
PHP_VERSION=$(php -r 'echo PHP_VERSION;')
echo "Versão do PHP: $PHP_VERSION"
echo ""

# Executar testes
if [ -f "tests/TimeUtilsTest.php" ]; then
    run_test "tests/TimeUtilsTest.php" "Testes de Funções de Tempo"
else
    echo -e "${YELLOW}Aviso: TimeUtilsTest.php não encontrado${NC}"
fi

if [ -f "tests/SecurityTest.php" ]; then
    run_test "tests/SecurityTest.php" "Testes de Segurança"
else
    echo -e "${YELLOW}Aviso: SecurityTest.php não encontrado${NC}"
fi

# Sumário final
echo "=========================================="
echo "  Sumário Geral dos Testes"
echo "=========================================="
echo "Total de suítes: $TOTAL_TESTS"
echo -e "${GREEN}Passou: $PASSED_TESTS${NC}"
echo -e "${RED}Falhou: $FAILED_TESTS${NC}"
echo "=========================================="
echo ""

# Código de saída
if [ $FAILED_TESTS -gt 0 ]; then
    echo -e "${RED}Alguns testes falharam!${NC}"
    exit 1
else
    echo -e "${GREEN}Todos os testes passaram!${NC}"
    exit 0
fi

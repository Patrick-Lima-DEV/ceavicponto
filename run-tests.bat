@echo off
REM Tech-Ponto - Executar Testes
REM Script para executar testes unitários no Windows

echo ==========================================
echo   Tech-Ponto - Executando Testes
echo ==========================================
echo.

REM Verificar se PHP está instalado
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERRO] PHP nao encontrado. Instale o PHP para executar os testes.
    pause
    exit /b 1
)

REM Verificar versão do PHP
echo Versao do PHP:
php -v | findstr /C:"PHP"
echo.

REM Contador de testes
set TOTAL_TESTS=0
set PASSED_TESTS=0
set FAILED_TESTS=0

REM Executar TimeUtilsTest
if exist "tests\TimeUtilsTest.php" (
    echo Executando: Testes de Funcoes de Tempo
    echo.
    php tests\TimeUtilsTest.php
    if %ERRORLEVEL% EQU 0 (
        echo [OK] Testes de Funcoes de Tempo - PASSOU
        set /a PASSED_TESTS+=1
    ) else (
        echo [FALHA] Testes de Funcoes de Tempo - FALHOU
        set /a FAILED_TESTS+=1
    )
    set /a TOTAL_TESTS+=1
    echo.
) else (
    echo [AVISO] TimeUtilsTest.php nao encontrado
)

REM Executar SecurityTest
if exist "tests\SecurityTest.php" (
    echo Executando: Testes de Seguranca
    echo.
    php tests\SecurityTest.php
    if %ERRORLEVEL% EQU 0 (
        echo [OK] Testes de Seguranca - PASSOU
        set /a PASSED_TESTS+=1
    ) else (
        echo [FALHA] Testes de Seguranca - FALHOU
        set /a FAILED_TESTS+=1
    )
    set /a TOTAL_TESTS+=1
    echo.
) else (
    echo [AVISO] SecurityTest.php nao encontrado
)

REM Sumário final
echo ==========================================
echo   Sumario Geral dos Testes
echo ==========================================
echo Total de suites: %TOTAL_TESTS%
echo Passou: %PASSED_TESTS%
echo Falhou: %FAILED_TESTS%
echo ==========================================
echo.

REM Código de saída
if %FAILED_TESTS% GTR 0 (
    echo [ERRO] Alguns testes falharam!
    pause
    exit /b 1
) else (
    echo [SUCESSO] Todos os testes passaram!
    pause
    exit /b 0
)

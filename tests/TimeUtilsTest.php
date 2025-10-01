<?php
/**
 * Testes para funções de tempo e cálculos
 */

require_once __DIR__ . '/SimpleTest.php';
require_once __DIR__ . '/../backend/utils/time_utils.php';

$test = new SimpleTest();

// ===== TESTES DE ARREDONDAMENTO =====

$test->test('Arredondar horário - 16 segundos deve arredondar para baixo', function($t) {
    $resultado = arredondarHorario('08:30:16');
    $t->assertEquals('08:30', $resultado);
});

$test->test('Arredondar horário - 17 segundos deve arredondar para cima', function($t) {
    $resultado = arredondarHorario('08:30:17');
    $t->assertEquals('08:31', $resultado);
});

$test->test('Arredondar horário - 59 segundos deve arredondar para cima', function($t) {
    $resultado = arredondarHorario('08:30:59');
    $t->assertEquals('08:31', $resultado);
});

$test->test('Arredondar horário - 0 segundos não deve alterar', function($t) {
    $resultado = arredondarHorario('08:30:00');
    $t->assertEquals('08:30', $resultado);
});

$test->test('Arredondar horário - passar de 59 minutos', function($t) {
    $resultado = arredondarHorario('08:59:30');
    $t->assertEquals('09:00', $resultado);
});

$test->test('Arredondar horário - string vazia deve retornar vazia', function($t) {
    $resultado = arredondarHorario('');
    $t->assertEquals('', $resultado);
});

$test->test('Arredondar horário - "--" deve retornar "--"', function($t) {
    $resultado = arredondarHorario('--');
    $t->assertEquals('--', $resultado);
});

// ===== TESTES DE CONVERSÃO DE TEMPO =====

$test->test('Converter tempo para minutos - 1 hora', function($t) {
    $resultado = timeToMinutes('01:00:00');
    $t->assertEquals(60, $resultado);
});

$test->test('Converter tempo para minutos - 1 hora e 30 minutos', function($t) {
    $resultado = timeToMinutes('01:30:00');
    $t->assertEquals(90, $resultado);
});

$test->test('Converter tempo para minutos - com arredondamento', function($t) {
    $resultado = timeToMinutes('01:30:30'); // 30 segundos arredonda para cima
    $t->assertEquals(91, $resultado);
});

$test->test('Converter tempo para minutos - formato HH:MM', function($t) {
    $resultado = timeToMinutes('02:15');
    $t->assertEquals(135, $resultado);
});

// ===== TESTES DE FORMATAÇÃO DE TEMPO =====

$test->test('Formatar minutos para tempo - 60 minutos', function($t) {
    $resultado = formatMinutesToTime(60);
    $t->assertEquals('01:00', $resultado);
});

$test->test('Formatar minutos para tempo - 90 minutos', function($t) {
    $resultado = formatMinutesToTime(90);
    $t->assertEquals('01:30', $resultado);
});

$test->test('Formatar minutos para tempo - 0 minutos', function($t) {
    $resultado = formatMinutesToTime(0);
    $t->assertEquals('00:00', $resultado);
});

$test->test('Formatar minutos para tempo - 525 minutos (8h45m)', function($t) {
    $resultado = formatMinutesToTime(525);
    $t->assertEquals('08:45', $resultado);
});

// ===== TESTES DE DIFERENÇA DE TEMPO =====

$test->test('Calcular diferença de tempo - 1 hora', function($t) {
    $resultado = calcularDiferencaTempo('08:00', '09:00');
    $t->assertEquals(60, $resultado);
});

$test->test('Calcular diferença de tempo - 4 horas', function($t) {
    $resultado = calcularDiferencaTempo('08:00', '12:00');
    $t->assertEquals(240, $resultado);
});

$test->test('Calcular diferença de tempo - com minutos', function($t) {
    $resultado = calcularDiferencaTempo('08:15', '12:45');
    $t->assertEquals(270, $resultado); // 4h30m
});

$test->test('Calcular diferença de tempo - entrada vazia', function($t) {
    $resultado = calcularDiferencaTempo('', '12:00');
    $t->assertEquals(0, $resultado);
});

$test->test('Calcular diferença de tempo - saída vazia', function($t) {
    $resultado = calcularDiferencaTempo('08:00', '');
    $t->assertEquals(0, $resultado);
});

// ===== TESTES DE CÁLCULOS DE HORAS TRABALHADAS =====

$test->test('Calcular horas trabalhadas - dia completo', function($t) {
    $entrada = '08:00';
    $saidaAlmoco = '12:00';
    $voltaAlmoco = '13:00';
    $saida = '17:00';
    
    $resultado = calcularHorasTrabalhadas($entrada, $saidaAlmoco, $voltaAlmoco, $saida);
    $t->assertEquals(480, $resultado); // 8 horas
});

$test->test('Calcular horas trabalhadas - meio período manhã', function($t) {
    $entrada = '08:00';
    $saidaAlmoco = '12:00';
    $voltaAlmoco = '';
    $saida = '';
    
    $resultado = calcularHorasTrabalhadas($entrada, $saidaAlmoco, $voltaAlmoco, $saida);
    $t->assertEquals(240, $resultado); // 4 horas
});

$test->test('Calcular horas trabalhadas - apenas entrada', function($t) {
    $entrada = '08:00';
    $saidaAlmoco = '';
    $voltaAlmoco = '';
    $saida = '';
    
    $resultado = calcularHorasTrabalhadas($entrada, $saidaAlmoco, $voltaAlmoco, $saida);
    $t->assertEquals(0, $resultado); // Sem par completo
});

// ===== TESTES DE VALIDAÇÃO DE HORÁRIOS =====

$test->test('Validar formato de horário - válido HH:MM', function($t) {
    $resultado = validarFormatoHorario('08:30');
    $t->assertTrue($resultado);
});

$test->test('Validar formato de horário - válido HH:MM:SS', function($t) {
    $resultado = validarFormatoHorario('08:30:45');
    $t->assertTrue($resultado);
});

$test->test('Validar formato de horário - inválido', function($t) {
    $resultado = validarFormatoHorario('25:00');
    $t->assertFalse($resultado);
});

$test->test('Validar formato de horário - string vazia', function($t) {
    $resultado = validarFormatoHorario('');
    $t->assertFalse($resultado);
});

$test->test('Validar formato de horário - formato incorreto', function($t) {
    $resultado = validarFormatoHorario('8:30');
    $t->assertFalse($resultado);
});

// Executar todos os testes
$test->run();
?>

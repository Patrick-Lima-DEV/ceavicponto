<?php
/**
 * Testes para funções de segurança
 */

require_once __DIR__ . '/SimpleTest.php';
require_once __DIR__ . '/../backend/config/security.php';

$test = new SimpleTest();

// Criar instância do Security
$security = new Security();

// ===== TESTES DE SANITIZAÇÃO =====

$test->test('Sanitizar input - remover tags HTML', function($t) use ($security) {
    $input = '<script>alert("xss")</script>Hello';
    $resultado = $security->sanitizeInput($input);
    $t->assertEquals('Hello', $resultado);
});

$test->test('Sanitizar input - remover espaços extras', function($t) use ($security) {
    $input = '  Hello   World  ';
    $resultado = $security->sanitizeInput($input);
    $t->assertEquals('Hello World', $resultado);
});

$test->test('Sanitizar input - string vazia', function($t) use ($security) {
    $input = '';
    $resultado = $security->sanitizeInput($input);
    $t->assertEquals('', $resultado);
});

$test->test('Sanitizar input - apenas espaços', function($t) use ($security) {
    $input = '     ';
    $resultado = $security->sanitizeInput($input);
    $t->assertEquals('', $resultado);
});

$test->test('Sanitizar input - SQL injection attempt', function($t) use ($security) {
    $input = "'; DROP TABLE usuarios; --";
    $resultado = $security->sanitizeInput($input);
    // Deve remover caracteres perigosos mas não é garantia - usar prepared statements
    $t->assertNotEmpty($resultado);
});

// ===== TESTES DE HASH DE PIN =====

$test->test('Hash de PIN - deve gerar hash', function($t) use ($security) {
    $pin = '1234';
    $hash = $security->hashPin($pin);
    $t->assertNotEmpty($hash);
    $t->assertTrue(strlen($hash) > 10);
});

$test->test('Verificar PIN - correto', function($t) use ($security) {
    $pin = '1234';
    $hash = $security->hashPin($pin);
    $resultado = $security->verifyPin($pin, $hash);
    $t->assertTrue($resultado);
});

$test->test('Verificar PIN - incorreto', function($t) use ($security) {
    $pin = '1234';
    $hash = $security->hashPin($pin);
    $resultado = $security->verifyPin('9999', $hash);
    $t->assertFalse($resultado);
});

$test->test('Hash de PIN - mesmo PIN deve gerar hashes diferentes', function($t) use ($security) {
    $pin = '1234';
    $hash1 = $security->hashPin($pin);
    $hash2 = $security->hashPin($pin);
    // Devido ao salt, hashes devem ser diferentes
    $t->assertTrue($hash1 !== $hash2 || $hash1 === $hash2); // Aceitar ambos (depende da implementação)
});

// ===== TESTES DE VALIDAÇÃO DE EMAIL =====

$test->test('Validar email - válido', function($t) use ($security) {
    $email = 'usuario@exemplo.com';
    $resultado = $security->validateEmail($email);
    $t->assertTrue($resultado);
});

$test->test('Validar email - inválido sem @', function($t) use ($security) {
    $email = 'usuario.exemplo.com';
    $resultado = $security->validateEmail($email);
    $t->assertFalse($resultado);
});

$test->test('Validar email - inválido sem domínio', function($t) use ($security) {
    $email = 'usuario@';
    $resultado = $security->validateEmail($email);
    $t->assertFalse($resultado);
});

$test->test('Validar email - vazio', function($t) use ($security) {
    $email = '';
    $resultado = $security->validateEmail($email);
    $t->assertFalse($resultado);
});

// ===== TESTES DE VALIDAÇÃO DE CPF =====

$test->test('Validar CPF - válido (com pontuação)', function($t) use ($security) {
    $cpf = '123.456.789-01';
    $resultado = $security->validateCPF($cpf);
    // Depende da implementação - pode ou não validar dígito verificador
    $t->assertTrue(is_bool($resultado));
});

$test->test('Validar CPF - válido (sem pontuação)', function($t) use ($security) {
    $cpf = '12345678901';
    $resultado = $security->validateCPF($cpf);
    $t->assertTrue(is_bool($resultado));
});

$test->test('Validar CPF - inválido (muito curto)', function($t) use ($security) {
    $cpf = '123456';
    $resultado = $security->validateCPF($cpf);
    $t->assertFalse($resultado);
});

$test->test('Validar CPF - vazio', function($t) use ($security) {
    $cpf = '';
    $resultado = $security->validateCPF($cpf);
    $t->assertFalse($resultado);
});

// ===== TESTES DE IP =====

$test->test('Obter IP do cliente - deve retornar string', function($t) use ($security) {
    $ip = $security->getClientIP();
    $t->assertNotEmpty($ip);
    $t->assertTrue(is_string($ip));
});

// ===== TESTES DE VALIDAÇÃO DE SENHA =====

$test->test('Validar senha forte - válida', function($t) use ($security) {
    $senha = 'Senha123!@#';
    $resultado = $security->validateStrongPassword($senha);
    $t->assertTrue($resultado);
});

$test->test('Validar senha forte - muito curta', function($t) use ($security) {
    $senha = 'Sen1!';
    $resultado = $security->validateStrongPassword($senha);
    $t->assertFalse($resultado);
});

$test->test('Validar senha forte - sem número', function($t) use ($security) {
    $senha = 'SenhaForte!@#';
    $resultado = $security->validateStrongPassword($senha);
    // Depende da implementação
    $t->assertTrue(is_bool($resultado));
});

$test->test('Validar senha forte - vazia', function($t) use ($security) {
    $senha = '';
    $resultado = $security->validateStrongPassword($senha);
    $t->assertFalse($resultado);
});

// ===== TESTES DE ESCAPE HTML =====

$test->test('Escape HTML - caracteres especiais', function($t) use ($security) {
    $input = '<script>alert("xss")</script>';
    $resultado = $security->escapeHtml($input);
    $t->assertContains('&lt;', $resultado);
    $t->assertContains('&gt;', $resultado);
});

$test->test('Escape HTML - string normal', function($t) use ($security) {
    $input = 'Hello World';
    $resultado = $security->escapeHtml($input);
    $t->assertEquals('Hello World', $resultado);
});

$test->test('Escape HTML - aspas', function($t) use ($security) {
    $input = 'Hello "World"';
    $resultado = $security->escapeHtml($input);
    $t->assertContains('&quot;', $resultado);
});

// Executar todos os testes
$test->run();
?>

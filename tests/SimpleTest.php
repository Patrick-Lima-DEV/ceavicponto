<?php
/**
 * Framework de Testes Unitários Simples
 * Permite criar e executar testes para funções críticas
 */

class SimpleTest {
    private $tests = [];
    private $passed = 0;
    private $failed = 0;
    private $startTime;
    
    public function __construct() {
        $this->startTime = microtime(true);
    }
    
    /**
     * Adiciona um teste
     */
    public function test($description, $callback) {
        $this->tests[] = [
            'description' => $description,
            'callback' => $callback
        ];
    }
    
    /**
     * Executa todos os testes
     */
    public function run() {
        echo "\n";
        echo "========================================\n";
        echo "  Executando Testes Unitários\n";
        echo "========================================\n\n";
        
        foreach ($this->tests as $test) {
            try {
                echo "• {$test['description']} ... ";
                $test['callback']($this);
                echo "✓ PASSOU\n";
                $this->passed++;
            } catch (Exception $e) {
                echo "✗ FALHOU\n";
                echo "  Erro: {$e->getMessage()}\n";
                $this->failed++;
            }
        }
        
        $this->printSummary();
    }
    
    /**
     * Imprime sumário dos testes
     */
    private function printSummary() {
        $total = $this->passed + $this->failed;
        $duration = round((microtime(true) - $this->startTime) * 1000, 2);
        
        echo "\n========================================\n";
        echo "  Sumário dos Testes\n";
        echo "========================================\n";
        echo "Total de testes: {$total}\n";
        echo "Passou: {$this->passed}\n";
        echo "Falhou: {$this->failed}\n";
        echo "Tempo: {$duration}ms\n";
        echo "========================================\n\n";
        
        if ($this->failed > 0) {
            exit(1); // Código de erro para CI/CD
        }
    }
    
    /**
     * Assertions
     */
    
    public function assertEquals($expected, $actual, $message = '') {
        if ($expected !== $actual) {
            $msg = $message ?: "Esperado: " . var_export($expected, true) . ", Recebido: " . var_export($actual, true);
            throw new Exception($msg);
        }
    }
    
    public function assertTrue($condition, $message = '') {
        if (!$condition) {
            $msg = $message ?: "Esperado true, recebido false";
            throw new Exception($msg);
        }
    }
    
    public function assertFalse($condition, $message = '') {
        if ($condition) {
            $msg = $message ?: "Esperado false, recebido true";
            throw new Exception($msg);
        }
    }
    
    public function assertNull($value, $message = '') {
        if ($value !== null) {
            $msg = $message ?: "Esperado null, recebido: " . var_export($value, true);
            throw new Exception($msg);
        }
    }
    
    public function assertNotNull($value, $message = '') {
        if ($value === null) {
            $msg = $message ?: "Esperado não null, recebido null";
            throw new Exception($msg);
        }
    }
    
    public function assertEmpty($value, $message = '') {
        if (!empty($value)) {
            $msg = $message ?: "Esperado vazio, recebido: " . var_export($value, true);
            throw new Exception($msg);
        }
    }
    
    public function assertNotEmpty($value, $message = '') {
        if (empty($value)) {
            $msg = $message ?: "Esperado não vazio, recebido vazio";
            throw new Exception($msg);
        }
    }
    
    public function assertContains($needle, $haystack, $message = '') {
        if (is_array($haystack)) {
            if (!in_array($needle, $haystack)) {
                $msg = $message ?: "Array não contém: " . var_export($needle, true);
                throw new Exception($msg);
            }
        } elseif (is_string($haystack)) {
            if (strpos($haystack, $needle) === false) {
                $msg = $message ?: "String não contém: " . $needle;
                throw new Exception($msg);
            }
        } else {
            throw new Exception("assertContains requer array ou string");
        }
    }
    
    public function assertGreaterThan($expected, $actual, $message = '') {
        if ($actual <= $expected) {
            $msg = $message ?: "Esperado maior que {$expected}, recebido {$actual}";
            throw new Exception($msg);
        }
    }
    
    public function assertLessThan($expected, $actual, $message = '') {
        if ($actual >= $expected) {
            $msg = $message ?: "Esperado menor que {$expected}, recebido {$actual}";
            throw new Exception($msg);
        }
    }
    
    public function assertInstanceOf($className, $object, $message = '') {
        if (!($object instanceof $className)) {
            $msg = $message ?: "Esperado instância de {$className}";
            throw new Exception($msg);
        }
    }
}
?>

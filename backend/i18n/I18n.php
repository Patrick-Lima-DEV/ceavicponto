<?php
/**
 * Sistema de Internacionalização (i18n)
 * Gerencia traduções e localização do sistema
 */

class I18n {
    private $currentLang = 'pt-BR';
    private $translations = [];
    private $availableLanguages = ['pt-BR', 'en-US'];
    private $langPath;
    
    public function __construct($lang = null) {
        $this->langPath = __DIR__ . '/languages';
        
        // Detectar idioma
        if ($lang) {
            $this->setLanguage($lang);
        } else {
            $this->detectLanguage();
        }
        
        // Carregar traduções
        $this->loadTranslations();
    }
    
    /**
     * Define o idioma atual
     */
    public function setLanguage($lang) {
        if (in_array($lang, $this->availableLanguages)) {
            $this->currentLang = $lang;
            $this->loadTranslations();
            
            // Salvar preferência na sessão
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['language'] = $lang;
            }
            
            return true;
        }
        return false;
    }
    
    /**
     * Detecta o idioma do navegador
     */
    private function detectLanguage() {
        // Verificar sessão primeiro
        if (isset($_SESSION['language']) && in_array($_SESSION['language'], $this->availableLanguages)) {
            $this->currentLang = $_SESSION['language'];
            return;
        }
        
        // Detectar do navegador
        if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $browserLang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 5);
            
            if (in_array($browserLang, $this->availableLanguages)) {
                $this->currentLang = $browserLang;
            } elseif (substr($browserLang, 0, 2) === 'en') {
                $this->currentLang = 'en-US';
            } else {
                $this->currentLang = 'pt-BR'; // Padrão
            }
        }
    }
    
    /**
     * Carrega as traduções do idioma atual
     */
    private function loadTranslations() {
        $file = $this->langPath . '/' . $this->currentLang . '.php';
        
        if (file_exists($file)) {
            $this->translations = require $file;
        } else {
            // Fallback para português
            $fallback = $this->langPath . '/pt-BR.php';
            if (file_exists($fallback)) {
                $this->translations = require $fallback;
            }
        }
    }
    
    /**
     * Traduz uma chave
     */
    public function translate($key, $params = []) {
        $keys = explode('.', $key);
        $value = $this->translations;
        
        // Navegar pela estrutura aninhada
        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                // Retornar a chave se não encontrar tradução
                return $key;
            }
        }
        
        // Substituir parâmetros
        if (!empty($params) && is_string($value)) {
            foreach ($params as $param => $replacement) {
                $value = str_replace('{' . $param . '}', $replacement, $value);
            }
        }
        
        return $value;
    }
    
    /**
     * Alias curto para translate
     */
    public function t($key, $params = []) {
        return $this->translate($key, $params);
    }
    
    /**
     * Obtém o idioma atual
     */
    public function getCurrentLanguage() {
        return $this->currentLang;
    }
    
    /**
     * Obtém todos os idiomas disponíveis
     */
    public function getAvailableLanguages() {
        return $this->availableLanguages;
    }
    
    /**
     * Formata data de acordo com o idioma
     */
    public function formatDate($date, $format = 'short') {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        
        $formats = [
            'pt-BR' => [
                'short' => 'd/m/Y',
                'long' => 'd/m/Y H:i:s',
                'medium' => 'd/m/Y H:i'
            ],
            'en-US' => [
                'short' => 'm/d/Y',
                'long' => 'm/d/Y h:i:s A',
                'medium' => 'm/d/Y h:i A'
            ]
        ];
        
        $formatString = $formats[$this->currentLang][$format] ?? $formats['pt-BR'][$format];
        return date($formatString, $timestamp);
    }
    
    /**
     * Formata número de acordo com o idioma
     */
    public function formatNumber($number, $decimals = 0) {
        $separators = [
            'pt-BR' => ['decimal' => ',', 'thousands' => '.'],
            'en-US' => ['decimal' => '.', 'thousands' => ',']
        ];
        
        $sep = $separators[$this->currentLang] ?? $separators['pt-BR'];
        return number_format($number, $decimals, $sep['decimal'], $sep['thousands']);
    }
    
    /**
     * Formata moeda de acordo com o idioma
     */
    public function formatCurrency($amount) {
        $currencies = [
            'pt-BR' => ['symbol' => 'R$', 'position' => 'before'],
            'en-US' => ['symbol' => '$', 'position' => 'before']
        ];
        
        $currency = $currencies[$this->currentLang] ?? $currencies['pt-BR'];
        $formatted = $this->formatNumber($amount, 2);
        
        if ($currency['position'] === 'before') {
            return $currency['symbol'] . ' ' . $formatted;
        } else {
            return $formatted . ' ' . $currency['symbol'];
        }
    }
}

// Função helper global
function __($key, $params = []) {
    global $i18n;
    if (!isset($i18n)) {
        $i18n = new I18n();
    }
    return $i18n->translate($key, $params);
}
?>

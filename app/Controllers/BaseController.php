<?php
namespace App\Controllers;

use App\Support\View;
use App\Support\Response;
use App\Support\Validator;

/**
 * Contrôleur de base
 */
class BaseController {
    protected $view;
    protected $validator;

    public function __construct() {
        $this->view = new View();
        $this->validator = new Validator();
    }

    protected function getNonce() {
        return $_SESSION['csp_nonce'] ?? '';
    }

    protected function getLang() {
        return $_SESSION['lang'] ?? 'fr';
    }

    protected function setLang($lang) {
        $_SESSION['lang'] = $lang;
    }
}


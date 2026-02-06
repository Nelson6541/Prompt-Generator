<?php
namespace App\Support;

/**
 * Moteur de vues simple
 */
class View {
    private $data = [];

    public function render($view, $data = []) {
        $this->data = array_merge($this->data, $data);
        
        // Ajouter APP_URL si non défini
        if (!isset($this->data['APP_URL'])) {
            $this->data['APP_URL'] = defined('APP_URL') ? APP_URL : '';
        }
        
        // Extraire les données pour qu'elles soient accessibles dans la vue
        extract($this->data);
        
        // Chemin vers le fichier de vue
        $viewFile = BASE_PATH . '/resources/views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("Vue non trouvée: {$view}");
        }
        
        // Inclure le layout si nécessaire
        ob_start();
        include $viewFile;
        $content = ob_get_clean();
        
        // Inclure le layout principal
        $layout = $data['layout'] ?? 'layouts/main';
        $layoutFile = BASE_PATH . '/resources/views/' . $layout . '.php';
        
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo $content;
        }
    }

    public static function partial($partial, $data = []) {
        extract($data);
        $partialFile = BASE_PATH . '/resources/views/partials/' . $partial . '.php';
        
        if (file_exists($partialFile)) {
            include $partialFile;
        }
    }
}


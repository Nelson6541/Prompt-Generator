<?php
namespace App\Support;

/**
 * Classe de validation des données
 */
class Validator {
    public static function clean($data) {
        if (is_array($data)) {
            return array_map([__CLASS__, 'clean'], $data);
        }
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }

    public static function validate($data, $rules) {
        $errors = [];

        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? '';
            $ruleArray = explode('|', $ruleSet);

            foreach ($ruleArray as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $errors[$field] = "Le champ {$field} est requis.";
                    break;
                }

                if ($rule === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "Le champ {$field} doit être un email valide.";
                    break;
                }
            }
        }

        return $errors;
    }
}


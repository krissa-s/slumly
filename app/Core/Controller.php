<?php

namespace App\Core;

class Controller
{
    protected function getBaseUrl()
    {
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        return $basePath === '' ? '/' : $basePath . '/';
    }

    public function render($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        $baseUrl = $this->getBaseUrl();

        ob_start();
        $viewPath = __DIR__ . "/../Views/account_module/$view.php";
        if (!file_exists($viewPath)) {
            $viewPath = __DIR__ . "/../Views/$view.php";
        }
        include_once $viewPath;
        $content = ob_get_clean();

        return $content;
    }
}

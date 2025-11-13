<?php

namespace App\Kernel\View;
use App\Kernel\Exceptions\ViewNotFoundException;
class View
{
    /**
     * @throws \Exception
     */
    public function page($page)
    {

        $viewPath = APP_PATH . "views/pages/$page.php";
        if (!file_exists($viewPath)) {
            throw new ViewNotFoundException("View file '$page.php' not found.");
        }
        extract([
            'view' => $this
        ]);
        include $viewPath;
    }

    public function component($component)
    {
        $componentPath = APP_PATH . "views/components/$component.php";
        if (!file_exists($componentPath)) {
            echo "Component '$component' not found.";
            return;
        }
        include $componentPath;
    }
}
<?php

namespace App\Kernel\Router;

use App\Kernel\Controller\Conroller;
use App\Kernel\Http\Redirect;
use App\Kernel\Http\Request;
use App\Kernel\View\View;

class Router
{

    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function __construct(
        private readonly View $view,
        private readonly Request $request,
        private readonly Redirect $redirect
    )
    {
        $this->initRoutes();
    }
    public function dispatch($uri, $method): void
    {
        $route = $this->findRoute($uri, $method);
        if (!$route) {
            $this->NotFound();
        }
        if(is_array($route->getAction())) {
            [$controller, $action]= $route->getAction();
            /** @var Conroller $controller */
            $controller= new $controller();
            call_user_func([$controller, 'setView'], $this->view);
            call_user_func([$controller, 'setRequest'], $this->request);
            call_user_func([$controller, 'setRedirect'], $this->redirect);
            call_user_func([$controller, $action]);
        }else{
            call_user_func($route->getAction());
        }

    }
    private function notFound()
    {
        echo "404 | Not Found";
        exit;
    }
    public function initRoutes()
    {
        $routes = $this->getRoutes();
        foreach ($routes as $route) {
            $this->routes[$route->getMethod()][$route->getUri()] = $route;
        }
    }

    /**
     * @return Route[]
     */
    private function getRoutes(): array
    {
        return require_once APP_PATH . "config/routes.php";
    }

    private function findRoute(string $uri, string $method): Route|false
    {
        return $this->routes[$method][$uri] ?? false;
    }
}
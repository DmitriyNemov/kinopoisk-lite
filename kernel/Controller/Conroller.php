<?php

namespace App\Kernel\Controller;

use App\Kernel\Http\Redirect;
use App\Kernel\Http\Request;
use App\Kernel\View\View;
abstract class Conroller
{
    private View $view;
    private Request $request;

    private Redirect $redirect;

    public function view($name)
    {
        $this->view->page($name);
    }

    public function request(): Request
    {
        return $this->request;
    }

    public function redirect(string $redirect)
    {
        return $this->redirect->to($redirect);
    }

    public function setView(View $view)
    {
        $this->view = $view;
    }

    public function setRequest(Request $request)
    {
        $this->request = $request;
    }

    public function setRedirect(Redirect $redirect)
    {
        $this->redirect = $redirect;
    }
}
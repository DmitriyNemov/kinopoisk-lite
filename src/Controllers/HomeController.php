<?php

namespace App\Controllers;

use App\Kernel\Controller\Conroller;
use App\Kernel\View\View;

class HomeController extends Conroller
{
    public function index():void
    {
        $this->view('home');
    }
}
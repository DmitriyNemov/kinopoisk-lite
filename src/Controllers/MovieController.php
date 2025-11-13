<?php

namespace App\Controllers;

use App\Kernel\Controller\Conroller;
use App\Kernel\Http\Redirect;
use App\Kernel\Validator\Validator;

class MovieController extends Conroller
{
    public function index():void
    {
        $this->view('movies');
    }
    public function add():void
    {
        $this->view('admin/movies/add');
    }

    public function store():void
    {
        $validation = $this->request()->validate([
            'title' => ['required', 'min:3', 'max:255'],
        ]);
        if(!$validation){
            $redirect = $this->redirect('/admin/movies/add');
            dd('Validation failed', $this->request()->errors());
        }
        dd('Movie stored successfully');
    }
}
<?php

namespace App\Kernel\Http;

class Redirect
{
    public function to($location)
    {
        header("Location: $location");
        exit;
    }
}
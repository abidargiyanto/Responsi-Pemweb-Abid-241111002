<?php
// app/Http/Controllers/Controller.php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController; // Menggunakan alias BaseController

class Controller extends BaseController // Mewarisi dari BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    //

    public function showProduct($id)
    {
        return "Product with id: " . $id;
    }
}

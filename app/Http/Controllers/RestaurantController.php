<?php

namespace App\Http\Controllers;
use App\Http\Requests\RestaurantRequestHandler;


class RestaurantController extends Controller
{
    public function index()
    {
        return inertia('Restaurants/Index');
    }

    public function store(RestaurantRequestHandler $request)
    {

    }
}

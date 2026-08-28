<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestParameterController extends Controller
{
    <?php
use App\Models\TestParameter;

public function index()
{
    return response()->json(TestParameter::all());
}
}

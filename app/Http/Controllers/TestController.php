<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function Test(Request $request)
    {

    $category = \App\Models\Category::find(2);
    $serviceType = \App\Models\ServiceType::find(1);
    $serviceType =$serviceType;
    return response()->json([
        // 'category' => $category,
        'serviceType' => $serviceType,
    ]);
    }
}

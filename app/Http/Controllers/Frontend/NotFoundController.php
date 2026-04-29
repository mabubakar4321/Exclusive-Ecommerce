<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class NotFoundController extends Controller
{
    /**
     * Display 404 page.
     */
    public function index()
    {
        return response()->view('frontend.pages.404', [], 404);
    }
}

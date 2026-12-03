<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('workspace.news.index');
    }
}

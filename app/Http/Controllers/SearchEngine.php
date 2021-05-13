<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\User;
use Illuminate\Http\Request;

class SearchEngine extends Controller
{
    public function search(SearchRequest $request)
    {
        $results = [];
    }
}

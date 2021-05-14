<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function create(CategoryRequest $request)
    {
        if ($request->user()->type == 2) {
            Category::create([
                "name" => $request->get("name")
            ]);

            return response()->json(["status" => "ok"], 200);

        } else {
            return response()->json(["error" => "no.permissions"], 400);
        }

        }

        public function get_all()
        {
            return response()->json(["status" => "ok", "categories" => Category::all()], 200);
        }
    }

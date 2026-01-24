<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function add_product(){
        $catetory = Category::all();
        $subcategory = Subcategory::all();
        $tag = Tag::all();
        return view('backend.product.product',[
            'categories'=>$catetory,
            'subcategories'=>$subcategory,
            'tags'=>$tag,
        ]);
    }
}

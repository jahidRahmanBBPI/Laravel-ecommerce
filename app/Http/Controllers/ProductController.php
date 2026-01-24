<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\product;
use App\Models\Category;
use App\Models\Subcategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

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

    function store_product(Request $request){
        $tag_id = implode(',',$request->tag_id);
        $slug = strtolower(str_replace(' ', '-',$request->product_name));


        $preview = $request->preview;
        $extension = $preview->extension();
        $file_name = uniqid(). '.' . $extension;

        $manager = new ImageManager(new Driver());
        $image = $manager->read($preview);
        $image->save(public_path('uploads/product/preview/'.$file_name));


        product::insert([
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'tag_id'=>$tag_id,
            'product_name'=>$request->product_name,
            'slug'=>$slug,
            'price'=>$request->price,
            'discount'=>$request->discount,
            'discount_price'=>$request->price - ($request->price * $request->discount / 100),
            'short_desp'=>$request->short_desp,
            'long_desp'=>$request->long_desp,
            'preview'=>$file_name,
            'created_at'=>Carbon::now(),
        ]);
        return back();
    }
}

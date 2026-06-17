<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Storage;
use App\Authorizable;
use App\Models\Category;

class ProductsController extends Controller
{
    use Authorizable;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $keyword = $request->get('search');
        $perPage = 25;

        if (!empty($keyword)) {
            $products = Product::where('name', 'LIKE', "%$keyword%")
                ->orWhere('short_description', 'LIKE', "%$keyword%")
                ->orWhere('tag_line', 'LIKE', "%$keyword%")
                ->orWhere('sub_tag_line', 'LIKE', "%$keyword%")
                ->orWhere('category_id', 'LIKE', "%$keyword%")
                ->orWhere('long_description', 'LIKE', "%$keyword%")
                ->orWhere('tip_size', 'LIKE', "%$keyword%")
                ->orWhere('key_features', 'LIKE', "%$keyword%")
                ->orWhere('front_image', 'LIKE', "%$keyword%")
                ->orWhere('status', 'LIKE', "%$keyword%")
                ->latest()->paginate($perPage);
        } else {
            $products = Product::latest()->paginate($perPage);
        }
        foreach ($products as $key => $value) {     
        //print_r($key);       
            $category_details = Category::find($value->category_id);
            //print_r($category_details->name);
            $products[$key]->category_name = $category_details->name;
        }

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $category = Category::all();
        $products = Product::all();
        $product_count = count($products);
        return view('admin.products.create',compact('category','product_count'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $this->validate($request, [
			'name' => 'required'
		]);
        $requestData = $request->all();
        if ($request->hasFile('front_image')) {
            $filename=$request->file('front_image')->getClientOriginalName();
            $request->front_image->move(base_path('public/images/products'), $filename);
            $requestData['front_image'] ='/images/products/'.$filename;
        }
        $requestData['slug']=str_slug($request->name);
        Product::create($requestData);

        return redirect('admin/products')->with('flash_message', 'Product added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     *
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        //dd($product);
        //$file = Storage::disk('public')->get($product->front_image);
        //dd($file);
         $category_details = Category::find($product->category_id);
            //print_r($category_details->name);
        $product->category_name = $category_details->name;
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     *
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $category_details = Category::find($product->category_id);
        $product->category_name = $category_details->name;
        $category = Category::all();
        $products = Product::all();
        $product_count = count($products);
        return view('admin.products.edit', compact('product','category','product_count'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param  int  $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
			'name' => 'required'
		]);
        $requestData = $request->all();
        if ($request->hasFile('front_image')) {
            $filename=$request->file('front_image')->getClientOriginalName();
            $request->front_image->move(base_path('public/images/products'), $filename);
            $requestData['front_image'] ='/images/products/'.$filename;
        }
        $requestData['slug']=str_slug($request->name);
        $product = Product::findOrFail($id);
        //dd($requestData);
        $product->update($requestData);

        return redirect('admin/products')->with('flash_message', 'Product updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        Product::destroy($id);

        return redirect('admin/products')->with('flash_message', 'Product deleted!');
    }
}

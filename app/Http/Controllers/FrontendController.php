<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Newsletter;
use App\Models\Product;
use App\Models\Productimage;
use App\Models\Color;
use DB;
class FrontendController extends Controller
{
    public function index()
    {
      $category = Category::all();
      $tabActive = array(
        'home'=>'active',
        'aboutus'=>'',
        'product'=>'',
        'contact'=>''
      );
      $meta_content = array(
      'title'=>'Pens | Best Pens Online in India | Unomax',
      'description'=>'Unomax wide range of gel pens, ball point pens, click pens, fountain pen etc comes with a unique indigenously developed "JET INK TECHNOLOGY", A special ink formulation for low pressure, easy flow & smooth writing.'
      );
      return view('frontend.index',compact('category','tabActive','meta_content'));
    }
    
    public function about_us(){
        $category = Category::all();
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'active',
          'product'=>'',
          'contact'=>''
        );
        $meta_content = array(
          'title'=>'About Us | Who Are We | Unomax',
          'description'=>'Unomax is led by a team of professionals with one of the best credentials in the writing instruments industry. We have launched a range of innovative products, manufactured with state-of-the-art technology.'
          );
        return view('frontend.about_us',compact('category','tabActive','meta_content'));
    } 

    public function do_dont(){
        $category = Category::all();
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'',
          'contact'=>''
        );
        $meta_content = array(
          'title'=>"Pens | Do's and Dont's | Unomax",
          'description'=>"With great pens comes great responsibilities and there are certain do's and dont's that you should follow while using Unomax ball pens, gel, and fountain pens."
          );
        return view('frontend.do_dont',compact('category','tabActive','meta_content'));
    }

    public function products(){
        $category = Category::all();
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        $meta_content = array(
          'title'=>'Our Products | Ball Point, Fountain & Gel Pens | Unomax',
          'description'=>"Our Products | Ball Point, Fountain & Gel Pens | Unomax
Description: Our wide range of state-of-the-art products like ball pen, Gel Pen & Fountain Pens. UNOMAX in every essence is created to match the needs of India and World over. A revolution in writing that will make you shout out loud, Don't just Write. Glide."
          );
        return view('frontend.products',compact('category','tabActive','meta_content'));
    }
    
    public function in_the_news(){
        return view('frontend.news');
    }
    public function contact(){
      $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'',
          'contact'=>'active'
        );
      $meta_content = array(
      'title'=>'Contact Us | Get in Touch | Unomax',
      'description'=>'If you have a question or a comment you can mail us at customer@unomaxpens.com or call us at +912240859130 or use the form below to contact us and our team will get back. You can also drop at office for a cup of coffee.'
      );
        return view('frontend.contact',compact('tabActive','meta_content'));
    }
    public function product($slug){
        $category=Category::where('slug',$slug)->first();
       // dd($category);
        $product=Product::where('category_id',$category->id)->where('status','1')->orderBy('sort_order','ASC')->get();
        //dd($product);
        foreach ($product as $key => $value) { 
          $product[$key]->category_slug = $category->slug;
            $product[$key]->category_name = $category->name;
        }
        
       // $category_details = Category::find($product->category_id);
            //print_r($category_details->name);
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        $meta_content = array(
          'title'=>$category->meta_title,
          'description'=>$category->meta_description
          );
        return view('frontend.product',compact('product','category','tabActive','meta_content'));
    }
    
    /*Sort array by CONST array*/
    public function sortArrayByValuesArray(array &$array, array $orderArray, $strict = null)
    {
        if (!empty($array) && !empty($orderArray)) {
            $ordered = [];
            foreach ($orderArray as $item) {
                $search = !is_null($strict) ? array_keys($array, $item, $strict) : array_keys(preg_grep('#' . $item . '#', $array));
                if (!empty($search)) {
                    foreach ($search as $key) {
                        $ordered[$key] = $array[$key];
                        unset($array[$key]);
                    }
                }
            }

            $array = array_merge($ordered, $array);
            return $array;
        }
    }

    public function product_detail($slug,$product_slug){
        $inkColorOrder = [
          'Blue', 'Black', 'Red'
        ];
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        $category=Category::where('slug',$slug)->first();
        //dd($category);
        $product=Product::where('slug',$product_slug)->where('status','1')->where('category_id', $category->id)->get();
        //dd($product);
        $gift_combo_product_arr = [];
        foreach ($product as $key => $value) {
          if($value->combo_product_ids !="" && $value->combo_product_ids !=NULL){
            $gift_combo_product_arr = explode(',', $value->combo_product_ids);
            foreach ($gift_combo_product_arr as $gkey => $gvalue) {
                $products[]=Product::where('id',$gvalue)->where('status','1')->get();

               
             }
              $multiproducts = [];
                foreach ($products as $skey => $svalue) { 
                  foreach ($svalue as $sskey => $ssvalue) { 
                    $categoryDetails=Category::where('id',$ssvalue->category_id)->where('status','1')->get();
                    //dd($categoryDetails);
                    $multiproducts[$skey] = $ssvalue;
                      $multiproducts[$skey]->category_slug = $categoryDetails[0]->slug;
                      $multiproducts[$skey]->category_name = str_replace('Pens', 'Pen', $categoryDetails[0]->name);
                      $multiproducts[$skey]->key_features = str_replace('<p>', '<li>', $ssvalue->key_features);
                      $multiproducts[$skey]->key_features = str_replace('</p>', '</li>', $ssvalue->key_features);
                      //DB::enableQueryLog();
                      }
                }   
                // dd($multiproducts);
            
                      $productimage=Productimage::where('product_id',$value->id)->where('status','1')->get();
                      $meta_content['title'] = $product[$key]->meta_title;
                      $meta_content['description'] = $product[$key]->meta_description;
             
                 
                $colorName = array();
                foreach ($productimage as $key => $value) {
                  $color_details=Color::where('id',$value->color_id)->where('status','1')->get();
                  //dd($color_details);
                  $productimage[$key]->color_name = $color_details[0]->name;
                  $colorName[] = $color_details[0]->name;
                }
                //$colorNameFirst = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);
               
                if (($key = array_search('Assorted', $colorName)) !== false) {
                    unset($colorName[$key]);
                }
                
                $colorName = array_values(array_unique($colorName));
                $colorName = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);

            return view('frontend.product_detail_combo',compact('product','multiproducts','productimage','colorName','tabActive','meta_content'));

          }else{
            //break;
          } 
        }
        
        foreach ($product as $key => $value) { 
          
              $product[$key]->category_slug = $category->slug;
              $product[$key]->category_name = $category->name;
              $product[$key]->key_features = str_replace('<p>', '<li>', $product[$key]->key_features);
              $product[$key]->key_features = str_replace('</p>', '</li>', $product[$key]->key_features);
              //DB::enableQueryLog();
              $productimage=Productimage::where('product_id',$value->id)->where('status','1')->get();
              $meta_content['title'] = $product[$key]->meta_title;
              $meta_content['description'] = $product[$key]->meta_description;
        }
         //dd($productimage);
        $colorName = array();
        foreach ($productimage as $key => $value) {
          $color_details=Color::where('id',$value->color_id)->where('status','1')->get();
          //dd($color_details);
          $productimage[$key]->color_name = $color_details[0]->name;
          $colorName[] = $color_details[0]->name;
        }
        //$colorNameFirst = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);
        
        // if (($key = array_search('All', $colorName)) !== false) {
        //     unset($colorName[$key]);
        // }
        //dd($colorName);
        $colorName = array_values(array_unique($colorName));
        $colorName = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);
        
       
        // dd($colorName);
        return view('frontend.product_detail',compact('product','productimage','colorName','tabActive','meta_content'));
    }
    
    public function enquiries(Request $request){
        $requestData = $request->all();
        $enquiries=Enquiry::create($requestData);
        if($enquiries){
            return 1;
        }else{
            return 0;
        }

    }
    public function newsletter(Request $request){
        $requestData = $request->all();
        $newsletter=Newsletter::create($requestData);
        if($newsletter){
            return 1;
        }else{
            return 0;
        }

    }   
    //test functions
    public function producttest(){
        $category = Category::all();
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        return view('frontend.producttest',compact('category','tabActive'));
    }
    public function producttestdetail(){
        $category = Category::all();
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        return view('frontend.producttestdetail',compact('category','tabActive'));
    }
    // test links
    public function product_test($slug){
        $category=Category::where('slug',$slug)->first();
       // dd($category);
        $product=Product::where('category_id',$category->id)->where('status','1')->orderBy('sort_order','ASC')->get();
        //dd($product);
        foreach ($product as $key => $value) { 
          $product[$key]->category_slug = $category->slug;
            $product[$key]->category_name = $category->name;
        }
        
       // $category_details = Category::find($product->category_id);
            //print_r($category_details->name);
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        $meta_content = array(
          'title'=>$category->meta_title,
          'description'=>$category->meta_description
          );
        return view('frontend.producttest',compact('product','category','tabActive','meta_content'));
        //return view('frontend.producttest',compact('product','category','tabActive'));
    }
    public function product_detail_test($slug,$product_slug){
        $inkColorOrder = [
          'Blue', 'Black', 'Red'
        ];
        $category=Category::where('slug',$slug)->first();
        $product=Product::where('slug',$product_slug)->where('status','1')->get();
        foreach ($product as $key => $value) { 
          $product[$key]->category_slug = $category->slug;
            $product[$key]->category_name = $category->name;
            $product[$key]->key_features = str_replace('<p>', '<li>', $product[$key]->key_features);
            $product[$key]->key_features = str_replace('</p>', '</li>', $product[$key]->key_features);
            //DB::enableQueryLog();
            $productimage=Productimage::where('product_id',$value->id)->where('status','1')->get();
        }
         //dd($productimage);
        $colorName = array();
        foreach ($productimage as $key => $value) {
          $color_details=Color::where('id',$value->color_id)->where('status','1')->get();
          //dd($color_details);
          $productimage[$key]->color_name = $color_details[0]->name;
          $colorName[] = $color_details[0]->name;
        }
        //$colorNameFirst = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);
       
        if (($key = array_search('Assorted', $colorName)) !== false) {
            unset($colorName[$key]);
        }
        
        $colorName = array_values(array_unique($colorName));
        $colorName = $this->sortArrayByValuesArray($colorName, $inkColorOrder, true);
        $tabActive = array(
          'home'=>'',
          'aboutus'=>'',
          'product'=>'active',
          'contact'=>''
        );
        // dd($colorName);
        return view('frontend.producttestdetail',compact('product','productimage','colorName','tabActive'));
    }
    
}

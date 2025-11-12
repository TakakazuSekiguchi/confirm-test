<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    public function index(){
        $contactKinds = Category::with('category_str')->get();
        $categories = Category::all();
        return view('index', compact('contactKinds', 'categories'));
    }

    public function confirm(ContactRequest $request){
        $name = $request->last_name . "　" . $request->first_name;
        $tel = $request->tel_top . $request->tel_middle . $request->tel_bottom;

        if($request->gender == 1){
            $gender_str = '男性';
        } else if($request->gender == 2) {
            $gender_str = '女性';
        } else if($request->gender == 3) {
            $gender_str = 'その他';
        }

        if($request->category_id == 1){
            $category = '商品のお届けについて';
        } else if($request->category_id == 2) {
            $category = '商品の交換について';
        } else if($request->category_id == 3) {
            $category = '商品トラブル';
        } else if($request->category_id == 4) {
            $category = 'ショップへのお問い合わせ';
        } else if($request->category_id == 5) {
            $category = 'その他';
        }

        $contact = $request->only(['last_name', 'first_name', 'gender', 'category_id', 'email', 'address', 'building', 'detail']);
        $contact['name'] = $name;
        $contact['tel'] = $tel;
        $contact['gender_str'] = $gender_str;
        $contact['category_str'] = $category;

        return view('confirm', compact('contact'));
    }

    public function thanks(Request $request){
        $contact = $request->only([
            'last_name',
            'first_name',
            'category_id',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'detail'
        ]);
        Contact::create($contact);

        return view('thanks');
    }
}

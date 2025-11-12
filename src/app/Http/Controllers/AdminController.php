<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index(){
        $contactKinds = Category::with('category_str')->get();
        $categories = Category::all();
        $contacts = Contact::Paginate(8);
        return view('admin', compact('contactKinds', 'categories', 'contacts'));
    }
    
    public function date(){
        $request->validate([
            'date' => ['required', 'date'],
        ]);
    }

    public function search(Request $request){
        $contacts = Contact::with('category_str')->CategorySearch($request->category_id)->KeywordSearch($request->keyword, $request->gender, $request->date)->paginate(8)
    ->appends($request->query());
        $categories = Category::all();
        return view('admin', compact('contacts', 'categories'));
    }

    public function reset(){
        return redirect('/admin');
    }

    public function show($id){
        $contact = Contact::findOrFail($id);
        return response()->json($contact);
    }

    public function destroy($id){
        Contact::findOrFail($id)->delete();
        return redirect()->back()->with('success', '削除しました');
    }
}

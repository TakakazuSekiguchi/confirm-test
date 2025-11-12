<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];

    //nameを作成
    public function getNameAttribute(){
        return $this->last_name . ' ' . $this->first_name;
    }

    //gender_strを作成
    public function getGenderStrAttribute(){
        return [
            1 => '男性',
            2 => '女性',
            3 => 'その他',
        ][$this->gender] ?? '';
    }

    //category_strを作成
    public function getCategoryStrAttribute(){
        return [
            1 => '商品のお届けについて',
            2 => '商品の交換について',
            3 => '商品トラブル',
            4 => 'ショップへのお問い合わせ',
            5 => 'その他',
        ][$this->category_id] ?? '';
    }

    public function category_str(){
        return $this->belongsTo(Category::class);
    }

    public function scopeCategorySearch($query, $category_id){
        if (!empty($category_id)) {
            $query->where('category_id', $category_id);
        }
    }

    public function scopeGenderSearch($query, $gender){
        if (!empty($gender)) {
            $query->where('gender', $gender);
        }
    }

    public function scopeKeywordSearch($query, $keyword, $gender = null, $date = null){
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', '%' . $keyword . '%')
                ->orWhere('last_name', 'like', '%' . $keyword . '%')
                ->orWhere('email', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($gender)) {
            $query->where('gender', $gender);
        }
        
        if (!empty($date)) {
            $query->whereDate('created_at', $date);
        }

        return $query;    
    }
}

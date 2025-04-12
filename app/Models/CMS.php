<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CMS extends Model
{
    use HasFactory;
    protected $fillable = [
        'page',            
        'section',          
        'slug',                
        'title',            
        'sub_title',        
        'description',
        'sub_description',
        'image',    
        'image_one',
        'image_two',
        'image_three',        
        'icon',             
        'btn_text',         
        'status',           
    ];
    
}

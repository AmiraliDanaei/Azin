<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StarSetting extends Model
{
    protected $table = 'star_settings';
    
    protected $fillable = [
        'star_number', 'min_percentage', 'max_percentage'
    ];
    
    // دریافت ستاره بر اساس درصد
    public static function getStarByPercentage(int $percentage): int
    {
        $star = self::where('min_percentage', '<=', $percentage)
                    ->where('max_percentage', '>=', $percentage)
                    ->first();
        return $star ? $star->star_number : 1;
    }
}
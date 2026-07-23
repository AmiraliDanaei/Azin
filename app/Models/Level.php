<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $fillable = [
        'title', 'level_number', 'color_code', 'description'
    ];
    
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'current_level_id');
    }
    
    public function trainings(): HasMany
    {
        return $this->hasMany(Training::class);
    }
    
    public function levelUpgradeFrom(): HasMany
    {
        return $this->hasMany(LevelUpgradeLog::class, 'from_level_id');
    }
    
    public function levelUpgradeTo(): HasMany
    {
        return $this->hasMany(LevelUpgradeLog::class, 'to_level_id');
    }
}
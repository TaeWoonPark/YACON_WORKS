<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // ▼ Task（タスク）とのリレーション：1つの施設に複数のタスク
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // ▼ Payment（支払い）とのリレーション：1つの施設に複数の支払い
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

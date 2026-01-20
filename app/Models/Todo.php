<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'priority', 'deadline', 'is_completed', 'user_id', 'category'];

    protected $casts = [
        'deadline' => 'datetime', // Ubah dari date ke datetime
        'is_completed' => 'boolean',
    ];

    // Todo dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Task extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'description', 'status'];
    protected function casts(): array { return ['is_archived' => 'boolean']; }
    public function scopeActive(Builder $query): Builder { return $query->where('is_archived', false); }
}

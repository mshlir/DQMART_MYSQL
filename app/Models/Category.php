<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model {
    use HasFactory, HasUuids;
    protected $fillable = ['name','slug','type','description','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }
    protected static function boot(): void {
        parent::boot();
        static::creating(fn($c) => $c->slug = $c->slug ?: Str::slug($c->name));
    }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function articles(): HasMany { return $this->hasMany(Article::class); }
    public function scopeForProducts($q) { return $q->where('type','product'); }
    public function scopeForArticles($q) { return $q->where('type','article'); }
}

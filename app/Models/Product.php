<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model {
    use HasFactory, HasUuids;
    protected $fillable = ['category_id','name','slug','description','price','price_reseller','stock','unit','image','sku','is_active'];
    protected function casts(): array { return ['price'=>'decimal:2','price_reseller'=>'decimal:2','is_active'=>'boolean']; }
    protected static function boot(): void {
        parent::boot();
        static::creating(fn($p) => $p->slug = $p->slug ?: Str::slug($p->name));
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function getFormattedPriceAttribute(): string { return 'Rp '.number_format($this->price,0,',','.'); }
    public function getImageUrlAttribute(): string { return $this->image ? asset('storage/'.$this->image) : asset('images/no-image.png'); }
    public function scopeActive($q) { return $q->where('is_active',true); }
}

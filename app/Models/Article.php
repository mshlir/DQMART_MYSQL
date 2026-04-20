<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model {
    use HasFactory, HasUuids;
    protected $fillable = ['user_id','category_id','title','slug','body','thumbnail','excerpt','status','published_at'];
    protected function casts(): array { return ['published_at'=>'datetime']; }
    protected static function boot(): void {
        parent::boot();
        static::creating(function($a) {
            $a->slug    = $a->slug    ?: Str::slug($a->title);
            $a->excerpt = $a->excerpt ?: Str::limit(strip_tags($a->body), 160);
        });
    }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function getThumbnailUrlAttribute(): string { return $this->thumbnail ? asset('storage/'.$this->thumbnail) : asset('images/no-image.png'); }
    public function scopePublished($q) { return $q->where('status','published'); }
}

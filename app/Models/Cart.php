<?php

namespace App\Models;

use App\Observers\CartObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

#[Fillable(['cookie_id', 'user_id', 'product_id', 'restaurant_id', 'branch_id', 'notes', 'quantity', 'options'])]
class Cart extends Model
{
    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */
    public $incrementing = false;

    protected $keyType = 'string';
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | STATIC FUNCTIONS
    |--------------------------------------------------------------------------
    */
    public static function getCookieId(): string
    {
        return self::currentCookieId() ?? tap((string) Str::uuid(), function (string $id) {
            request()->attributes->set('new_cart_id', $id);
            Cookie::queue('cart_id', $id, 60 * 24 * 30);
        });
    }

    public static function currentCookieId(): ?string
    {
        return request()->cookie('cart_id') ?? request()->attributes->get('new_cart_id');
    }

    // Cart Events (Observers)
	// Creating, Created, Updating, Updated, Saving, Saved
	// Deleting, Deleted, Restoring, Restored, Retrieved
    protected static function booted()
    {
        static::observe(CartObserver::class);

        static::addGlobalScope('cookie_id', function (Builder $builder) {
            $builder->where('cookie_id', self::currentCookieId());
        });

        // static::creating(function(Cart $cart){
        //     $cart->id = Str::uuid();
        // });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this -> belongsTo(User::class)->withDefault([
            'name' => 'Anonymous',
        ]);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    public function scopeForRestaurant(Builder $builder)
    {
        $restaurant = request()->route('restaurant');

        abort_if(!$restaurant, 404);

        return $builder->where('restaurant_id', $restaurant->id);
    }

    public function scopeForBranch(Builder $builder)
    {
        $branch = request()->route('branch');

        abort_if(!$branch, 404);

        return $builder->where('branch_id', $branch->id);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | TESTING
    |--------------------------------------------------------------------------
    */

}

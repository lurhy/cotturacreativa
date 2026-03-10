<?php namespace Quivi\Spaghettiboost\Classes;

use OFFLINE\Mall\Models\Product;
use Backend;

class Utils
{

    public static function productUpdatePermalink(Product $product)
    {
        return Backend::url('offline/mall/products/update', [
            "id" => $product->id
        ]);
    }


}


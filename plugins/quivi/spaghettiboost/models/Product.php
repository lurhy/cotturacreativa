<?php namespace Quivi\Spaghettiboost\Models;

use OFFLINE\Mall\Models\Product as ProductModel;

class Product extends ProductModel
{
    public function getCategoryProductOptions()
    {
        return \Quivi\Spaghettiboost\Models\Productcategory::all()->pluck('name', 'id')->map(function ($name) {
            return strtoupper($name);
        })->toArray();
    }

    public function beforeCreate() {
        foreach ($this->categories as $category) {
            if ($category->name == "merch") {
                $this->is_virtual = 0;
            }
        }

    }

    public function afterCreate() {
        $this->spaghetti_sort_order = $this->id;
        $this->save();
    }

    public function beforeSave() {
        if (empty($this->spaghetti_meta_title)) $this->spaghetti_meta_title = $this->name;
    }

}

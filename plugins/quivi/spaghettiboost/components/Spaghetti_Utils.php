<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Artist;
use Quivi\Spaghettiboost\Models\Material;
use Quivi\Spaghettiboost\Models\Format;
use Quivi\Spaghettiboost\Models\Brand;
use OFFLINE\Mall\Models\Category as CategoryModel;

use Quivi\Spaghettiboost\Models\Product as SpaghettiProductModel;
use OFFLINE\Mall\Models\Product as ProductModel;

/**
 * SpaghettiUtils Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Utils extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Spaghetti_utils Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties()
    {
        return [];
    }

    public function getArtistById($artist_id) {
        return Artist::find($artist_id);
    }
    public function getCategoryById($category_id) {
        return CategoryModel::find($category_id);
    }
    public function getMaterialById($material_id) {
        return Material::find($material_id);
    }
    public function getBrandById($brand_id) {
        return Brand::find($brand_id);
    }
    public function getFormatById($format_id) {
        return Format::find($format_id);
    }
    
    public function retriveSpaghettiProduct($mallProductId)
    {
        
        // $mallProduct = ProductModel::find($mallProductId);
        $spaghettiProduct = SpaghettiProductModel::find($mallProductId);
        
        return $spaghettiProduct ?? null;
    }

}

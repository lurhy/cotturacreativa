<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Product;
use Quivi\Spaghettiboost\Models\Artist;
use Quivi\Spaghettiboost\Models\Brand;

use OFFLINE\Mall\Models\Category as CategoryModel;

use Input;

/**
 * Spaghetti_Products Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Products extends ComponentBase
{

    private $list;
    
    public function componentDetails()
    {
        return [
            'name' => 'Spaghetti_products Component',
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

    public function onRun() 
    {
        $input_filters = []; 

        if (!empty($this->param('slug'))) {  

            try { 
                $product = $this->getProduct($this->param('slug'));
                $this->page['spaghetti_product'] = $product;
                
                $spaghetti_external = $this->page['spaghetti_product']->spaghetti_external;
                if (is_string($spaghetti_external)) { // se non è array
                    $spaghetti_external = json_decode($spaghetti_external, true); // Decodifica manualmente in caso di errore di serializzazione
                    if ($spaghetti_external['is_external']) {
                        $this->page['spaghetti_external'] = $spaghetti_external;
                    }
                }

                $artist = Artist::whereHas('products', function ($query) use ($product) {
                    $query->where('id', $product->id);
                })->first();
                
                $this->page['related_products'] = $this->getRelatedProducts($artist, $product->id);
                $this->page['suggested_products'] = $this->getSuggestedProducts($this->page['related_products'], $artist);       
                
            } catch (\Exception $e) {
                return \Redirect::to('/404');
            }

        } else {

            $this->page['title'] = "Art & merch";

            if ($this->param('filter_slug')){

                if ($this->param('filter') == "category"){

                    $category = CategoryModel::where('slug', $this->param('filter_slug'))->first();
                    if (!$category) return \Redirect::to('/404');
                    $this->page['category_id'] = $category->id;
                    $this->page['category'] = $category;
                    $input_filters['category'] = $category->id;
                    $this->page['title'] = $category->slug == "artwork" ? "artwork" : "merch";

                } else if($this->param('filter') == "artists"){

                    $artist = Artist::where('slug', $this->param('filter_slug'))->first();
                    if (!$artist) return \Redirect::to('/404');
                    $this->page['artist_id'] = $artist->id;
                    $this->page['artist'] = $artist;
                    $input_filters['artist'] = $artist->id;

                } else if($this->param('filter') == "brand"){

                    $brand = Brand::where('slug', $this->param('filter_slug'))->first();
                    if (!$brand) return \Redirect::to('/404');
                    $this->page['brand_id'] = $brand->id;
                    $this->page['brand'] = $brand;
                    $input_filters['brand'] = $brand->id;
                    $this->page['title'] = $brand->name;

                } else{

                    return \Redirect::to('/shop');

                }

            }
            
            $this->onFilterProducts($input_filters);

        }
        
    }

    public function getProduct($product_slug = null) 
    {
        return Product::where('slug', $product_slug)->firstOrFail();
    }

    public function getRelatedProducts($artist, $current_product_id) 
    {
        $relatedProducts = collect();

        if ($artist) {
            $relatedProducts = $artist->products()
            ->whereNotIn('id', [$current_product_id])
            ->published()
            ->inRandomOrder()
            ->limit(4)
            ->get();
        }
        return $relatedProducts;
    }

    public function getSuggestedProducts($relatedProducts = null, $artist = null) 
    {
        $suggestedProducts = collect();
    
            $relatedProductIds = $relatedProducts->pluck('id')->toArray();

            $artist_id = null;

            if (isset($artist) && $artist) {
                $artist_id = $artist->id;
            }

            $suggestedProducts = Product::whereNotIn('id', $relatedProductIds)
                ->when($artist_id, function ($query) use ($artist_id) {  // Applica il filtro solo se $artist_id non è null
                    $query->whereDoesntHave('artists', function ($q) use ($artist_id) {
                        $q->where('id', $artist_id);
                    });
                })
                ->published()
                ->inRandomOrder()
                ->limit(4)
                ->get();

        return $suggestedProducts;
    }

    // FILTERS
    public function getArtistFilters($getAll = null) 
    {
        // Ottieni tutti gli artisti univoci associati ai prodotti
        $artists = Artist::whereHas('products')->with('products')->get();
        // Estrai gli artisti univoci dalla collezione di risultati
        $uniqueArtists = $artists->flatMap(function ($artist) {
            return $artist->products->pluck('artists')->flatten()->unique('id');
        })->sortBy('nickname');

        return $uniqueArtists;
    }

    public function onFilterProducts($input_filters = null)
    {
        // dd($input_filters);
        $search = post();

        if ($input_filters && isset($input_filters['artist'])) {
            $search['artists'][] = $input_filters['artist'];
        }

        if ($input_filters && isset($input_filters['category'])) {
            $search['category'][] = $input_filters['category'];
        }
        if ($input_filters && isset($input_filters['brand'])) {
            $search['brands'][] = $input_filters['brand'];
        }
        
        // Rimuovi il campo 'page' dal search
        unset($search['page']);

        $this->list = Product::published()->orderBy('spaghetti_sort_order', 'desc');
        $artists = Artist::whereHas('products')->with('products')->take(16)->orderBy('nickname')->get();
        $uniqueArtists = $this->getArtistFilters();

        $years = Product::whereNotNull('spaghetti_producted_at')
        ->pluck('spaghetti_producted_at')->map(function ($dateTime) {
            return \Carbon\Carbon::parse($dateTime)->year;
        })
        ->filter() // rimuove quelli vuoti
        ->unique()
        ->sortDesc(); // Ordina in ordine decrescente

        $sizeCategories = Product::whereNotNull('spaghetti_size_category')
            ->pluck('spaghetti_size_category')
            ->filter() // rimuove quelli vuoti
            ->unique();

            $materials = Product::with('materials')
            ->get()
            ->pluck('materials') // collection di collection
            ->flatten() // collection unica
            ->filter() // Rimuove eventuali elementi vuoti
            ->unique('id') // Rende unici in base all'ID del materiale
            ->sortBy('name')
            ->values(); // Reindicizza gli elementi
        
        $formats = Product::with('format')
            ->get()
            ->pluck('format')
            ->filter() // rimuove quelli vuoti
            ->unique()
            ->sortBy('name');

        $brands = Product::with('brand')
            ->get()
            ->pluck('brand')
            ->filter() // rimuove quelli vuoti
            ->unique()
            ->sortBy('name');

        $categories = CategoryModel::whereHas('products')->get();

        // Filtri della sidebar
        $this->page['products_artists'] = $uniqueArtists;
        $this->page['products_years'] = $years;
        $this->page['products_sizeCategories'] = $sizeCategories;
        $this->page['products_materials'] = $materials;
        $this->page['products_formats'] = $formats;
        $this->page['products_brands'] = $brands;
        $this->page['products_categories'] = $categories;

        $hasFilters = !empty(
            $search['artists']) 
            || !empty($search['years']) 
            || !empty($search['sizeCategories']) 
            || !empty($search['materials'])
            || !empty($search['formats'])
            || !empty($search['category'])
            || !empty($search['brands'])
        ;
  

        // Filtri dentro il partial filter_active
        if ($hasFilters) {

            if (!empty($search['artists'])) {
                $this->list = $this->list->whereHas('artists', function ($query) use ($search) {
                    $query->whereIn('id', $search['artists']);
                });
            }
            
            if (!empty($search['years'])) {
                $years = $search['years'];
                $this->list = $this->list->where(function ($query) use ($years) {
                    foreach ($years as $year) {
                        $query->orWhereYear('spaghetti_producted_at', $year);
                    }
                });
            }
            
            if (!empty($search['sizeCategories'])) {
                $sizeCategories = $search['sizeCategories'];
                $this->list = $this->list->where(function ($query) use ($sizeCategories) {
                    $query->whereIn('spaghetti_size_category', $sizeCategories);
                });
            }

            if (!empty($search['materials'])) {
                $this->list = $this->list->whereHas('materials', function ($query) use ($search) {
                    $query->whereIn('id', $search['materials']);
                });
            }
            

            if (!empty($search['formats'])) {
                $formats = $search['formats'];
                $this->list = $this->list->whereHas('format', function ($query) use ($formats) {
                    $query->whereIn('spaghetti_format_id', $formats);
                });
            }

            if (!empty($search['category'])) {
                $categories = $search['category'];
                $this->list = $this->list->whereHas('categories', function ($query) use ($categories) {
                    $query->whereIn("category_id", $categories);
                });
            }
            
            if (!empty($search['brands'])) {
                $this->list = $this->list->whereIn('brand_id', $search['brands']);
            }

            // Restituisci tutti i risultati senza paginazione
            $this->page["results"] = $this->list->get();
            $this->page["search"] = $search;

            // dd($search);

            return [
                '#products_list' => $this->renderPartial('pages/shop/spaghetti_products/products-list', ["results" => $this->page["results"]]),
                '#filter_active' => $this->renderPartial('pages/shop/spaghetti_products/filter_active', ["search" => $this->page["search"]]),
                '#product_pagination' => '' // Nasconde la paginazione
            ];

        } else {
            // Se non ci sono filtri, usa la paginazione
            $this->list = $this->list->orderBy('spaghetti_sort_order', 'desc');
            $this->page["results"] = $this->list->paginate($this->property('search_results'));
            return [
                '#products_list' => $this->renderPartial('pages/shop/spaghetti_products/products-list', ["results" => $this->page["results"]]),
                '#product_pagination' => $this->renderPartial('pages/shop/spaghetti_products/products_pagination', ["results" => $this->page["results"]]),
                '#filter_active' => ''
            ];
        }
    }

    // public function onRedirectToArtistsMerch()
    // {
    //     $data = post();

    //     $selected_id = '';

    //     switch (true) {
    //         case isset($data['artists']):
    //             $selected_id = 'artists=' . $data['artists'];
    //             break;
            
    //         default:
    //             return 1;
    //     }

    //     // Verifica se c'è un parametro da passare all'URL
    //     $url = '/shop';
    //     if (!empty($selected_id)) {
    //         $url .= '?' . $selected_id;
    //     }

    //     // Effettua il redirect all'URL costruito
    //     return \Redirect::to($url);
    // }
    
}

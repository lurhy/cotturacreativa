<?php namespace Quivi\Spaghettiboost;

use System\Classes\PluginBase;

use OFFLINE\Mall\Models\Product as ProductModel;
use OFFLINE\Mall\Models\Brand as BrandModel;
use OFFLINE\Mall\Models\Order as OrderModel;

use OFFLINE\Mall\Controllers\Products as ProductsController;
use OFFLINE\Mall\Controllers\Brands as BrandsController;

use Backend;
use Event;
use Log;
use Carbon\Carbon;
use Lang;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
        $this->registerConsoleCommand('spaghettiboost.seeds', \Quivi\Spaghettiboost\Console\Seeds::class);
        $this->registerConsoleCommand('spaghettiboost.migratematerials', \Quivi\Spaghettiboost\Console\MigrateSpaghettiMaterials::class);
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot() {

        ProductModel::extend(function ($model) {

            $model->belongsToMany['artists'] = [
                'Quivi\Spaghettiboost\Models\Artist',
                'table' => 'quivi_spaghettiboost_artists_products',
                'key' => 'artist_id',
                'otherKey' => 'product_id',
                'order' => 'nickname asc'
            ];
            $model->belongsToMany['orders'] = [
                OrderModel::class,
                'table' => 'offline_mall_order_products',
                'key' => 'product_id',
                'otherKey' => 'order_id',
                'order' => 'order_id asc'
            ];        
            $model->belongsToMany['materials'] = [
                'Quivi\Spaghettiboost\Models\Material',
                'table' => 'quivi_spaghettiboost_products_materials',
                'key' => 'product_id',
                'otherKey' => 'material_id',
                'order' => 'material_id asc'
            ];
            
            $model->addJsonable('spaghetti_external');

            $model->attachOne['cover'] = [
                'System\Models\File',
            ];
            $model->attachOne['alt_cover'] = [
                'System\Models\File',
            ];

            $model->belongsTo['format'] = ['Quivi\Spaghettiboost\Models\Format', 'key' => 'spaghetti_format_id'];

            // DEPRECATA - PASSATI A BELONGS2MANY - VEDERE MigrateSpaghettiMaterials per recupero relazioni
            // $model->belongsTo['material'] = ['Quivi\Spaghettiboost\Models\Material', 'key' => 'spaghetti_material_id'];

            BrandModel::extend(function ($model) {
                $model->rules['website'] = 'nullable|url';
            });

            $model->attachOne['seo_cover'] = [
                'System\Models\File',
            ];

        });

        ProductModel::extend(function ($model) {

            if (property_exists($model, 'translatable')) {
                // Unisce i nuovi campi senza sovrascrivere quelli esistenti
                $model->translatable = array_merge($model->translatable, [
                    'spaghetti_meta_title',
                    'spaghetti_meta_description',
                    'spaghetti_keywords',
                    'spaghetti_cover'
                ]);
            }

        });

        ProductsController::extendFormFields(function ($form, $model, $context) {
            if (!$model instanceof ProductModel)
                return;
        });

        // BrandsController::extendFormFields(function ($form, $model, $context) {
        //     if (!$model instanceof BrandModel)
        //         return;
        //     $form->removeField('slug');
        // });

        Event::listen('backend.menu.extendItems', function($manager) {
            $manager->removeMainMenuItem('Offline.Mall', 'mall-catalogue');
            $manager->removeMainMenuItem('Offline.Mall', 'mall-orders');
        });
        \Event::listen(
            \OFFLINE\Boxes\Classes\Events::EDITOR_RENDER,
            function (\OFFLINE\Boxes\Components\BoxesPageEditor $editor) {
                $editor->addCss('/themes/spaghettiboost/resources/boxes.css');
            }
        );
        // Per tradurre le date in italiano
        $localeCode = Lang::getLocale();
        setlocale(LC_TIME, $localeCode . '_' . strtoupper($localeCode) . '.UTF-8');

    }

    public function registerComponents()
    {
        return [
            \Quivi\Spaghettiboost\Components\Spaghetti_Members::class => 'spaghetti_members',
            \Quivi\Spaghettiboost\Components\Spaghetti_Artists::class => 'spaghetti_artists',
            \Quivi\Spaghettiboost\Components\Spaghetti_Posts::class => 'spaghetti_posts',
            \Quivi\Spaghettiboost\Components\Spaghetti_Calls::class => 'spaghetti_calls',
            \Quivi\Spaghettiboost\Components\Spaghetti_Settings::class => 'spaghetti_settings',
            \Quivi\Spaghettiboost\Components\Spaghetti_Tickets::class => 'spaghetti_tickets',
            \Quivi\Spaghettiboost\Components\Spaghetti_Products::class => 'spaghetti_products',
            \Quivi\Spaghettiboost\Components\Spaghetti_Utils::class => 'spaghetti_utils',
            \Quivi\Spaghettiboost\Components\Spaghetti_Cart::class => 'spaghetti_cart',
            \Quivi\Spaghettiboost\Components\Spaghetti_QuickCheckout::class => 'spaghetti_quickcheckout',
            \Quivi\Spaghettiboost\Components\Spaghetti_Registrations::class => 'spaghetti_registrations'
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'Gestione contenuti',
                'description' => '',
                'category' => 'Cottura Creativa',
                'icon' => 'oc-icon-home',
                'class' => 'Quivi\Spaghettiboost\Models\Settings',
                'order' => 100,
                'keywords' => '',
            ],
        ];
    }

    public function registerMailLayouts()
    {
        return [
            'default' => 'quivi.spaghettiboost::mail.layouts.default',
        ];
    }

    public function registerMailTemplates()
    {
        return [
            'quivi.spaghettiboost::mail.submit-ticket-quotation',
            'quivi.spaghettiboost::mail.submit-ticket-quotation-thanku',
            'quivi.spaghettiboost::mail.new-join-us',
        ];
    }

    public function registerNavigation()
    {
        return [
            'spaghetti-editorial' => [
                'label' => 'Editoriale',
                'url'   => Backend::url('quivi/spaghettiboost/artists'),
                'iconSvg'   => 'plugins/quivi/spaghettiboost/assets/spaghettiboost_logo.svg',
                #'permissions'   => ['quivi.spaghettiboost.*'],
                'order' => 100,
                'sideMenu' => [
                    'artists' => [
                        'label' => 'Artisti',
                        'icon'  => 'icon-users',
                        'url'   => Backend::url('quivi/spaghettiboost/artists'),
                    ],
                    'posts' => [
                        'label' => 'Articoli magazine',
                        'icon'  => 'icon-newspaper-o',
                        'url'   => Backend::url('quivi/spaghettiboost/posts'),
                    ],
                    'calls' => [
                        'label' => 'Calls',
                        'icon'  => 'icon-calendar',
                        'url'   => Backend::url('quivi/spaghettiboost/calls'),
                    ],
                    // 'tags' => [
                    //     'label' => 'Tags',
                    //     'icon'  => 'icon-tags',
                    //     'url'   => Backend::url('quivi/spaghettiboost/tags'),
                    // ],
                    'members' => [
                        'label' => 'Scientific unit',
                        'icon'  => 'icon-users',
                        'url'   => Backend::url('quivi/spaghettiboost/members'),
                    ],
                    'authors' => [
                        'label' => 'Autori',
                        'icon'  => 'icon-user-circle-o',
                        'url'   => Backend::url('quivi/spaghettiboost/authors'),
                    ],
                    'registrations' => [
                        'label' => 'Registrazioni',
                        'icon'  => 'icon-list',
                        'url'   => Backend::url('quivi/spaghettiboost/registrations'),
                    ],
                    
                    'postcategories' => [
                        'label' => 'Categorie articoli',
                        'icon'  => 'icon-tags',
                        'url'   => Backend::url('quivi/spaghettiboost/postcategories'),
                    ],
                    'callcategories' => [
                        'label' => 'Categorie call',
                        'icon'  => 'icon-tags',
                        'url'   => Backend::url('quivi/spaghettiboost/callcategories'),
                    ],
                    'partners'  =>  [
                        'label'       => 'Partner',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/partners'),
                    ],
                    'medias'  =>  [
                        'label'       => 'Media',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/medias'),
                    ]

                ]
            ],
            'spaghetti-ecommerce' =>    [
                'label' =>  'eCommerce',
                'url'       => Backend::url('quivi/spaghettiboost/products'),
                'icon'   =>  'icon-shopping-cart',
                #'permission' =>  ['quivi.spaghettiboost.*'],
                'order' =>  110,
                'sideMenu'  =>  [
                    'tickets' => [
                        'label'       => 'Preventivi',
                        'icon'        => 'icon-envelope-o',
                        'url'         => Backend::url('quivi/spaghettiboost/tickets'),
                    ],
                    // 'orders' => [
                    //     'label'       => 'Ordini',
                    //     'icon'        => 'icon-envelope-o',
                    //     'url'         => Backend::url('offline/mall/orders'),
                    // ],
                    'products'  =>  [
                        'label'       => 'Art e merch',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/products'),
                    ],
                    'formats' => [
                        'label'       => 'Medium',
                        'icon'        => 'icon-paint-brush',
                        'url'         => Backend::url('quivi/spaghettiboost/formats'),
                    ],
                    'materials' => [
                        'label'       => 'Materiali',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/materials'),
                    ],
                    'brands'  =>  [
                        'label'       => 'Brand',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/brands'),
                    ],
                    'categories'  =>  [
                        'label'       => 'Categorie prodotti',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('quivi/spaghettiboost/productcategories'),
                    ],
                ]
            ],
            'spaghetti-orders'  =>  [
                'label'       => 'Ordini',
                'icon'        => 'icon-shopping-basket',
                'url'         => Backend::url('offline/mall/orders'),
                'order'     =>  120,
            ],
            'spaghetti-pages'   =>  [
                'label' =>  'Gestione Assets',
                'url'   =>  Backend::url('system/settings/update/quivi/spaghettiboost/settings'),
                'icon'  =>  'icon-gear',
                #'permission' =>  ['quivi.spaghettiboost.*'],
                'order' =>  130,
            ]
        ];
    }

    public function registerPermissions()
    {
        return [
            'quivi.spaghettiboost.manage_brands' => [
                'label' => 'Manage the brands',
                'tab' => 'Quivi',
                'order' => 200,
            ],
        ];
    }


    public function registerMarkupTags()
    {
        return [
            'filters' => [
                'sortByNickname' => [$this, 'sortByNickname'],
                'strftime' => function(Carbon $time, $format) { return strftime($format, $time->getTimestamp());},
                'ucfirst' => function ($string) { return ucfirst($string); }
            ],

        ];
    }

    public function sortByNickname($artists)
    {
        {
            usort($artists, function ($a, $b) {
                return strcmp($a->nickname, $b->nickname);
            });
            return $artists;
        }
    }

}

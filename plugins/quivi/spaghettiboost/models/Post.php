<?php namespace Quivi\Spaghettiboost\Models;

use Model;

use File;


/**
 * Model
 */
class Post extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    use \October\Rain\Database\Traits\Multisite;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_posts';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'title' => 'required'
    ];

    protected $jsonable = [
        'extra',
        'content'
    ];

    protected $propagatable = [];
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    protected $with = [
        'cover',
        'tags',
        'categories',
        'partners'
    ];

    protected $fillable = array( // FAKER
        'published',
        'category',
        'title',
        'slug',
        'content',
    );

    public $morphOne = [
        'boxes_contents' => [    // Any name you want
            \OFFLINE\Boxes\Models\Content::class,
            'name' => 'content' // Has to be called 'content'
        ]
    ];

    public $attachOne = [
        'cover'     =>  'System\Models\File',
        'seo_cover'     =>  'System\Models\File',
        'thumbnail'    =>  'System\Models\File',
    ];

    public $belongsTo = [
        'category'  =>  'Quivi\Spaghettiboost\Models\Postcategory',
        'author' =>  'Quivi\Spaghettiboost\Models\Author',
    ];

    public $belongsToMany = [
        'tags' => [
            'Quivi\Spaghettiboost\Models\Tag',
            'table' => 'quivi_spaghettiboost_posts_tags',
            'key' => 'post_id',
            'otherKey' => 'tag_id',
            'order' => 'name asc'
        ],
        'medias' => [
            'Quivi\Spaghettiboost\Models\Media',
            'table' => 'quivi_spaghettiboost_posts_medias',
            'key' => 'post_id',
            'otherKey' => 'media_id',
            'order' => 'name asc'
        ],
        'partners' => [
            'Quivi\Spaghettiboost\Models\Partner',
            'table' => 'quivi_spaghettiboost_posts_partners',
            'key' => 'post_id',
            'otherKey' => 'partner_id',
            'order' => 'name asc'
        ],
        'categories' => [
            'Quivi\Spaghettiboost\Models\Postcategory',
            'table' => 'quivi_spaghettiboost_posts_categories',
            'key' => 'post_id',
            'otherKey' => 'category_id',
            'order' => 'name asc'
        ],
    ];

    public function scopePublished($q) {
        return $q->where('published', '=', 1)
            ->where(function ($query) {
                $query->where('publish_date', '<=', now())
                    ->orWhereNull('publish_date');
            });
    }
    
    public function scopeHighlighted($q) {
        return $q->where('highlight','=', 1);
    }
    public function scopeNohighlighted($q) {
        return $q->where('highlight','=', 0);
    }

    public function getImageById($id) {
        return File::whereId($id)->first();
    }

    public function beforeSave() {
        if (empty($this->spaghetti_meta_title)) $this->spaghetti_meta_title = $this->title;
    }
}

<?php
namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Post;
use Quivi\Spaghettiboost\Models\Author;
use Quivi\Spaghettiboost\Models\Postcategory;
use Quivi\Spaghettiboost\Models\Tag;
use Quivi\Spaghettiboost\Models\Media;
use Quivi\Spaghettiboost\Models\Partner;


use Input;

/**
 * Posts Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Posts extends ComponentBase
{

    private $list;

    public function componentDetails()
    {
        return [
            'name' => 'Posts Component',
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
        if (!empty($this->property('slug'))){
            $this->page['page_filter_slug'] = $this->property('slug');
        }

        if (!empty($this->property('post_slug'))) {
            try {
                $this->page['post'] = $this->getPostbySlug($this->property('post_slug'));

            } catch (\Exception $e) {
                return \Redirect::to('/404');
            }

            //$this->page['related_posts'] = $this->getRelatedPosts($post->id); // da UNIFORMARE COME RISULTATO DI RICERCA

        } else {
            
            $input_filters=[];

            if (Input()) {
                    $this->page['value_author_id'] = Input('authors');
                    $input_filters['authors'] = Input('authors');
            }

            $this->list = Post::published();

            if ($this->param('filter')){
                switch($this->param('filter')){
                    case 'media':
                        $media = Media::where('slug', $this->param('slug'))->first();
                        if (!$media) return \Redirect::to('/404');
                        $this->page['media'] = $media;
                        $this->list = $this->list->whereHas('medias', function($query){
                            $query->where('slug', $this->param('slug'));
                        });
                        break;
                    case 'authors':
                        $author = Author::where('slug', $this->param('slug'))->first();
                        if (!$author) return \Redirect::to('/404');
                        $this->page['author'] = $author;
                        $this->list = $this->list->whereHas('author', function($query){
                            $query->where('slug', $this->param('slug'));
                        });
                        break;
                    case 'partners':
                        $partner = Partner::where('slug', $this->param('slug'))->first();
                        if (!$partner) return \Redirect::to('/404');
                        $this->page['partner'] = $partner;
                        $this->list = $this->list->whereHas('partners', function($query){
                            $query->where('slug', $this->param('slug'));
                        });
                        break;
                    case 'categories':
                        $category = Postcategory::where('slug', $this->param('slug'))->first();
                        if (!$category) return \Redirect::to('/404');
                        $this->page['category'] = $category;
                        $this->list = $this->list->whereHas('categories', function($query){
                            $query->where('slug', $this->param('slug'));
                        });
                        break;
                    case 'tags':
                        $tag = Tag::where('slug', $this->param('slug'))->first();
                        if (!$tag) return \Redirect::to('/404');
                        $this->page['tag'] = $tag;
                        $this->list = $this->list->whereHas('tags', function($query){
                            $query->where('slug', $this->param('slug'));
                        });
                        break;
                    default:
                        // fallback vecchia gestione authors
                        return \Redirect::to('/magazine/posts/authors/'.$this->param('filter'));
                }
            } else {
                // Recupera i post evidenziati
                $highlightedPosts = Post::published()->highlighted()->pluck('id')->toArray();
                $this->list->whereNotIn('id', $highlightedPosts); // Esclude i post evidenziati solo se non ci sono filtri
            }

            // Filtra i risultati per escludere i post evidenziati
            $this->page['results'] = $this->list
                ->orderBy('created_at', 'desc')
                ->get();
            $this->page['highlight_posts'] = Post::published()
                ->highlighted()
                ->orderByRaw('COALESCE(publish_date, created_at) DESC')
                ->get();
            $this->page['medias'] = Media::all();
            $this->page['partners'] = Partner::all();

        }

        $this->getFiltersPosts();

    }

    public function getFiltersPosts()
    {
        $this->page['post_categories'] = Postcategory::whereHas('posts')->get()->unique();
        $this->page['post_tags'] = Tag::whereHas('posts')->get()->unique();
        $this->page['post_authors'] = Author::whereHas('posts')->orderBy('firstname', 'asc')->get()->unique();
        $this->page['post_medias'] = Media::whereHas('posts')->get()->unique();
        $this->page['post_partners'] = Partner::whereHas('posts')->get()->unique();
    }

    public function onFilterPosts($input_filters = null)
    {
        
        $search['authors'] = [];
        $search = post();

        if ($input_filters && isset($input_filters['authors'])) {
            $search['authors'] = is_array($input_filters['authors']) 
                ? array_map('intval', $input_filters['authors']) 
                : [(int) $input_filters['authors']];
        }

        // Rimuovi il campo 'page' dal search
        unset($search['page']);
        
        // Recupera la lista iniziale dei post pubblicati
        $this->list = Post::published();

        // INIZIO GENERAZIONE FILTRI
        $this->page['post_categories'] = PostCategory::whereHas('posts')->get()->unique();
        $this->page['post_tags'] = Tag::with('posts')->get()->unique();
        $this->page['post_authors'] = Author::with('posts')->get()->unique();

        // Filtra i campi vuoti/nulli da 'categories', 'tags' e 'authors'
        $search['categories'] = array_filter($search['categories'] ?? []);
        $search['tags'] = array_filter($search['tags'] ?? []);
        $search['authors'] = array_filter($search['authors'] ?? []);

        // Verifica la presenza di filtri
        $hasFilters = !empty($search['categories']) || !empty($search['tags']) || !empty($search['authors']);

        if ($hasFilters) {
            // Applica i filtri se presenti
            if (!empty($search['categories'])) {
                $this->list = $this->list->whereIn('category_id', $search['categories']);
            }

            if (!empty($search['tags'])) {
                $this->list = $this->list->whereHas('tags', function ($q) use ($search) {
                    $q->whereIn('id', $search['tags']);
                });
            }

            if (!empty($search['authors'])) {
                $this->list = $this->list->whereIn('author_id', $search['authors']);
            }

            // Restituisci tutti i risultati senza paginazione
            $this->page["results"] = $this->list->orderBy('created_at', 'desc')->get();
            $this->page["search"] = $search;

            return [
                '#post_magazine' => $this->renderPartial('pages/posts/items', ["results" => $this->page["results"]]),
                // '#filter_active' => $this->renderPartial('pages/posts/filter_active', ["search" => $this->page["search"]]),
                '#post_pagination' => '' // Nasconde la paginazione
            ];

        } else {
            // Se non ci sono filtri, usa la paginazione
            $this->list = $this->list->orderBy('created_at', 'desc')->noHighlighted();
            $this->page["results"] = $this->list->paginate($this->property('search_results'));

            return [
                '#post_magazine' => $this->renderPartial('pages/posts/items', ["results" => $this->page["results"]]),
                '#post_pagination' => $this->renderPartial('pages/posts/posts_pagination', ["results" => $this->page["results"]]),
                // '#filter_active' => ''
            ];
        }
    }

    public function getPosts($quantity, $currentPostId = null)
    {
        return Post::published()
            ->where('id', '!=', $currentPostId) 
            ->orderBy('created_at', 'desc')
            ->take($quantity)
            ->get();
    }

    public function getPost($post_id)
    {
        return Post::find($post_id);
    }

    public function getPostBypass($post_site_root_id, $site_id)
    {
        return Post::withoutGlobalScopes()
            ->where('site_id', $site_id)
            ->where('site_root_id', $post_site_root_id)
            ->first();
    }

    private function getPostbySlug($post_slug = null)
    {
        $post = Post::where('slug', $post_slug);
        if (!\BackendAuth::check()) {
            $post = $post->published();
        }
        return $post->firstOrFail();
    }

    public function getPostCategories()
    {
        $posts = Post::published()
            ->get();
        return array_unique($posts->pluck('category')->toArray());
    }
    
    public function getCategoryLabel($category_id) {
        return Postcategory::find($category_id);
    }

    public function getTagLabel($tag_id) {
        return Tag::find($tag_id);
    }

    public function getAuthorLabel($author_id) {
        return Author::find($author_id);
    }

    public function onRedirectToAuthorPosts()
    {
        $data = post();

        $selected_id = '';

        switch (true) {
            case isset($data['authors']):
                $selected_id = 'authors=' . $data['authors'];
                break;
            
            default:
                return 1;
        }

        // Verifica se c'è un parametro da passare all'URL
        $url = '/magazine';
        if (!empty($selected_id)) {
            $url .= '?' . $selected_id;
        }

        // Effettua il redirect all'URL costruito
        return \Redirect::to($url);
    }


}

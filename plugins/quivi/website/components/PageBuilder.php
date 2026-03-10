<?php namespace Quivi\Website\Components;

use Cms\Classes\ComponentBase;
use Quivi\Website\Models\Page;
use Quivi\Website\Models\PageBlock;

use Input;

class PageBuilder extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'PageBuilder Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [
            'slug' => [
                'title'             => 'Slug della pagina',
                'description'       => 'Forza la slug della pagina',
                'default'           =>  null,
                'type'              => 'text',
            ],
        ];
    }

    protected $current_page_url = "/";



    public function onRun()
    {

        //@todo: Gestire le url multilingua

        // Horribili Visu
        $available_slugs = ['slug','slug2','slug3','slug4','slug5','slug6','slug7','slug8'];
        $slugs = [];

        if ($this->property('slug')){

            // slug forzata
            $slugs[]=$this->property('slug');
            $this->current_page_url = $this->page->url;

        } elseif ($this->param('slug') === false) {

            // Gestione della homepage
            $slugs[] = "";

        } else {

            foreach ($available_slugs as $slug) {
                if ($this->param($slug)) {
                    $slugs[]=$this->param($slug);
                    $this->current_page_url.= $this->param($slug) . "/";
                }
            }
            $this->page["current_page_url"] = $this->current_page_url;

        }

        $page_slug = end($slugs);

        try {
            $page = Page::where('slug','=',(string)$page_slug)->firstOrFail();
            
            $this->page["page"] = $page;

            if (isset($page->meta_title) && strlen(trim($page->meta_title))>0) $this->page->title = $page->meta_title;
            elseif (isset($page->name) && strlen(trim($page->name))>0) $this->page->title = $page->name;

            $this->page->meta_description = $page->meta_description;
            $this->page->meta_keywords = $page->meta_keywords;

            $this->page["is_pagebuilder_page"] = true;


        } catch (\Exception $e) {
            return \Redirect::to('/404');
        }

    }

    public function get_page($page_slug){
        return Page::where('slug','=',(string)$page_slug)->firstOrFail();
    }

    public function get_current_page_url(){
        return $this->current_page_url;
    }

    public function get_block($block_id){
        return PageBlock::where('id', $block_id)->first();
    }

}

<?php namespace Quivi\Website\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Cms\Classes\Theme;
use Quivi\Website\Models\Page;
use Quivi\Website\Models\PageBlock;
use Flash;
use Input;

class Pages extends Controller
{
    public $implement = [        'Backend\Behaviors\ListController',        'Backend\Behaviors\FormController'    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    private function getBuilderPath($filename = null) {
        $theme = Theme::getActiveTheme();
        $theme_path = $theme->getPath();
        return $theme_path.'/builder'.$filename;
    }


    public function __construct()
    {
        parent::__construct();
        // BackendMenu::setContext('Quivi.Website', 'main-menu-item', 'side-menu-item');
    }




    public function onSaveBlocksOrder() {

        $ids = post('ids');
        if (is_array($ids)) {
            foreach($ids as $index=>$id) {

                $block = PageBlock::find($id);
                $block->sort_order = $index;
                $block->save();

            }
        }

    }

    public function onSaveBlock() {

        $partial_block_id = post('partial_block_id');
        $page_id = post('page_id');
        $page_block_id = post('block_id');


        $block = (is_numeric($page_block_id)) ? PageBlock::where('id','=',$page_block_id)->first() : new PageBlock();


        $block->partial = $partial_block_id;
        $block->page_id = $page_id;
        $block->description = post('description');

        $page = post('Page');
        if (!empty($page)){
            //var_dump(post('data'));
            $block->data = array_merge_recursive((array)post('data'), $page['data']);
        } else {
            $block->data = post('data');
        }

        if (!empty(post('aspect'))) {
            $block->aspect = post('aspect');
        }


        $block->save();

        $page = Page::find($page_id);

        Flash::success("The block has been saved");

        return [
            '#structure-blocks'      => $this->makePartial('structure_blocks', [
                'page' =>  $page,
                'blocks' =>  $page->blocks,
                'block' =>  $block,
            ])
        ];


    }

    public function onDeleteBlock()
    {

        $page_id = post('page_id');
        $page_block_id = post('block_id');

        if (is_numeric($page_block_id)) {

            $block = PageBlock::where('id','=',$page_block_id)->first();
            $block->delete();

        }


        $page = Page::find($page_id);

        Flash::success("The block has been deleted");

        return [
            '#structure-blocks'      => $this->makePartial('structure_blocks', [
                'page' =>  $page,
                'blocks' =>  $page->blocks,
            ])
        ];

    }

    public function onBlockAddPopup() {


        if (is_numeric(post('block_id'))) {
            $block_id = post('block_id');
            $this->vars['block_id'] = $block_id;
        }

        $partialBlockId = post('partial_block_id');


        if (is_dir($this->getBuilderPath('/'.$partialBlockId))) {

            $this->vars['page_id'] = post('page_id');
            $this->vars['partial_block_id'] = $partialBlockId;

            $this->vars['info'] = $this->makeConfig($this->getBuilderPath('/'.$partialBlockId.'/info.yaml'));

            $config = $this->makeConfig($this->getBuilderPath('/'.$partialBlockId.'/fields.yaml'));
            //$config->model = (is_null($block_id)) ? new \Quivi\Website\Models\PageBlock : PageBlock::find(PageBlock)->first();
            $config->model = (isset($block_id) && is_numeric($block_id)) ? PageBlock::where('id', '=',$block_id)->first() : new PageBlock();

            $widget = $this->makeWidget('Backend\Widgets\Form', $config);

            $widget->bindToController();

            //$widget->makeItemFormWidget();

            $this->vars['widget'] = $widget;
            $this->vars['model'] = $config->model;

            return $this->makePartial('block_popup');

        } else return false;
    }


    private function getBuilderBlocks() {
        $blocks = [];
        $dirs = array_filter(glob($this->getBuilderPath('/*')), 'is_dir');

        foreach($dirs as $dir) {

            if (file_exists($dir.'/info.yaml')) {

                $id = str_replace($this->getBuilderPath('/'),"",$dir);

                $block = [
                    "id"    =>  $id,
                    "info" => $this->makeConfig($dir.'/info.yaml'),
                    "fields"    =>  $this->makeConfig($dir.'/fields.yaml')
                ];

                $blocks[] = $block;

            }

        }

        return $blocks;

    }

    public function update($id = null) {

        parent::update($id);


        $this->vars['blocks'] = $this->getBuilderBlocks();


    }


    public function onDuplicate()
    {
        $data = Input::get("Page");

        $original = Page::where('slug', $data['slug'])->first();

        $data['name'] = "Copia di ".$data['name'];
        $data['slug'] = str_slug($data['name'])."-".substr(md5(time()),0,5);
        
        $page = Page::create($data);
        $page->save();

        

        foreach($original->blocks as $block){
            $page->blocks()->add($block);
        }
        

        return \Redirect('/backend/quivi/website/pages');
    }




}

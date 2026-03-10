<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Member;

/**
 * Members Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Members extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Members Component',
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

    public function onRun() {
        $this->page['highlight_members'] = Member::highlighted()->get()->take(4);

        if ($this->property('member_slug')) {

            $this->page['member'] = $this->getMember($this->property('member_slug'));

        }
    }

    public function getMember($member_slug = null) {
        return Member::where('slug', $member_slug)->firstOrFail();
    }

    public function getMembers() {
        return Member::orderBy('firstname', 'asc')->get();
    }

}

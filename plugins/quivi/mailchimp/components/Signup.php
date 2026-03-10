<?php namespace Quivi\MailChimp\Components;

use Validator;
use ValidationException;
use ApplicationException;
use Cms\Classes\ComponentBase;

class Signup extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Signup Form',
            'description' => 'Sign up a new person to a mailing list.'
        ];
    }

    public function defineProperties()
    {
        return [
            'list' => [
                'title'       => 'MailChimp List ID',
                'description' => 'In MailChimp account, select List > Tools and look for a List ID.',
                'type'        => 'string'
            ],
            'confirm' => [
                'title'       => 'Double Opt-in',
                'description' => 'Enable confirmation to MailChimp list subscription.',
                'type'        => 'checkbox'
            ],
        ];
    }

    public function onSignup($data = null, $list_id = null)
{
    
    if ($list_id === null) {
        $list_id = env('MC_LIST_ID');
    }

    if (!env('MC_KEY') || !$list_id) {
        throw new ApplicationException('MailChimp API key is not configured.');
    }

    /*
     * Validate input
     */
    $data = post();

    $rules = [
        'email' => 'required|email|min:2|max:64',
    ];

    $validation = Validator::make($data, $rules);
    if ($validation->fails()) {
        throw new ValidationException($validation);
    }

    $this->page['error'] = null;

    $merge_fields = isset($data['merge']) && is_array($data['merge']) && count($data['merge']) 
        ? $data['merge'] 
        : [];

    $email = strtolower(post('email'));
    $member = (new \NZTim\Mailchimp\Member($email))
        ->confirm(false);

    // Aggiunge o aggiorna il membro nella lista
    \Mailchimp::addUpdateMember($list_id, $member);

    $origin = $data['origin'] ?? 'newsletter';
    if ($origin == 'newsletter'){
        \Mailchimp::addTags($list_id, $email, ['newsletter']);
    } elseif ($origin == 'joinus'){
        \Mailchimp::addTags($list_id, $email, ['joinus']);
    }

    $lang = $data['lang'] ?? 'en';
    if ($lang == 'it') {
        \Mailchimp::addTags($list_id, $email, ['it']);
    } else {
        \Mailchimp::addTags($list_id, $email, ['en']);
    }
    
}

}

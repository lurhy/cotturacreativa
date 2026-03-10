<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Ticket;
use Offline\Mall\Models\Product;

use Quivi\Spaghettiboost\Classes\Utils;

/**
 * Spaghetti_Tickets Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Tickets extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Spaghetti_tickets Component',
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

    public function onTicketSubmit() {
        \Log::info('new quotation');

        $data = post();

        $ticket = new Ticket;
        $ticket->product_id = $data['product_id'];
        $ticket->content = $data['content'];
        $ticket->email = $data['email'];
        $ticket->save();

        $product = Product::find($data['product_id']);
        
        \Mail::send('quivi.spaghettiboost::mail.submit-ticket-quotation', [
            "ticket"   =>  $ticket ?? null,
            "product"   =>  $product ?? null,
            "product_backend_url" => Utils::productUpdatePermalink($product) ?? null,
        ], function($message) use($ticket) {
            $message->from(env('FROM_MAIL_TICKET_ADMIN'), 'SPAGHETTIBOOST');
            $message->to(env('MAIL_TICKET_ADMIN'), 'SPAGHETTIBOOST');
        });

        \Mail::send('quivi.spaghettiboost::mail.submit-ticket-quotation-thanku', [
            "ticket"   =>  $ticket ?? null,
            "product"   =>  $product ?? null,
        ], function($message) use($ticket) {
            $message->from(env('MAIL_TICKET_ADMIN'), 'SPAGHETTIBOOST');
            $message->to($ticket->email);
        });
        
        return ['#form_container'=>$this->renderPartial('thank-u-ticket.htm')];
    }
}

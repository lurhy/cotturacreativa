<?php declare(strict_types=1);

namespace Quivi\Spaghettiboost\Components;

use OFFLINE\Mall\Components\QuickCheckout;

use Auth;
use DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Collection;
use October\Rain\Exception\ValidationException;
use OFFLINE\Mall\Classes\Customer\SignUpHandler;
use OFFLINE\Mall\Classes\Payments\PaymentGateway;
use OFFLINE\Mall\Classes\Payments\PaymentRedirector;
use OFFLINE\Mall\Classes\Payments\PaymentService;
use OFFLINE\Mall\Models\Cart;
use OFFLINE\Mall\Models\CartProduct;
use OFFLINE\Mall\Models\GeneralSettings;
use OFFLINE\Mall\Models\Order;
use OFFLINE\Mall\Models\PaymentMethod;
use OFFLINE\Mall\Models\ShippingMethod;
use OFFLINE\Mall\Models\User;
use OFFLINE\Mall\Models\Variant;
use RainLab\Location\Models\Country;
use RainLab\User\Facades\Auth as FrontendAuth;
use Validator;

/**
 * The QuickCheckout component provides a checkout process on a single page.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */

class Spaghetti_QuickCheckout extends QuickCheckout
{

    public function updateForm(array $withData = [])
    {
        $withAlias = function (string $partial) {
            return $this->alias . '::' . $partial;
        };

        return array_merge(
            [
                '.mall-quick-checkout__shipping-methods' => $this->renderPartial($withAlias('shippingmethod')),
                '.mall-quick-checkout__payment-methods' => $this->renderPartial($withAlias('paymentmethod')),
                '.mall-quick-checkout__cart' => $this->renderPartial($withAlias('cart')),
                '.mall-cart' => $this->renderPartial('quickcheckout/checkout-cart')
            ],
            $withData
        );
    }
    /**
     * The shipping method has been changed.
     *
     * @return array
     * @throws ValidationException
     */
    public function onChangeShippingMethodSpaghetti()
    {
        $v = Validator::make(
            post(),
            [
                'id' => 'required|exists:offline_mall_shipping_methods,id',
            ]
        );

        if ($v->fails()) {
            throw new ValidationException($v);
        }

        $id = post('id');

        if (!$this->shippingMethods || !$this->shippingMethods->contains($id)) {
            throw new ValidationException(
                [
                    'id' => trans('offline.mall::lang.components.shippingMethodSelector.errors.unavailable'),
                ]
            );
        }

        $method = ShippingMethod::find($id);
        $this->cart->setShippingMethod($method);
        $this->cart->validateShippingMethod();
        $this->setData();
        return $this->updateForm(
            [
                'method' => $method,
            ]
        );


    }


}

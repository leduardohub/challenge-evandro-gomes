<?php
namespace DigitalHub\RuleByDevice\Plugin\Quote;

use Magento\Framework\Webapi\Rest\Request;
use Magento\Quote\Api\Data\CartInterface;
use Magento\Quote\Api\CartRepositoryInterface;

class CartRepositoryDevicePlugin
{
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function beforeSave(CartRepositoryInterface $subject, CartInterface $quote)
    {
        $headers = $this->request->getHeaders();
        $device = $headers['X-Client-Device'][0] ?? null;

        if ($device) {
            $device = strtolower(trim($device));
            $quote->setData('device', $device);

            $ext = $quote->getExtensionAttributes();
            if ($ext) {
                $ext->setDevice($device);
                $quote->setExtensionAttributes($ext);
            }
        }

        return [$quote];
    }
}

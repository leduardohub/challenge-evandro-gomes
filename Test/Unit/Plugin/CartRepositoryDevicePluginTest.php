<?php
declare(strict_types=1);

namespace DigitalHub\RuleByDevice\Test\Unit\Plugin;

use DigitalHub\RuleByDevice\Plugin\Quote\CartRepositoryDevicePlugin;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Quote\Api\Data\CartInterface;
use PHPUnit\Framework\TestCase;

class CartRepositoryDevicePluginTest extends TestCase
{
    public function testBeforeSaveSetsDevice(): void
    {
        $request = $this->createMock(Request::class);
        $request->method('getHeaders')->willReturn(['X-Client-Device' => ['ios']]);

        $quote = $this->createMock(CartInterface::class);
        $quote->expects($this->once())->method('setData')->with('device', 'ios');

        $plugin = new CartRepositoryDevicePlugin($request);
        $plugin->beforeSave($this->createMock(\Magento\Quote\Api\CartRepositoryInterface::class), $quote);
    }

    public function testBeforeSaveDoesNothingWithoutHeader(): void
    {
        $request = $this->createMock(Request::class);
        $request->method('getHeaders')->willReturn([]);

        $quote = $this->createMock(CartInterface::class);
        $quote->expects($this->never())->method('setData');

        $plugin = new CartRepositoryDevicePlugin($request);
        $plugin->beforeSave($this->createMock(\Magento\Quote\Api\CartRepositoryInterface::class), $quote);
    }
}

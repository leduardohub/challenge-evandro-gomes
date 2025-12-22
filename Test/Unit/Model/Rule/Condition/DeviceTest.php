<?php
declare(strict_types=1);

namespace DigitalHub\RuleByDevice\Test\Unit\Model\Rule\Condition;

use DigitalHub\RuleByDevice\Model\Rule\Condition\Device;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Rule\Model\Condition\Context;
use PHPUnit\Framework\TestCase;

class DeviceTest extends TestCase
{
    public function testValidateReturnsTrueForMatchingDevice(): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn(true);

        $condition = new Device($this->createMock(Context::class), $scopeConfig);
        $condition->setValue('ios');

        $quote = new class {
            public function getData($key) { return 'ios'; }
        };

        $model = new class($quote) {
            private $quote;
            public function __construct($quote) { $this->quote = $quote; }
            public function getQuote() { return $this->quote; }
        };

        $this->assertTrue($condition->validate($model));
    }

    public function testValidateReturnsFalseForDifferentDevice(): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn(true);

        $condition = new Device($this->createMock(Context::class), $scopeConfig);
        $condition->setValue('ios');

        $quote = new class {
            public function getData($key) { return 'android'; }
        };

        $model = new class($quote) {
            private $quote;
            public function __construct($quote) { $this->quote = $quote; }
            public function getQuote() { return $this->quote; }
        };

        $this->assertFalse($condition->validate($model));
    }
}

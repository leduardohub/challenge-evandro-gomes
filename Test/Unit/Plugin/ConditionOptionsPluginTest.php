<?php
declare(strict_types=1);

namespace DigitalHub\RuleByDevice\Test\Unit\Plugin;

use DigitalHub\RuleByDevice\Plugin\SalesRule\ConditionOptionsPlugin;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;

class ConditionOptionsPluginTest extends TestCase
{
    public function testConditionAppearsWhenEnabled(): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn(true);

        $plugin = new ConditionOptionsPlugin($scopeConfig);
        $result = $plugin->afterGetNewChildSelectOptions(
            $this->createMock(\Magento\SalesRule\Model\Rule\Condition\Combine::class),
            []
        );

        $this->assertNotEmpty($result);
        $this->assertEquals('Device', $result[0]['label']);
    }

    public function testConditionDoesNotAppearWhenDisabled(): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn(false);

        $plugin = new ConditionOptionsPlugin($scopeConfig);
        $result = $plugin->afterGetNewChildSelectOptions(
            $this->createMock(\Magento\SalesRule\Model\Rule\Condition\Combine::class),
            []
        );

        $this->assertEmpty($result);
    }
}

<?php
declare(strict_types=1);

namespace DigitalHub\RuleByDevice\Test\Unit\Model\System;

use DigitalHub\RuleByDevice\Model\System\Config;
use DigitalHub\RuleByDevice\Api\System\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    private Config $instance;
    private ScopeConfigInterface $scopeConfigMock;

    protected function setUp(): void
    {
        $this->scopeConfigMock = $this->createMock(ScopeConfigInterface::class);
        $this->instance = new Config($this->scopeConfigMock);
    }

    public function testIsEnabledReturnsTrue(): void
    {
        $this->scopeConfigMock->method('isSetFlag')
            ->with(ConfigInterface::CATALOG_RULE_PATH_ENABLE)
            ->willReturn(true);

        $this->assertTrue($this->instance->isEnabled());
    }

    public function testIsEnabledReturnsFalse(): void
    {
        $this->scopeConfigMock->method('isSetFlag')
            ->with(ConfigInterface::CATALOG_RULE_PATH_ENABLE)
            ->willReturn(false);

        $this->assertFalse($this->instance->isEnabled());
    }

    public function testGetDeviceListReturnsConfiguredValue(): void
    {
        $this->scopeConfigMock->method('getValue')
            ->with(ConfigInterface::CATALOG_RULE_PATH_DEVICE_LIST)
            ->willReturn('ios,android');

        $this->assertSame('ios,android', $this->instance->getDeviceList());
    }
}

<?php
/**
 * @copyright  Copyright (c) 2023 Digital Hub (https://digitalhub.com.br)
 * @author     Dev Team
 */

declare(strict_types=1);

namespace DigitalHub\RuleByDevice\Model\System;

use DigitalHub\RuleByDevice\Api\System\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class Config implements ConfigInterface
{
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isEnabled(string $scope = ScopeConfigInterface::SCOPE_TYPE_DEFAULT): bool
    {
        return $this->scopeConfig->isSetFlag(self::CATALOG_RULE_PATH_ENABLE, $scope);
    }

    public function getDeviceList(string $scope = ScopeConfigInterface::SCOPE_TYPE_DEFAULT): string
    {
        return (string)$this->scopeConfig->getValue(self::CATALOG_RULE_PATH_DEVICE_LIST, $scope);
    }
}

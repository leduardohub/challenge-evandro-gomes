<?php
namespace DigitalHub\RuleByDevice\Plugin\SalesRule;

use Magento\Framework\App\Config\ScopeConfigInterface;

class ConditionOptionsPlugin
{
    private ScopeConfigInterface $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function afterGetNewChildSelectOptions(
        \Magento\SalesRule\Model\Rule\Condition\Combine $subject,
        array $result
    ) {
        $enabled = (bool)$this->scopeConfig->getValue('digitalhub_rule_by_device/general/enabled');
        if ($enabled) {
            $result[] = [
                'label' => __('Device'),
                'value' => 'DigitalHub\RuleByDevice\Model\Rule\Condition\Device'
            ];
        }
        return $result;
    }
}

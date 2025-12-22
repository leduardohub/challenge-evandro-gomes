<?php
namespace DigitalHub\RuleByDevice\Model\Rule\Condition;

use Magento\Rule\Model\Condition\AbstractCondition;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\App\Config\ScopeConfigInterface;

class Device extends AbstractCondition
{
    private ScopeConfigInterface $scopeConfig;

    public function __construct(
        \Magento\Rule\Model\Condition\Context $context,
        ScopeConfigInterface $scopeConfig,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->scopeConfig = $scopeConfig;
    }

    public function loadAttributeOptions()
    {
        $this->setAttributeOption(['device' => __('Device')]);
        return $this;
    }

    public function getInputType() {
	return 'select';
    }

    public function getValueElementType() {
        return 'select';
    }

    public function getValueOptions()
    {
        return [
            ['value' => 'web', 'label' => __('Web')],
            ['value' => 'android', 'label' => __('Android')],
            ['value' => 'ios', 'label' => __('iOS')],
        ];
    }

    public function validate(AbstractModel $model)
    {
        $enabled = (bool)$this->scopeConfig->getValue('digitalhub_rule_by_device/general/enabled');
        if (!$enabled) {
            return true;
        }

        $quote = $model->getQuote() ?: ($model->getAddress() ? $model->getAddress()->getQuote() : null);
        if (!$quote) {
            return false;
        }

        $device = $quote->getData('device');
        if (!$device) {
            return false;
        }

        return $this->validateAttribute($device);
    }
}

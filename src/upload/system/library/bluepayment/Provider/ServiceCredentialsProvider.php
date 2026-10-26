<?php

namespace BluePayment\Provider;

require_once DIR_SYSTEM . '/library/bluepayment/ValueObject/ServiceCredentials.php';

use Registry;
use bluepayment\ValueObject\ServiceCredentials;

final class ServiceCredentialsProvider
{
    private $registry;
    private $current_currency;

    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
        $this->current_currency = $this->registry->get('session')->data['currency'];

        $this->registry->get('load')->model('setting/setting');
    }

    public function currencyServiceExists($currency = '')
    {
        $currency = $currency !== '' ? $currency : $this->current_currency;

        return isset($this->getAllServiceCredentials()[$currency]);
    }

    public function getCurrencyServiceCredentials($currency = '')
    {
        $service_credentials = $this->getAllServiceCredentials();
        $currency = $currency !== '' ? $currency : $this->current_currency;
        $credentials = isset($service_credentials[$currency]) ? $service_credentials[$currency] : null;

        if (!is_array($credentials)) {
            throw new \InvalidArgumentException('Payment service is not configured for this currency.');
        }

        $serviceId = (int) (isset($credentials['service_id']) ? $credentials['service_id'] : 0);
        $sharedKey = isset($credentials['shared_key']) ? $credentials['shared_key'] : '';

        if ($serviceId <= 0 || !is_string($sharedKey) || trim($sharedKey) === '') {
            throw new \InvalidArgumentException('Payment service credentials are incomplete.');
        }

        $this->current_currency = $currency;

        return new ServiceCredentials($serviceId, trim($sharedKey));
    }

    public function getCurrentCurrency()
    {
        return $this->current_currency;
    }

    private function getAllServiceCredentials()
    {
        $settings = $this->registry->get('model_setting_setting')->getSetting('bluepayment');
        $credentials = isset($settings['bluepayment_currency']) ? $settings['bluepayment_currency'] : [];

        return is_array($credentials) ? $credentials : [];
    }
}

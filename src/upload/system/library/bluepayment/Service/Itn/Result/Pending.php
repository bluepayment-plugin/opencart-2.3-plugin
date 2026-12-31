<?php

namespace BluePayment\Service\Itn\Result;

use BlueMedia\OnlinePayments\Model\ItnIn;

final class Pending extends Result
{
    public function canProcess($transactionStatus, $orderStatusId)
    {
        return $transactionStatus === ItnIn::PAYMENT_STATUS_PENDING;
    }

    public function process($orderId)
    {
        // Checkout already set the pending status. An ITN can arrive after
        // a final result, so acknowledge it without writing order history.
    }
}

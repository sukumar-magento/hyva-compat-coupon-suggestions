<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatCouponSuggestions\Observer;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\LayoutInterface;
use Mage2Expert\CouponSuggestions\Observer\AddCartLayoutHandle;

/**
 * Adds the Hyvä variant of the base module's "Totals Section" cart layout handle.
 *
 * Hyvä adds "hyva_" handles before the base module adds its handle, so the Hyvä variant is added here.
 */
class AddHyvaCartLayoutHandle implements ObserverInterface
{
    /**
     * @param CurrentTheme $currentTheme
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme
    ) {
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        /** @var LayoutInterface $layout */
        $layout = $observer->getData('layout');
        $update = $layout->getUpdate();
        if (!$this->currentTheme->isHyva()
            || !in_array(AddCartLayoutHandle::HANDLE, $update->getHandles(), true)
        ) {
            return;
        }

        $update->addHandle('hyva_' . AddCartLayoutHandle::HANDLE);
    }
}

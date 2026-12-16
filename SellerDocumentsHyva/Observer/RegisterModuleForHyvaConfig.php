<?php
/**
 * Copyright © Lotvane. Licensed under the Open Software License 3.0 (OSL-3.0), see LICENSE.txt.
 */
declare(strict_types=1);

namespace Lotvane\SellerDocumentsHyva\Observer;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Adds this module to app/etc/hyva-themes.json so the theme's Tailwind build scans our templates.
 * Run "bin/magento hyva:config:generate" and rebuild the theme CSS after installing.
 */
class RegisterModuleForHyvaConfig implements ObserverInterface
{
    public function __construct(private readonly ComponentRegistrar $componentRegistrar)
    {
    }

    public function execute(Observer $event): void
    {
        $config = $event->getData('config');
        $extensions = $config->hasData('extensions') ? $config->getData('extensions') : [];
        $path = $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, 'Lotvane_SellerDocumentsHyva');
        $extensions[] = ['src' => substr($path, strlen(BP) + 1)];
        $config->setData('extensions', $extensions);
    }
}

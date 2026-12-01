<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Foundation\Setup\Patch\Data;

use Infrangible\Foundation\Helper\Data;
use Magento\Framework\FlagManager;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Removes the cached package list, so that the cron job loads it again without notifications.
 *
 * Lists of version 3.0 and older contain packages that are no Magento modules or themes, like the PHPStan rules for
 * developers, and do not know the basic modules.
 */
class ReloadPackages implements DataPatchInterface
{
    /**
     * @param FlagManager $flagManager
     */
    public function __construct(protected FlagManager $flagManager)
    {
    }

    /**
     * Removes the cached package list.
     *
     * @return $this
     */
    public function apply(): static
    {
        $this->flagManager->deleteFlag(Data::FLAG_AVAILABLE_PACKAGES);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}

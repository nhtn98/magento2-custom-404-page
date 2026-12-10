<?php
/**
 * Magemagic_Custom404
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\Custom404\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Where the suggested products on the 404 page come from.
 */
class ProductSource implements OptionSourceInterface
{
    public const NEWEST = 'newest';
    public const CATEGORY = 'category';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::NEWEST, 'label' => __('Newest products')],
            ['value' => self::CATEGORY, 'label' => __('From a specific category')],
        ];
    }
}

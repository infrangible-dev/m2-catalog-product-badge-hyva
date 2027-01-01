<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductBadgeHyva\Block;

use Hyva\Theme\ViewModel\CurrentProduct;
use Infrangible\CatalogProductBadge\Block\BadgesFactory;
use Infrangible\CatalogProductBadge\Model\BadgeProvider;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;

/**
 * Shows the badges of the product inside the gallery of the product page, directly on the image.
 *
 * The gallery has a container for it since Hyvä 1.5, which can show the thumbnails beside the image.
 */
class GalleryBadges extends AbstractBlock
{
    /**
     * @param Context $context
     * @param CurrentProduct $currentProduct
     * @param BadgeProvider $badgeProvider
     * @param BadgesFactory $badgesFactory
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected CurrentProduct $currentProduct,
        protected BadgeProvider $badgeProvider,
        protected BadgesFactory $badgesFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the badges without an image, or nothing if the product has no badges.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        $product = $this->currentProduct->exists() ? $this->currentProduct->get() : null;

        if (! $product instanceof Product) {
            return '';
        }

        return $this->badgesFactory->create()
            ->setBadges($this->badgeProvider->getBadges($product))
            ->setGallery(true)
            ->toHtml();
    }
}

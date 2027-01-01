<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductBadgeHyva\Test\Unit\Block;

use Hyva\Theme\ViewModel\CurrentProduct;
use Infrangible\CatalogProductBadge\Block\Badges;
use Infrangible\CatalogProductBadge\Block\BadgesFactory;
use Infrangible\CatalogProductBadge\Model\Badge;
use Infrangible\CatalogProductBadge\Model\BadgeProvider;
use Infrangible\CatalogProductBadge\Model\Config\Source\Position;
use Infrangible\CatalogProductBadgeHyva\Block\GalleryBadges;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Context;
use PHPUnit\Framework\TestCase;
use ReflectionException;
use ReflectionMethod;

/**
 * Tests the badges inside the gallery of the product page.
 */
class GalleryBadgesTest extends TestCase
{
    /**
     * The block for the badges gets the badges of the product and knows that it is on the gallery.
     *
     * @throws ReflectionException
     */
    public function testShowsTheBadgesOfTheProductOnTheGallery(): void
    {
        $product = $this->createStub(Product::class);
        $badges = [new Badge('new', 'New', Position::TOP_LEFT)];

        $currentProduct = $this->createStub(CurrentProduct::class);
        $currentProduct->method('exists')->willReturn(true);
        $currentProduct->method('get')->willReturn($product);

        $badgeProvider = $this->createMock(BadgeProvider::class);
        $badgeProvider->expects($this->once())->method('getBadges')->with($product)->willReturn($badges);

        $block = $this->createMock(Badges::class);
        $block->expects($this->once())->method('setBadges')->with($badges)->willReturnSelf();
        $block->expects($this->once())->method('setGallery')->with(true)->willReturnSelf();
        $block->method('toHtml')->willReturn('<span>New</span>');

        $badgesFactory = $this->createStub(BadgesFactory::class);
        $badgesFactory->method('create')->willReturn($block);

        $this->assertSame('<span>New</span>', $this->render($currentProduct, $badgeProvider, $badgesFactory));
    }

    /**
     * Without a product, nothing is shown and no badges are determined.
     *
     * @throws ReflectionException
     */
    public function testShowsNothingWithoutProduct(): void
    {
        $currentProduct = $this->createStub(CurrentProduct::class);
        $currentProduct->method('exists')->willReturn(false);

        $badgeProvider = $this->createMock(BadgeProvider::class);
        $badgeProvider->expects($this->never())->method('getBadges');

        $this->assertSame(
            '',
            $this->render($currentProduct, $badgeProvider, $this->createStub(BadgesFactory::class))
        );
    }

    /**
     * Returns the HTML of the block without the events and the cache of Magento around it.
     *
     * @param CurrentProduct $currentProduct
     * @param BadgeProvider $badgeProvider
     * @param BadgesFactory $badgesFactory
     *
     * @return string
     * @throws ReflectionException
     */
    private function render(
        CurrentProduct $currentProduct,
        BadgeProvider $badgeProvider,
        BadgesFactory $badgesFactory
    ): string {
        $block = new GalleryBadges($this->createStub(Context::class), $currentProduct, $badgeProvider, $badgesFactory);

        $html = (new ReflectionMethod($block, '_toHtml'))->invoke($block);

        return is_string($html) ? $html : '';
    }
}

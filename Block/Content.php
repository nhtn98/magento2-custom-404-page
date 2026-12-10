<?php
/**
 * Magemagic_Custom404
 *
 * @author    Magemagic
 * @license   Proprietary
 */
declare(strict_types=1);

namespace Magemagic\Custom404\Block;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

/**
 * Renders the custom 404 (no-route) page content.
 */
class Content extends Template
{
    private const XML_PATH = 'magemagic_custom404/';

    public function __construct(
        Template\Context $context,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly Visibility $visibility,
        private readonly PriceCurrencyInterface $priceCurrency,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Master switch — when off, the template shows a minimal not-found page.
     */
    public function isEnabled(): bool
    {
        return $this->flag('general/enabled');
    }

    public function getTitle(): string
    {
        $title = $this->value('general/title');

        return $title !== '' ? $title : (string)__('Oops! Page not found');
    }

    public function getSubtitle(): string
    {
        return $this->value('general/subtitle');
    }

    public function isShowSearch(): bool
    {
        return $this->flag('general/show_search');
    }

    public function getSearchActionUrl(): string
    {
        return $this->getUrl('catalogsearch/result/');
    }

    public function getHomeButtonText(): string
    {
        $text = $this->value('general/home_button_text');

        return $text !== '' ? $text : (string)__('Go to Homepage');
    }

    public function getHomeButtonUrl(): string
    {
        return $this->resolveUrl($this->value('general/home_button_url'));
    }

    /* ---------------------------------------------------------------- */
    /* Category links                                                    */
    /* ---------------------------------------------------------------- */

    public function isShowLinks(): bool
    {
        return $this->flag('links/show_links');
    }

    public function getLinksTitle(): string
    {
        return $this->value('links/links_title');
    }

    /**
     * @return array<int, array{name:string, url:string}>
     */
    public function getCategoryLinks(): array
    {
        if (!$this->isShowLinks()) {
            return [];
        }

        $limit = max(1, (int)$this->value('links/count'));
        $store = $this->_storeManager->getStore();

        try {
            $collection = $this->categoryCollectionFactory->create();
            $collection->setStore($store)
                ->addAttributeToSelect(['name', 'url_key', 'url_path'])
                ->addFieldToFilter('parent_id', (int)$store->getRootCategoryId())
                ->addAttributeToFilter('is_active', 1)
                ->addAttributeToFilter('include_in_menu', 1)
                ->setOrder('position', 'ASC')
                ->setPageSize($limit);

            $links = [];
            foreach ($collection as $category) {
                $links[] = [
                    'name' => (string)$category->getName(),
                    'url' => (string)$category->getUrl(),
                ];
            }

            return $links;
        } catch (\Exception $e) {
            return [];
        }
    }

    /* ---------------------------------------------------------------- */
    /* Suggested products                                                */
    /* ---------------------------------------------------------------- */

    public function isShowProducts(): bool
    {
        return $this->flag('suggestions/show_products');
    }

    public function getProductsTitle(): string
    {
        return $this->value('suggestions/products_title');
    }

    /**
     * @return array<int, array{name:string, url:string, image:string, price:string, regular:string, discount:bool}>
     */
    public function getSuggestedProducts(): array
    {
        if (!$this->isShowProducts()) {
            return [];
        }

        $count = max(1, (int)$this->value('suggestions/count'));
        $mediaUrl = $this->_storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);

        try {
            $collection = $this->productCollectionFactory->create();
            $collection->addAttributeToSelect(['name', 'image', 'price'])
                ->addStoreFilter()
                ->setVisibility($this->visibility->getVisibleInCatalogIds())
                ->addAttributeToFilter('status', Status::STATUS_ENABLED);

            if ($this->value('suggestions/source') === 'category') {
                $categoryId = (int)$this->value('suggestions/category_id');
                if ($categoryId > 0) {
                    $collection->addCategoriesFilter(['in' => [$categoryId]]);
                }
            }

            $collection->setOrder('created_at', 'desc')->setPageSize($count);

            $items = [];
            foreach ($collection as $product) {
                $image = (string)$product->getImage();
                $final = (float)$product->getFinalPrice();
                $regular = (float)$product->getPrice();
                $items[] = [
                    'name' => (string)$product->getName(),
                    'url' => (string)$product->getProductUrl(),
                    'image' => ($image !== '' && $image !== 'no_selection')
                        ? $mediaUrl . 'catalog/product' . $image
                        : '',
                    'price' => $this->priceCurrency->format($final, false),
                    'regular' => $this->priceCurrency->format($regular, false),
                    'discount' => $final < $regular,
                ];
            }

            return $items;
        } catch (\Exception $e) {
            return [];
        }
    }

    /* ---------------------------------------------------------------- */

    private function resolveUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return $this->_storeManager->getStore()->getBaseUrl();
        }

        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        return $this->_storeManager->getStore()->getBaseUrl() . ltrim($url, '/');
    }

    private function flag(string $key): bool
    {
        return $this->_scopeConfig->isSetFlag(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }

    private function value(string $key): string
    {
        return (string)$this->_scopeConfig->getValue(self::XML_PATH . $key, ScopeInterface::SCOPE_STORE);
    }
}

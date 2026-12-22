<?php

namespace Lenys\CategoryBanner\Block;

class CategoryBanner extends \Magento\Framework\View\Element\Template{

    /**
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var \Magento\Cms\Model\Template\FilterProvider
     */
    protected $_filterProvider = null;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Cms\Model\Template\FilterProvider $filterProvider
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider,
        \Magento\Framework\Registry $registry,
        array $data = [],

    ) {
        $this->_filterProvider = $filterProvider;
        $this->_coreRegistry = $registry;

        parent::__construct($context, $data);
    }


    public function getCurrentCategory()
    {
        return $this->_coreRegistry->registry('current_category');
    }

    public function hasCategoryBanner()
    {
        $category = $this->getCurrentCategory();
        if (!$category) {
            return false;
        }

        return $category->getCategoryBannerContent() || $this->getCmsBlockId();
    }

    /**
     * ID of the CMS block selected for the current category's banner, or null
     *
     * @return int|null
     */
    public function getCmsBlockId()
    {
        $category = $this->getCurrentCategory();
        $blockId = $category ? (int)$category->getCategoryBannerBlock() : 0;

        return $blockId > 0 ? $blockId : null;
    }

    /**
     * HTML of the selected CMS block (empty if the block is disabled or not assigned to the current store)
     *
     * @return string
     */
    public function getCmsBlockHtml()
    {
        $blockId = $this->getCmsBlockId();
        if (!$blockId) {
            return '';
        }

        return $this->getLayout()
            ->createBlock(\Magento\Cms\Block\Block::class)
            ->setBlockId($blockId)
            ->toHtml();
    }

    public function getPosition()
    {
        $category = $this->getCurrentCategory();
        return $category->getCategoryBannerPosition();
    }

    public function getBannerHtml()
    {
        $category = $this->getCurrentCategory();
        $content = (string)$category->getCategoryBannerContent();

        return $content !== '' ? $this->_filterProvider->getPageFilter()->filter($content) : '';
    }


}

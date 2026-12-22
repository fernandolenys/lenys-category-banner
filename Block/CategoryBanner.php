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
        return $category->getCategoryBannerContent() ? true : false ;
    }

    public function getPosition()
    {
        $category = $this->getCurrentCategory();
        return $category->getCategoryBannerPosition();
    }

    public function getBannerHtml()
    {
        $category = $this->getCurrentCategory();
        return $this->_filterProvider->getPageFilter()->filter($category->getCategoryBannerContent());
    }


}

<?php

class PurchaseByItemSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
			'productCategory:resetScope',
            'brand:resetScope',
            'purchaseDetails' => array(
                'with' => array(
                    'purchaseHeader' => array(
                        'with' => array('supplier:resetScope')
                    ),
                ),
            ),
		);
        
        $this->dataProvider->criteria->together = true;
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('purchaseHeader.is_inactive', 0);
		$this->dataProvider->criteria->compare('purchaseDetails.is_inactive', 0);
        
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 1000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.name');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        $this->dataProvider->criteria->addBetweenCondition('purchaseHeader.date', $startDate, $endDate);
        
        $this->dataProvider->criteria->compare('t.name', $filters['productName'], TRUE);
        $this->dataProvider->criteria->compare('t.size', $filters['productSize'], TRUE);
        $this->dataProvider->criteria->compare('t.brand_id', $filters['productBrandId']);
        $this->dataProvider->criteria->compare('t.product_category_id', $filters['productCategoryId']);
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('purchaseHeader.is_inactive', 0);
		$this->dataProvider->criteria->compare('purchaseDetails.is_inactive', 0);
    }

}

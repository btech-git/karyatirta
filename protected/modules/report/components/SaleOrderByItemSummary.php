<?php

class SaleOrderByItemSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
			'productCategory:resetScope',
            'brand:resetScope',
            'saleOrderDetails' => array(
                'with' => array(
                    'saleOrderHeader' => array(
                        'with' => array(
                            'customer:resetScope'
                        ),
                    ),
                ),
            ),
		);
        
        $this->dataProvider->criteria->together = true;
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderHeader.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderDetails.is_inactive', 0);
        
//        $this->dataProvider->criteria->select = 't.*';
//		$this->dataProvider->criteria->join = '
//			JOIN ' . SaleOrderDetail::model()->tableName() . ' saleDetails ON saleDetails.product_id = t.id
//			JOIN ' . SaleOrderHeader::model()->tableName() . ' saleHeader ON saleHeader.id = saleDetails.sale_order_header_id
//		';
//		$this->dataProvider->criteria->group = 't.id';
		
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 1000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.name, t.size');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        $this->dataProvider->criteria->addBetweenCondition('saleOrderHeader.date', $startDate, $endDate);
        
        $this->dataProvider->criteria->compare('t.name', $filters['productName'], TRUE);
        $this->dataProvider->criteria->compare('t.size', $filters['productSize'], TRUE);
        $this->dataProvider->criteria->compare('t.brand_id', $filters['productBrandId']);
        $this->dataProvider->criteria->compare('t.product_category_id', $filters['productCategoryId']);
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderHeader.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderDetails.is_inactive', 0);
    }

}

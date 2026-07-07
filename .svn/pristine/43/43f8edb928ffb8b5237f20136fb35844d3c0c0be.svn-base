<?php

class CreditSaleSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {

        $this->dataProvider->criteria->with = array(
            'saleOrderHeaders',
		);
        
        $this->dataProvider->criteria->together = true;
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderHeaders.is_inactive', 0);
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.company ASC');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        
        $this->dataProvider->criteria->addCondition('saleOrderHeaders.grand_total - saleOrderHeaders.total_payment > 0 AND saleOrderHeaders.date <= :end_date');
        $this->dataProvider->criteria->params[':end_date'] = $endDate;
        
        $this->dataProvider->criteria->compare('saleOrderHeaders.is_inactive', 0);
        $this->dataProvider->criteria->compare('t.company', $filters['customerName'], TRUE);
        
        $this->dataProvider->sort = array('defaultOrder' => 't.company ASC, saleOrderHeaders.date ASC');
    }

}

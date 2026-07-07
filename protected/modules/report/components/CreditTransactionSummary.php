<?php

class CreditTransactionSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'saleOrderHeaders',
            'salePaymentHeaders'
		);
        
        $this->dataProvider->criteria->together = true;
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('saleOrderHeaders.is_inactive', 0);
		$this->dataProvider->criteria->compare('salePaymentHeaders.is_inactive', 0);
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.company ASC, saleOrderHeaders.date ASC, salePaymentHeaders.date ASC');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        
        $this->dataProvider->criteria->addBetweenCondition('saleOrderHeaders.date', $startDate, $endDate);
        $this->dataProvider->criteria->addBetweenCondition('salePaymentHeaders.date', $startDate, $endDate);
        
        $this->dataProvider->criteria->compare('saleOrderHeaders.is_inactive', 0);
        $this->dataProvider->criteria->compare('salePaymentHeaders.is_inactive', 0);
        $this->dataProvider->criteria->compare('t.company', $filters['customerName'], TRUE);
        
        $this->dataProvider->sort = array('defaultOrder' => 'saleOrderHeaders.date ASC, salePaymentHeaders.date ASC');
    }

}

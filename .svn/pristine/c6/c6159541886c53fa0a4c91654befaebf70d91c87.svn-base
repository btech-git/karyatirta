<?php

class SalePaymentSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'customer:resetScope'
        );
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 30 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.date', 't.customer_id', 't.id');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        if (!empty($filters['endDate']) || !empty($filters['startDate'])) {
            $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
            $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
            $this->dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }
        $this->dataProvider->criteria->compare('t.customer_id', $filters['customerId']);
        $this->dataProvider->sort = array('defaultOrder'=>'t.cn_ordinal ASC');
//		$this->dataProvider->criteria->compare('customer.company', $filters['customerName'],TRUE);
    }

}

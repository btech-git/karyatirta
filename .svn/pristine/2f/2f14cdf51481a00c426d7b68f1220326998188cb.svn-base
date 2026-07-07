<?php

class PayablePurchaseSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {

        $this->dataProvider->criteria->select = 't.*';
        $this->dataProvider->criteria->join = '
            JOIN ' . PurchaseInvoiceHeader::model()->tableName() . ' purchaseInvoiceHeaders ON purchaseInvoiceHeaders.supplier_id = t.id
        ';

        $this->dataProvider->criteria->group = 't.id';
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.company');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        
        $this->dataProvider->criteria->addCondition('purchaseInvoiceHeaders.grand_total - purchaseInvoiceHeaders.total_payment > 0 AND purchaseInvoiceHeaders.date <= :end_date');
        $this->dataProvider->criteria->params[':end_date'] = $endDate;
        
        $this->dataProvider->criteria->compare('purchaseInvoiceHeaders.is_inactive', 0);
        $this->dataProvider->criteria->compare('t.id', $filters['supplierId']);
        
        $this->dataProvider->sort = array('defaultOrder' => 'purchaseInvoiceHeaders.cn_ordinal ASC');
    }

}

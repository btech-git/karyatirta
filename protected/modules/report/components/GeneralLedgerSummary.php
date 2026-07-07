<?php

class GeneralLedgerSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading($startDate, $endDate, $accountId) {
        $this->dataProvider->criteria->with = array(
            'accountJournals',
        );
        
        $this->dataProvider->criteria->together = true;
        $this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('accountJournals.is_inactive', 0);
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 1000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->defaultOrder = 't.code ASC, accountJournals.date ASC';
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($startDate, $endDate, $accountId) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;
        $this->dataProvider->criteria->addBetweenCondition('accountJournals.date', $startDate, $endDate);

        $this->dataProvider->criteria->compare('t.id', $accountId);
		$this->dataProvider->criteria->compare('t.is_inactive', 0);
		$this->dataProvider->criteria->compare('accountJournals.is_inactive', 0);
    }

    public function getSaldo($startDate) {
        foreach ($this->dataProvider->data as $data) {
            $saldo = $data->getBeginningBalanceLedger($data->id, $startDate);

            foreach ($data->accountJournals as $details) {
                $saldo = $saldo + $details->debit - $details->credit;
                $details->currentSaldo = $saldo;
            }
        }
    }

}

<?php

class SaleChequeSummaryController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleChequeReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $saleCheque = Search::bind(new SaleCheque('search'), isset($_GET['SaleCheque']) ? $_GET['SaleCheque'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';
//        $supplierId = (isset($_POST['PurchaseContract']['supplier_id'])) ? $_POST['PurchaseContract']['supplier_id'] : '';

        $saleChequeSummary = new SaleChequeSummary($saleCheque->search());
        $saleChequeSummary->setupLoading();
        $saleChequeSummary->setupPaging($pageSize, $currentPage);
        $saleChequeSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierId' => $supplierId,
        );
        $saleChequeSummary->setupFilter($filters);

        $this->render('summary', array(
            'saleCheque' => $saleCheque,
            'saleChequeSummary' => $saleChequeSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

}


<?php

class PurchasePaymentSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $purchasePayment = Search::bind(new PurchasePaymentHeader('search'), isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_POST['PurchasePayment']['supplier_id'])) ? $_POST['PurchasePayment']['supplier_id'] : '';


        $purchasePaymentSummary = new PurchasePaymentSummary($purchasePayment->search());
        $purchasePaymentSummary->setupLoading();
        $purchasePaymentSummary->setupPaging($pageSize, $currentPage);
        $purchasePaymentSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierId' => $supplierId,
        );
        $purchasePaymentSummary->setupFilter($filters);

        $this->render('summary', array(
            'purchasePayment' => $purchasePayment,
            'purchasePaymentSummary' => $purchasePaymentSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

}


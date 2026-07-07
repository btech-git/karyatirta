<?php

class PayablePurchaseSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('accounting')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_POST['Supplier']['id'])) ? $_POST['Supplier']['id'] : '';

        $payablePurchaseSummary = new PayablePurchaseSummary($supplier->searchForPayablePurchase());
        $payablePurchaseSummary->setupLoading();
        $payablePurchaseSummary->setupPaging($pageSize, $currentPage);
        $payablePurchaseSummary->setupSorting();
        $filters = array(
            'endDate' => $endDate,
            'supplierId' => $supplier->id,
        );
        $payablePurchaseSummary->setupFilter($filters);

        $this->render('summary', array(
            'supplier' => $supplier,
            'payablePurchaseSummary' => $payablePurchaseSummary,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName
        ));
    }

}


<?php

class SaleIndentController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleIndentReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $saleIndent = Search::bind(new SaleIndentHeader('search'), isset($_GET['SaleIndentHeader']) ? $_GET['SaleIndentHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPagePopUp = (isset($_GET['Product_page'])) ? $_GET['Product_page'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';
        $customerId = (isset($_POST['SaleContract']['customer_id'])) ? $_POST['SaleContract']['customer_id'] : '';

        $saleIndentSummary = new SaleIndentSummary($saleIndent->search());
        $saleIndentSummary->setupLoading();
        $saleIndentSummary->setupPaging($pageSize, $currentPage);
        $saleIndentSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerId' => $customerId,
        );
        $saleIndentSummary->setupFilter($filters);

        $this->render('summary', array(
            'saleIndent' => $saleIndent,
            'saleIndentSummary' => $saleIndentSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName,
//            'productDataProvider' => $productDataProvider,
        ));
    }

}


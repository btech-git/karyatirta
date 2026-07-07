<?php

class CreditSaleSummaryController extends Controller {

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
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';
//        $customerId = (isset($_POST['Customer']['id'])) ? $_POST['Customer']['id'] : '';

        $creditSaleSummary = new CreditSaleSummary($customer->searchForCreditSale());
        $creditSaleSummary->setupLoading();
        $creditSaleSummary->setupPaging($pageSize, $currentPage);
        $creditSaleSummary->setupSorting();
        $filters = array(
            'endDate' => $endDate,
            'customerName' => $customerName,
        );
        $creditSaleSummary->setupFilter($filters);

        $this->render('summary', array(
            'customer' => $customer,
            'creditSaleSummary' => $creditSaleSummary,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName
        ));
    }

}


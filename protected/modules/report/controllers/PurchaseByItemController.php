<?php

class PurchaseByItemController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
		ini_set('memory_limit', '1024M');
        
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentPagePopUp = (isset($_GET['Product_page'])) ? $_GET['Product_page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $productBrandId = (isset($_GET['ProductBrandId'])) ? $_GET['ProductBrandId'] : '';        
        $productSize = (isset($_GET['ProductSize'])) ? $_GET['ProductSize'] : '';        
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';

        $purchaseByItemSummary = new PurchaseByItemSummary($product->search());
        $purchaseByItemSummary->setupLoading();
        $purchaseByItemSummary->setupPaging($pageSize, $currentPage);
        $purchaseByItemSummary->setupSorting();
        $filters = array(
            'productName' => $productName,
            'productSize' => $productSize,
            'productBrandId' => $productBrandId,
            'productCategoryId' =>$productCategoryId,                
            'startDate' => $startDate,
            'endDate' => $endDate,
        );

        $purchaseByItemSummary->setupFilter($filters);

        $this->render('summary', array(
            'purchaseByItemSummary' => $purchaseByItemSummary,
            'productName' => $productName,
            'productSize' => $productSize,
            'productBrandId' => $productBrandId,
            'productCategoryId' =>$productCategoryId, 
            'product' => $product,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }
}


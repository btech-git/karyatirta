<?php

class StockCheckOnlyController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('stockCheckReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : '');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $size = (isset($_GET['Size'])) ? $_GET['Size'] : '';
        $brandId = (isset($_GET['BrandId'])) ? $_GET['BrandId'] : '';
        $productId = (isset($_GET['ProductId'])) ? $_GET['ProductId'] : '';
        
        $stockCheckSummary = new StockCheckSummary($product->searchForReport());
        $stockCheckSummary->setupPaging($pageSize, $currentPage);
        $stockCheckSummary->setupSorting($pageSize, $currentPage);

        $filters = array(
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
        );
        $stockCheckSummary->setupFilter($filters);
       
        $this->render('summary', array(
            'product' => $product,
            'stockCheckSummary' => $stockCheckSummary,
            'currentSort' => $currentSort,
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
        ));
    }

    public function actionAjaxJsonProduct() {
        if (Yii::app()->request->isAjaxRequest) {
            $productId = (isset($_POST['ProductId'])) ? $_POST['ProductId'] : '';

            $product = Product::model()->findByPk($productId);

            $object = array(
                'product_name' => CHtml::value($product, 'name'),
                'product_size' => CHtml::value($product, 'size'),
                'product_brand' => CHtml::value($product, 'brand.name'),
                'product_category' => CHtml::value($product, 'productCategory.name'),
            );
            echo CJSON::encode($object);
        }
    }

}

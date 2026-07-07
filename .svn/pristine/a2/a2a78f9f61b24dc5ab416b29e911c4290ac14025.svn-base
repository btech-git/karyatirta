<?php

class TransferController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'ajaxHtmlAddProduct'
                || $filterChain->action->id === 'ajaxHtmlRemoveProduct'
                || $filterChain->action->id === 'updateAllProduct') {
            if (!(Yii::app()->user->checkAccess('transferCreate')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $transfer = $this->instantiate(null);
        $transfer->header->admin_id = Yii::app()->user->id;

        $productId = isset($_GET['ProductId']) ? $_GET['ProductId'] : '';
        $productCategoryId = isset($_GET['ProductCategoryId']) ? $_GET['ProductCategoryId'] : '';
        $unitId = isset($_GET['UnitId']) ? $_GET['UnitId'] : '';
        $sizeId = isset($_GET['SizeId']) ? $_GET['SizeId'] : '';

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $productDataProvider->sort->defaultOrder = 'name ASC';

        if (isset($_POST['Submit'])) {
            $this->loadState($transfer);
            $transfer->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($transfer->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($transfer->header->date)));

            $transfer->header->cn_month = date('n', strtotime($transfer->header->date));
            $transfer->header->cn_year = date('y', strtotime($transfer->header->date));
            if ($transfer->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $transfer->header->id));
        }

        $this->render('create', array(
            'transfer' => $transfer,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'productId' => $productId,
            'productCategoryId' => $productCategoryId,
            'unitId' => $unitId,
            'sizeId' => $sizeId,
        ));
    }

    public function actionView($id) {
        $transfer = $this->loadModel($id);

        $this->render('view', array(
            'transfer' => $transfer,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $transfer = $this->loadModel($id);

        $this->render('memo', array(
            'transfer' => $transfer,
        ));
    }

    public function actionAdmin() {
        $transfer = Search::bind(new TransferHeader('search'), isset($_GET['TransferHeader']) ? $_GET['TransferHeader'] : array());

        $dataProvider = $transfer->resetScope()->search();
        $dataProvider->criteria->with = array(
            'warehouseIdFrom:resetScope',
            'warehouseIdTo:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'transfer' => $transfer,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $transfer = $this->instantiate($id);

            $this->loadState($transfer);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transfer->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transfer->subTotal));
            $subTotalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $transfer->subTotalQuantity));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'subTotalQuantity' => $subTotalQuantity,
            ));
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $transfer = $this->instantiate($id);

            $this->loadState($transfer);

            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $transfer->addDetail($id);
                }
            } else if (isset($_POST['ProductId']))
                $transfer->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'transfer' => $transfer,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $transfer = $this->instantiate($id);

            $this->loadState($transfer);

            $transfer->removeProductAt($index);

            $this->renderPartial('_detail', array(
                'transfer' => $transfer,
            ));
        }
    }

    public function actionUpdateAllProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $transfer = $this->instantiate($id);

            $this->loadState($transfer);

            $transfer->updateProducts();

            $this->renderPartial('_detail', array(
                'transfer' => $transfer,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $transfer = new Transfer(new TransferHeader(), array());
        else {
            $transferHeader = $this->loadModel($id);
            $transfer = new Transfer($transferHeader, $transferHeader->transferDetails);
        }

        return $transfer;
    }

    public function loadModel($id) {
        $model = TransferHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState(&$transfer) {
        if (isset($_POST['TransferHeader']))
            $transfer->header->attributes = $_POST['TransferHeader'];

        if (isset($_POST['TransferDetail'])) {
            foreach ($_POST['TransferDetail'] as $item) {
                $detail = new TransferDetail();
                $detail->attributes = $item;
                $transfer->details[] = $detail;
            }
        }
    }

}
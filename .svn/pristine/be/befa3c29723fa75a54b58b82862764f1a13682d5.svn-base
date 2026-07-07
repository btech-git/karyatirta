<?php

class ReceiveController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'memo'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'ajaxHtmlAddProduct'
                || $filterChain->action->id === 'ajaxHtmlRemoveProduct'
                || $filterChain->action->id === 'ajaxJsonPurchase') {
            if (!(Yii::app()->user->checkAccess('receiveCreate') || Yii::app()->user->checkAccess('receiveEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('receiveEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionPurchaseHeaderList() {
        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : '');
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeaderDataProvider = $purchaseHeader->searchByReceive();
        
        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier:resetScope'
        );

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('purchaseHeaderList', array(
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany
        ));
    }

    public function actionCreate($purchaseHeaderId) {
        $receive = $this->instantiate(null);
        $receive->header->admin_id = Yii::app()->user->id;
        $receive->header->purchase_header_id = $purchaseHeaderId;
        $receive->addDetailByPurchase($purchaseHeaderId);

        if (isset($_POST['purchase_header_id']))        //to prevent header id loss when details saving are failed, but the header is successfully saved. Example: all zero quantity details saving
            $delivery->header->sale_header_id = $_POST['sale_header_id'];

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeaderDataProvider = $purchaseHeader->searchByReceive();
        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier',
        );

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);

            $receive->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($receive->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($receive->header->date)));

            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('create', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionUpdate($id) {
        $receive = $this->instantiate($id);
//        if (isset($receive->header->purchaseInvoiceDetails[0])) {       //if used as reference, prevent update
//            Yii::app()->user->setFlash('message', 'Update Not Allowed');
//            $this->redirect(array('admin'));
//        } else {
        if (isset($_POST['purchase_header_id']))         //to prevent header id loss when details saving are failed, but the header is successfully saved. Example: all zero quantity details saving
            $delivery->header->sale_header_id = $_POST['sale_header_id'];

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $purchaseHeaderDataProvider = $purchaseHeader->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('update', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
        ));
//        }
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->loadModel($id);

            Inventory::model()->deleteAllByAttributes(array(
                'transaction_ordinal' => $model->cn_ordinal,
                'transaction_month' => $model->cn_month,
                'transaction_year' => $model->cn_year,
                'transaction_type' => 2,
            ));
                
            if ($model !== null) {
                $model->is_inactive = !$model->is_inactive;
                $model->update(array('is_inactive'));

                foreach ($model->receiveDetails as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            }
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionView($id) {
        $receive = $this->loadModel($id);

        $supplier = $receive->purchaseHeader->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $receive->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetail', array(
                    'criteria' => $criteria,
                ));

        $detailsDataProvider->criteria->with = array(
            'purchaseDetail:resetScope' => array(
                'with' => array(
                    'product:resetScope' => array(
                    ),
                )
            )
        );

        $this->render('view', array(
            'receive' => $receive,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $receive = $this->loadModel($id);
        $supplier = $receive->purchaseHeader->supplier;

        $this->render('memo', array(
            'receive' => $receive,
            'supplier' => $supplier,
        ));
    }

    public function actionAdmin() {
        $receive = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseCnOrdinal = isset($_GET['PurchaseCnOrdinal']) ? $_GET['PurchaseCnOrdinal'] : '';
        $purchaseCnMonth = isset($_GET['PurchaseCnMonth']) ? $_GET['PurchaseCnMonth'] : '';
        $purchaseCnYear = isset($_GET['PurchaseCnYear']) ? $_GET['PurchaseCnYear'] : '';

        $dataProvider = $receive->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receive, $purchase);

        $dataProvider->criteria->with = array(
            'purchaseHeader:resetScope' => array(
                'with' => array(
                    'supplier:resetScope',
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'purchaseHeaderId' => 'purchaseHeader.id',
            'supplierCompanyName' => 'supplier.company',
        );

        $dataProvider->criteria->compare('purchaseHeader.cn_ordinal', $purchaseCnOrdinal);
        $dataProvider->criteria->compare('purchaseHeader.cn_month', $purchaseCnMonth);
        $dataProvider->criteria->compare('purchaseHeader.cn_year', $purchaseCnYear);
        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }


        $this->render('admin', array(
            'receive' => $receive,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'purchaseCnOrdinal' => $purchaseCnOrdinal,
            'purchaseCnMonth' => $purchaseCnMonth,
            'purchaseCnYear' => $purchaseCnYear,
        ));
    }

    public function actionAjaxHtmlRemoveDetail($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $receive->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
                'error' => false,
            ));
        }
    }

    public function actionAjaxJsonPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['ReceiveHeader']['purchase_header_id']);

            $object = array(
                'purchase_header_code_number' => ($purchaseHeader === null) ? '' : $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT),
                'purchase_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseHeader, 'date')))),
                'supplier_company' => $purchaseHeader->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receive->subTotalQuantity));


            echo CJSON::encode(array(
                'subTotal' => $subTotal,
            ));
        }
    }

    public function actionAjaxHtmlShowPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            if (isset($_POST['ReceiveHeader']['purchase_header_id']))
                $receive->addDetailByPurchase($_POST['ReceiveHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $receive = new Receive(new ReceiveHeader(), array());
        else {
            $receiveHeader = $this->loadModel($id);
            $receive = new Receive($receiveHeader, $receiveHeader->receiveDetails);
        }

        return $receive;
    }

    public function loadModel($id) {
        $model = ReceiveHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$receive) {
        if (isset($_POST['ReceiveHeader'])) {
            $receive->header->attributes = $_POST['ReceiveHeader'];
        }

        if (isset($_POST['ReceiveDetail'])) {
            foreach ($_POST['ReceiveDetail'] as $i => $item) {
                if (isset($receive->details[$i]))
                    $receive->details[$i]->attributes = $item;
                else {
                    $detail = new ReceiveDetail();
                    $detail->attributes = $item;
                    $receive->details[] = $detail;
                }
            }
            if (count($_POST['ReceiveDetail']) < count($receive->details))
                array_splice($receive->details, $i + 1);
        }
        else
            $receive->details = array();
    }

}

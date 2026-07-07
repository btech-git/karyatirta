<?php

class PurchasePaymentController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('purchasePaymentCreate') || Yii::app()->user->checkAccess('purchasePaymentEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('purchasePaymentCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('purchasePaymentEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = PurchasePaymentHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($purchasePayment) {
        if (isset($_POST['PurchasePaymentHeader']))
            $purchasePayment->header->attributes = $_POST['PurchasePaymentHeader'];

        if (isset($_POST['PurchasePaymentDetail'])) {
            foreach ($_POST['PurchasePaymentDetail'] as $i => $item) {
                if (isset($purchasePayment->details[$i]))
                    $purchasePayment->details[$i]->attributes = $item;
                else {
                    $detail = new PurchasePaymentDetail();
                    $detail->attributes = $item;
                    $purchasePayment->details[] = $detail;
                }
            }
            if (count($_POST['PurchasePaymentDetail']) < count($purchasePayment->details))
                array_splice($purchasePayment->details, $i + 1);
        }
        else
            $purchasePayment->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $purchasePayment = new PurchasePayment(new PurchasePaymentHeader(), array());
        else {
            $purchasePaymentHeader = $this->loadModel($id);
            $purchasePayment = new PurchasePayment($purchasePaymentHeader, $purchasePaymentHeader->purchasePaymentDetails);
        }

        return $purchasePayment;
    }

    public function actionPurchaseInvoiceHeaderList() {
        $purchaseInvoiceHeader = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : '');
        $purchaseInvoiceHeaderDataProvider = $purchaseInvoiceHeader->search();
        $purchaseInvoiceHeaderDataProvider->criteria->addCondition(
            't.id NOT IN (
                SELECT purchase_invoice_header_id
                FROM tblkt_purchase_payment_header
			)
            AND t.is_inactive = 0'
        );

        $purchaseInvoiceHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('purchaseInvoiceHeaderList', array(
            'purchaseInvoiceHeader' => $purchaseInvoiceHeader,
            'purchaseInvoiceHeaderDataProvider' => $purchaseInvoiceHeaderDataProvider,
        ));
    }

    public function actionCreate() {
        $purchasePayment = $this->instantiate(null);

        $purchasePayment->header->admin_id =  Yii::app()->user->id;

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();
        $supplierDataProvider->sort->defaultOrder = 't.company';

        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $supplierId = isset($_GET['PurchasePaymentHeader']['supplier_id']) ? $_GET['PurchasePaymentHeader']['supplier_id'] : '';

        $purchaseInvoiceDataProvider = $purchaseInvoice->searchByPurchasePayment();
        $purchaseInvoiceDataProvider->pagination->pageSize = 20;

        if (!empty($supplierId)) {
            $purchaseInvoiceDataProvider->criteria->addCondition("t.supplier_id = :supplier_id");
            $purchaseInvoiceDataProvider->criteria->params[':supplier_id'] = $supplierId;
        }

        if (isset($_POST['Submit'])) {
            $this->loadState($purchasePayment);
            $purchasePayment->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchasePayment->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchasePayment->header->date)));
            $purchasePayment->header->date_created = date('Y-m-d');
            
            if ($purchasePayment->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $purchasePayment->header->id));
        }

        $this->render('create', array(
            'purchasePayment' => $purchasePayment,
            'purchaseInvoice' => $purchaseInvoice,
            'supplier' => $supplier,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionView($id) {
        $purchasePayment = $this->loadModel($id);
        $supplier = $purchasePayment->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_payment_header_id', $purchasePayment->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('PurchasePaymentDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($purchasePayment->purchasePaymentDetails),
            ),
        ));

        $this->render('view', array(
            'purchasePayment' => $purchasePayment,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $purchasePayment = $this->loadModel($id);

        $this->render('memo', array(
            'purchasePayment' => $purchasePayment,
        ));
    }

    public function actionAdmin() {
        $purchasePayment = Search::bind(new PurchasePaymentHeader('search'), isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : array());

        $supplierCompany = (isset($_GET['SupplierCompany'])) ? $_GET['SupplierCompany'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchasePayment->search();

        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        //supplier name filter
        if (!empty($supplierCompany))
            $dataProvider->criteria->compare('supplier.company', $supplierCompany, TRUE);
        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        //filter by date
//        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
//        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
//
//        if ($startDate != '' || $endDate != '') {
//            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
//            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;
//
//            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
//        }

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'supplierCompanyName' => 'supplier.company'
        );

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'purchasePayment' => $purchasePayment,
            'dataProvider' => $dataProvider,
//            'startDate' => $startDate,
//            'endDate' => $endDate,
            'supplierCompany' => $supplierCompany,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $purchasePayment = $this->instantiate($id);

        $details = array();
        foreach ($purchasePayment->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchasePayment->details = $details;

        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $purchaseInvoiceDataProvider = $purchaseInvoice->searchByPurchasePayment();
        $purchaseInvoiceDataProvider->criteria->addCondition("t.supplier_id = :supplier_id");
        $purchaseInvoiceDataProvider->criteria->params[':supplier_id'] = $purchasePayment->header->supplier_id;

        if (isset($_POST['Submit'])) {

            $this->loadState($purchasePayment);
//            $purchasePayment->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchasePayment->header->date));
//            $purchasePayment->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchasePayment->header->date));

            if ($purchasePayment->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $purchasePayment->header->id));
        }

        $this->render('update', array(
            'purchasePayment' => $purchasePayment,
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->delete(Yii::app()->db))
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);

            $this->loadState($purchasePayment);

            $purchasePaymentSupplier = $purchasePayment->header->supplier(array('scopes' => 'resetScope'));

            $object = array(
                'supplier_id' => $purchasePaymentSupplier->company,
                'supplier_name' => $purchasePaymentSupplier->name,
                'supplier_address' => $purchasePaymentSupplier->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            $amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment->details[$index], 'amount')));
            $totalPayment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPayment')));

            echo CJSON::encode(array(
                'amount' => $amount,
                'totalPayment' => $totalPayment,
            ));
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            if (isset($_POST['PurchasePaymentHeader']['supplier_id']))
                $purchasePayment->resetDetail($_POST['PurchasePaymentHeader']['supplier_id']);

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

    public function actionAjaxHtmlAddPurchaseInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);
            
            if (isset($_POST['PurchaseInvoiceId'])) {
                $purchasePayment->addDetail($_POST['PurchaseInvoiceId']);
            }

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            if (isset($_POST['selectedIds'])) {
                $invoices = array();
                $invoices = $_POST['selectedIds'];

                foreach ($invoices as $id) {
                    $purchasePayment->addDetail($id);
                }
            }

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchasePayment = $this->instantiate($id);
            $this->loadState($purchasePayment);

            array_splice($purchasePayment->details, $index, 1);

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

}

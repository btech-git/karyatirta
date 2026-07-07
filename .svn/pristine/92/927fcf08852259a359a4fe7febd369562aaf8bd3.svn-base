<?php

class SaleChequeController extends Controller {

    public function filters() {
        return array(
            //'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleChequeCreate') || Yii::app()->user->checkAccess('saleChequeEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('saleChequeCreate')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('saleChequeEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionPurchaseInvoiceHeaderList() {
        $purchaseInvoiceHeader = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : '');
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $purchaseInvoiceHeaderDataProvider = $purchaseInvoiceHeader->search();
        $purchaseInvoiceHeaderDataProvider->criteria->with = array(
            'supplier:resetScope'
        );

        $purchaseInvoiceHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseInvoiceHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        
        $purchaseInvoiceHeaderDataProvider->criteria->order = 't.date DESC';

        $this->render('purchaseInvoiceHeaderList', array(
            'purchaseInvoiceHeader' => $purchaseInvoiceHeader,
            'purchaseInvoiceHeaderDataProvider' => $purchaseInvoiceHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionCreate($purchaseInvoiceHeaderId) {
        $saleCheque = $this->instantiate(null);
        $saleCheque->header->admin_id = Yii::app()->user->id;
        $saleCheque->header->date_approval = null;
        $saleCheque->header->purchase_invoice_header_id = $purchaseInvoiceHeaderId;

        $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->findByPk($purchaseInvoiceHeaderId);
        
        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();
        
        if (isset($_POST['Submit'])) {
            $this->loadState($saleCheque);
            $saleCheque->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleCheque->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleCheque->header->date)));

            if ($saleCheque->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleCheque->header->id));
        }

        $this->render('create', array(
            'saleCheque' => $saleCheque,
            'supplier' => $supplier,
            'supplierDataProvider' => $supplierDataProvider,
            'purchaseInvoiceHeader' => $purchaseInvoiceHeader,
        ));
    }
    
    public function actionView($id) {
        $saleCheque = $this->loadModel($id);

        if (isset($_POST['Submit']) && (int)$saleCheque->admin_id_approval == null) {
            $saleCheque->admin_id_approval = Yii::app()->user->id;
            $saleCheque->date_approval = date('Y-m-d');
            
            if ($saleCheque->save(true, array('admin_id_approval', 'date_approval')))
                Yii::app()->user->setFlash('confirm', 'Your Cek/Giro has been confirmed!!!');
            else
                Yii::app()->user->setFlash('confirm', 'Cek/Giro failed to confirmed!!!');

            $this->refresh();
        }

        $this->render('view', array(
            'saleCheque' => $saleCheque,
        ));
    }
    
    public function actionUpdate($id) {
        $saleCheque = $this->instantiate($id);

        $saleCheque->header->admin_id = Yii::app()->user->id;

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

       
        if (isset($_POST['Submit'])){

            $this->loadState($saleCheque);
            $saleCheque->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($saleCheque->header->date));
            $saleCheque->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleCheque->header->date));
            
            if ($saleCheque->save(Yii::app()->db)) {
                    $this->redirect(array('view', 'id' => $saleCheque->header->id));
            }
        }

        $this->render('update', array(
            'saleCheque' => $saleCheque,
            'supplier' => $supplier,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->header->saleChequeReturnHeaders != NULL) {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            } else {
                $model->header->is_inactive = ActiveRecord::INACTIVE;
                $model->header->update(array('is_inactive'));
            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
    
    public function actionAdmin() {
        $saleCheque = Search::bind(new SaleCheque('search'), isset($_GET['SaleCheque']) ? $_GET['SaleCheque'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleCheque->resetScope()->search();
        $dataProvider->criteria->with = array(
            'purchaseInvoiceHeader:resetScope' => array(
                'with' => array(
                    'supplier:resetScope',
                ),
            ),
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $supplierCompany = (isset($_GET['SaleCheque']['supplierCompany'])) ? $_GET['SaleCheque']['supplierCompany'] : '';
        if (!empty($supplierCompany)) {
            $dataProvider->criteria->with = array('supplier:resetScope');
            $dataProvider->criteria->compare('supplier.id', $supplierCompany);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleCheque' => $saleCheque,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }
    
    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $supplierId = (isset($_POST['SaleCheque']['supplier_id'])) ? $_POST['SaleCheque']['supplier_id'] : '';

            $supplier = Supplier::model()->findByPk($supplierId);

            $object = array(
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
            );
            echo CJSON::encode($object);
        }
    }
    
    public function loadModel($id) {
        $model = SaleCheque::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($saleCheque) {
        if (isset($_POST['SaleCheque']))
            $saleCheque->header->attributes = $_POST['SaleCheque'];
    }

    public function instantiate($id) {
        if (empty($id)){
            $saleCheque = new SaleChequeTransaction(new SaleCheque(), array());
        }
           else {
            $saleChequeHeader = $this->loadModel($id);
            $saleCheque = new SaleChequeTransaction($saleChequeHeader, $saleChequeHeader);
        }

        return $saleCheque;
    }
}

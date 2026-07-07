<?php

class SaleDownpaymentController extends Controller {

    public function filters() {
        return array(
            //'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleDownpaymentCreate') || Yii::app()->user->checkAccess('saleDownpaymentEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('saleDownpaymentCreate')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('saleDownpaymentEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $saleDownpayment = $this->instantiate(null);
        $saleDownpayment->header->admin_id = Yii::app()->user->id;
        $saleDownpayment->header->is_tax = 1;

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        
        if (isset($_POST['Submit'])) {
            $this->loadState($saleDownpayment);
            $saleDownpayment->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleDownpayment->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleDownpayment->header->date)));

            if ($saleDownpayment->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleDownpayment->header->id));
        }

        $this->render('create', array(
            'saleDownpayment' => $saleDownpayment,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }
    
    public function actionView($id) {
        $saleDownpayment = $this->loadModel($id);

        $this->render('view', array(
            'saleDownpayment' => $saleDownpayment,
        ));
    }
    
    public function actionUpdate($id) {
        $saleDownpayment = $this->instantiate($id);
        $saleDownpayment->header->admin_id = Yii::app()->user->id;

        if (isset($_POST['Submit'])) {

            $this->loadState($saleDownpayment);
            
            if ($saleDownpayment->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleDownpayment->header->id));
        }

        $this->render('update', array(
            'saleDownpayment' => $saleDownpayment,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $saleDownpayment = $this->loadModel($id);

        $this->render('memo', array(
            'saleDownpayment' => $saleDownpayment,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            $model->header->is_inactive = ActiveRecord::INACTIVE;
            $model->header->update(array('is_inactive'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
    
    public function actionAdmin() {
        $saleDownpayment = Search::bind(new SaleDownpayment('search'), isset($_GET['SaleDownpayment']) ? $_GET['SaleDownpayment'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleDownpayment->resetScope()->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleDownpayment' => $saleDownpayment,
            'dataProvider' => $dataProvider,
        ));
    }
    
    public function actionAdminExcel() {
        $saleDownpayment = Search::bind(new SaleDownpayment('search'), isset($_GET['SaleDownpayment']) ? $_GET['SaleDownpayment'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleDownpayment->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $arr = array();
        if (isset($_GET['SaveExcel'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleDownpayment = $this->loadModel($id);
                    array_push($arr, $saleDownpayment->attributes);
                }
            }
        }

        if ($arr) {
            if (isset($_GET['SaveExcel']))
                $this->saveToExcelAdmin($arr);
        }

        $this->render('adminExcel', array(
            'saleDownpayment' => $saleDownpayment,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleDownpayment']['customer_id'])) ? $_POST['SaleDownpayment']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
            );
            echo CJSON::encode($object);
        }
    }
    
    public function loadModel($id) {
        $model = SaleDownpayment::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($saleDownpayment) {
        if (isset($_POST['SaleDownpayment']))
            $saleDownpayment->header->attributes = $_POST['SaleDownpayment'];
    }

    public function instantiate($id) {
        if (empty($id)){
            $saleDownpayment = new SaleDownpaymentTransaction(new SaleDownpayment());
        }
           else {
            $saleDownpaymentHeader = $this->loadModel($id);
            $saleDownpayment = new SaleDownpaymentTransaction($saleDownpaymentHeader);
        }

        return $saleDownpayment;
    }
    
    protected function saveToExcelAdmin($arr_category) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Karya Tirta Perkasa');
        $documentProperties->setTitle('Faktur Pajak Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Pajak');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);
        $worksheet->getColumnDimension('K')->setAutoSize(true);
        $worksheet->getColumnDimension('L')->setAutoSize(true);
        $worksheet->getColumnDimension('M')->setAutoSize(true);
        $worksheet->getColumnDimension('N')->setAutoSize(true);
        $worksheet->getColumnDimension('P')->setAutoSize(true);
        $worksheet->getColumnDimension('Q')->setAutoSize(true);
        $worksheet->getColumnDimension('R')->setAutoSize(true);
        $worksheet->getColumnDimension('S')->setAutoSize(true);

        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:S3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'FK');
        $worksheet->setCellValue('B1', 'KD_JENIS_TRANSAKSI');
        $worksheet->setCellValue('C1', 'FG_PENGGANTI');
        $worksheet->setCellValue('D1', 'NOMOR_FAKTUR');
        $worksheet->setCellValue('E1', 'MASA_PAJAK');
        $worksheet->setCellValue('F1', 'TAHUN PAJAK');
        $worksheet->setCellValue('G1', 'TANGGAL_FAKTUR');
        $worksheet->setCellValue('H1', 'NPWP');
        $worksheet->setCellValue('I1', 'NAMA');
        $worksheet->setCellValue('J1', 'ALAMAT_LENGKAP');
        $worksheet->setCellValue('K1', 'JUMLAH_DPP');
        $worksheet->setCellValue('L1', 'JUMLAH_PPN');
        $worksheet->setCellValue('M1', 'JUMLAH PPNBM');
        $worksheet->setCellValue('N1', 'ID_KETERANGAN_TAMBAHAN');
        $worksheet->setCellValue('O1', 'FG_UANG_MUKA');
        $worksheet->setCellValue('P1', 'UANG_MUKA_DPP');
        $worksheet->setCellValue('Q1', 'UANG_MUKA_PPN');
        $worksheet->setCellValue('R1', 'UANG_MUKA_PPNBM');
        $worksheet->setCellValue('S1', 'REFERENSI');

        $worksheet->setCellValue('A2', 'LT');
        $worksheet->setCellValue('B2', 'NPWP');
        $worksheet->setCellValue('C2', 'NAMA');
        $worksheet->setCellValue('D2', 'JALAN');
        $worksheet->setCellValue('E2', 'BLOK');
        $worksheet->setCellValue('F2', 'NOMOR');
        $worksheet->setCellValue('G2', 'RT');
        $worksheet->setCellValue('H2', 'RW');
        $worksheet->setCellValue('I2', 'KECAMATAN');
        $worksheet->setCellValue('J2', 'KELURAHAN');
        $worksheet->setCellValue('K2', 'KABUPATEN');
        $worksheet->setCellValue('L2', 'PROPINSI');
        $worksheet->setCellValue('M2', 'KODE_POS');
        $worksheet->setCellValue('N2', 'NOMOR_TELEPON');

        $worksheet->setCellValue('A3', 'OF');
        $worksheet->setCellValue('B3', 'KODE_OBJEK');
        $worksheet->setCellValue('C3', 'NAMA');
        $worksheet->setCellValue('D3', 'HARGA_SATUAN');
        $worksheet->setCellValue('E3', 'JUMLAH_BARANG');
        $worksheet->setCellValue('F3', 'HARGA_TOTAL');
        $worksheet->setCellValue('G3', 'DISKON');
        $worksheet->setCellValue('H3', 'DPP');
        $worksheet->setCellValue('I3', 'PPN');
        $worksheet->setCellValue('J3', 'TARIF_PPNBM');
        $worksheet->setCellValue('K3', 'PPNBM');

        $counter = 4;
        foreach ($arr_category as $i => $header) {
            $saleDownpayment = SaleDownpayment::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceOrdinal = sprintf('%05d', $saleDownpayment->cn_ordinal);
            $invoiceNumber = str_replace('.', '', $saleDownpayment->tax_invoice_constant . $invoiceOrdinal);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($saleDownpayment['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($saleDownpayment['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($saleDownpayment['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($saleDownpayment, 'customer.tax_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($saleDownpayment, 'customer.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($saleDownpayment, 'customer.address')));
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'amount'))));
            $worksheet->setCellValue("L{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'calculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", '0');

            $counter++;

            $worksheet->setCellValue("A{$counter}", 'OF');
            $worksheet->setCellValue("B{$counter}", CHtml::value($saleDownpayment, '0000'));

            $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
            $worksheet->setCellValue("C{$counter}", CHtml::value($saleDownpayment, 'Uang Muka'));

            $worksheet->setCellValue("D{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'amount'))));
            $worksheet->setCellValue("E{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, '1'))));
            $worksheet->setCellValue("F{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'amount'))));
            $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("G{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, '0'))));
            $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'amount'))));
            $worksheet->setCellValue("I{$counter}", floor(CHtml::encode(CHtml::value($saleDownpayment, 'calculatedTax'))));
            $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
            $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

            $counter++;
        }

        header('Content-Disposition: attachment;filename="Faktur Pajak DP.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}

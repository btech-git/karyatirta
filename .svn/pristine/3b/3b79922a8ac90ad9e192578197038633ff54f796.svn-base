<?php

class PurchaseInvoiceController extends Controller {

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
        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPagePopUp = (isset($_GET['Product_page'])) ? $_GET['Product_page'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $status = (isset($_GET['Status'])) ? $_GET['Status'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_POST['PurchaseInvoice']['supplier_id'])) ? $_POST['PurchaseInvoice']['supplier_id'] : '';

        $purchaseInvoiceSummary = new PurchaseInvoiceSummary($purchaseInvoice->search());
        $purchaseInvoiceSummary->setupLoading();
        $purchaseInvoiceSummary->setupPaging($pageSize, $currentPage);
        $purchaseInvoiceSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierId' => $supplierId,
        );
        $purchaseInvoiceSummary->setupFilter($filters);

        if (isset($_GET['SaveExcel']))
            $this->saveToExcel($purchaseInvoiceSummary, $purchaseInvoiceSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));

        $this->render('summary', array(
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceSummary' => $purchaseInvoiceSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
//            'productDataProvider' => $productDataProvider,
        ));
    }

    protected function saveToExcel($purchaseInvoiceSummary, $dataProvider, array $options = array()) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Karya Tirta Perkasa');
        $documentProperties->setTitle('Laporan Pembelian (Detail)');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Pembelian (Detail)');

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

        $worksheet->mergeCells('A1:K1');
        $worksheet->mergeCells('A2:K2');
        $worksheet->mergeCells('A3:K3');

        $worksheet->getStyle('A1:K5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:K5')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', 'Laporan Pembelian (Detail)');
        $worksheet->setCellValue('A2', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:K5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Faktur #');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'Supplier');
        $worksheet->setCellValue('D5', 'Catatan');
        $worksheet->setCellValue('E5', 'Nama Barang');
        $worksheet->setCellValue('F5', 'Size');
        $worksheet->setCellValue('G5', 'Quantity');
        $worksheet->setCellValue('H5', 'Satuan');
        $worksheet->setCellValue('I5', 'Harga Satuan');
        $worksheet->setCellValue('J5', 'Disc (%)');
        $worksheet->setCellValue('K5', 'Total');

        $worksheet->getStyle('A5:K5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 6;

        $totalQuantity = 0;
        $totalPrice = 0;
        
        foreach ($dataProvider->data as $header) {
            foreach ($header->purchaseInvoiceDetails as $detail) {
                $quantity = CHtml::value($detail, 'quantity');
                $total = CHtml::value($detail, 'total');
                
                $worksheet->getStyle("A{$counter}:F{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                $worksheet->getStyle("G{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

                $worksheet->setCellValue("A{$counter}", CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)));
                $worksheet->setCellValue("B{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                $worksheet->setCellValue("C{$counter}", CHtml::encode(CHtml::value($header, 'supplier.company')));
                $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'reference')));
                $worksheet->setCellValue("E{$counter}", CHtml::value($detail, 'receiveDetail.purchaseDetail.product.name'));
                $worksheet->setCellValue("F{$counter}", CHtml::value($detail, 'receiveDetail.purchaseDetail.product.size'));
                $worksheet->setCellValue("G{$counter}", CHtml::encode($quantity));
                $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.unit.name')));
                $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'unit_price')));
                $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($detail, 'discount')));
                $worksheet->setCellValue("K{$counter}", CHtml::encode($total));

                $totalQuantity += $quantity; 
                $totalPrice += $total;

                $counter++;
            }
        }

        $worksheet->getStyle("E{$counter}:K{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $worksheet->getStyle("E{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->getStyle("E{$counter}:K{$counter}")->getFont()->setBold(true);
        $worksheet->setCellValue("F{$counter}", 'Total');
        $worksheet->setCellValue("G{$counter}", $totalQuantity);
        $worksheet->setCellValue("K{$counter}", $totalPrice);
        $counter++;

        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Penjualan (Detail).xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}


<?php

class SaleOrderByItemController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceReport')))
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
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $productBrandId = (isset($_GET['ProductBrandId'])) ? $_GET['ProductBrandId'] : '';        
        $productSize = (isset($_GET['ProductSize'])) ? $_GET['ProductSize'] : '';        
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';

        $saleOrderByItemSummary = new SaleOrderByItemSummary($product->search());
        $saleOrderByItemSummary->setupLoading();
        $saleOrderByItemSummary->setupPaging($pageSize, $currentPage);
        $saleOrderByItemSummary->setupSorting();
        $filters = array(
            'productName' => $productName,
            'productSize' => $productSize,
            'productBrandId' => $productBrandId,
            'productCategoryId' =>$productCategoryId,                
            'startDate' => $startDate,
            'endDate' => $endDate,
        );

        $saleOrderByItemSummary->setupFilter($filters);

        if (isset($_GET['SaveExcel']))
            $this->saveToExcel($saleOrderByItemSummary, $saleOrderByItemSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));

        $this->render('summary', array(
            'productName' => $productName,
            'productSize' => $productSize,
            'productBrandId' => $productBrandId,
            'productCategoryId' =>$productCategoryId, 
            'product' => $product,
            'saleOrderByItemSummary' => $saleOrderByItemSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }
    
    protected function saveToExcel($saleOrderByItemSummary, $dataProvider, array $options = array()) {
        $startDate = (empty($options['startDate'])) ? date('Y-m-d') : $options['startDate'];
        $endDate = (empty($options['endDate'])) ? date('Y-m-d') : $options['endDate'];
        
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Karya Tirta Perkasa');
        $documentProperties->setTitle('Laporan Penjualan Barang Berdasarkan Produk');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Penjualan Berdasarkan Produk');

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

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');

        $worksheet->getStyle('A1:L6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L6')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', '');
        $worksheet->setCellValue('A2', 'Laporan Penjualan Barang Berdasarkan Produk');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:L5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Nama Barang');
        $worksheet->setCellValue('B5', 'Ukuran');
        $worksheet->setCellValue('C5', 'Brand');
        $worksheet->setCellValue('D5', 'Kategori');
        $worksheet->setCellValue('E5', 'Faktur #');
        $worksheet->setCellValue('F5', 'Tanggal');
        $worksheet->setCellValue('G5', 'Quantity');
        $worksheet->setCellValue('H5', 'Harga');
        $worksheet->setCellValue('I5', 'Disc (%)');
        $worksheet->setCellValue('J5', 'PPn');
        $worksheet->setCellValue('K5', 'Total');
        $worksheet->setCellValue('L5', 'Pelanggan');

        $worksheet->getStyle('A6:L6')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 7;
        $totalQuantitySummary = 0.00;
        $totalSalesSummary = 0.00;
        foreach ($dataProvider->data as $header) {
            $worksheet->getStyle("A{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

            $totalQuantitySales = 0;
            $grandTotalSales = 0.00;
            foreach ($header->saleOrderDetails as $detail) {
                $saleHeader = $detail->saleOrderHeader(array('with' => 'customer:resetScope'));

//                if ($detail->saleOrderHeader !== null
//                    && $detail->saleOrderHeader->date >= $startDate
//                    && $detail->saleOrderHeader->date <= $endDate
//                ):
                    $quantity = CHtml::value($detail, 'quantity');
                    $totalSales = CHtml::value($detail, 'reportTotalAfterTax');
                    
                    $worksheet->setCellValue("A{$counter}", CHtml::value($header, 'name'));
                    $worksheet->setCellValue("B{$counter}", CHtml::value($header, 'size'));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(CHtml::value($header, 'brand.name')));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'productCategory.name')));
                    $worksheet->setCellValue("E{$counter}", ($detail->saleOrderHeader != NULL) ? CHtml::encode($saleHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)) : 'No Sale Header');
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleHeader, 'date')))));
                    $worksheet->getStyle("G{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                    $worksheet->setCellValue("G{$counter}", CHtml::encode($quantity));
                    $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'unit_price')));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'discount')));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($detail, 'ppn')));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode($totalSales));
                    $worksheet->setCellValue("L{$counter}", CHtml::encode(CHtml::value($saleHeader, 'customer.company')));

                    $totalQuantitySales += $quantity;
                    $grandTotalSales += $totalSales;

                    $counter++;
//                endif;
            }

            $totalQuantitySummary += $totalQuantitySales;
            $totalSalesSummary +=$grandTotalSales;
        }
        
        $worksheet->getStyle("G{$counter}:K{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $worksheet->getStyle("A{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->getStyle("A{$counter}:K{$counter}")->getFont()->setBold(true);
        $worksheet->mergeCells("A{$counter}:F{$counter}");
        $worksheet->setCellValue("A{$counter}", 'Total Summary');
        $worksheet->setCellValue("G{$counter}", CHtml::encode($totalQuantitySummary));
        $worksheet->setCellValue("K{$counter}", CHtml::encode($totalSalesSummary));
        
        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Penjualan Per Item.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}


<?php
$this->pageTitle = Yii::app()->name . ' - Report';
$this->breadcrumbs = array(
    'Karya Tirta',
);
?>

<h1>Modul Report</h1>

<div class="form">
    <?php if (Yii::app()->user->checkAccess('purchaseInvoiceReport')): ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembelian (Summary)', array('/report/purchaseInvoiceSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembelian (Detail)', array('/report/purchaseInvoice/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembelian By Supplier', array('/report/purchaseInvoiceBySupplier/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembelian By Item', array('/report/purchaseByItem/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php if (
		Yii::app()->user->checkAccess('saleInvoiceReport') ||
		Yii::app()->user->checkAccess('saleIndentReport') 
    ): ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('saleInvoiceReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan (Summary)', array('/report/saleOrderSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan (Detail)', array('/report/saleOrder/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan By Customer', array('/report/saleOrderByCustomer/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan By Item', array('/report/saleOrderByItem/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleIndentReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan Indent(Summary)', array('/report/saleIndentSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan Indent(Detail)', array('/report/saleIndent/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php if (Yii::app()->user->checkAccess('stockCheckReport')): ?>
        <fieldset>
            <legend>Gudang</legend>
            <ul id="accounting-ul" style="display: table-cell">
                <li><?php echo CHtml::link('Stock Check', array('/report/stockCheckOnly/summary')); ?><br/><br/></li>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php if (Yii::app()->user->checkAccess('depositReport') ||
            Yii::app()->user->checkAccess('expenseReport') ||
            Yii::app()->user->checkAccess('journalVoucherReport') ||
            Yii::app()->user->checkAccess('purchasePaymentReport') ||
            Yii::app()->user->checkAccess('salePaymentReport') ||
            Yii::app()->user->checkAccess('accounting')
    ): ?>
        <fieldset>
            <legend>Keuangan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchasePaymentReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Summary)', array('/report/purchasePaymentSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Detail)', array('/report/purchasePayment/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Sale Cheque (Summary)', array('/report/saleChequeSummary/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Summary)', array('/report/salePaymentSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Detail)', array('/report/salePayment/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('expenseReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/report/expense/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/report/deposit/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('journalVoucherReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Jurnal Umum', array('/report/journalVoucher/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('accounting')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan Detail', array('/report/creditSale/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan Summary', array('/report/creditSaleSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan Per Tanggal', array('/report/creditSaleByDate/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian Detail', array('/report/payablePurchase/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian Summary', array('/report/payablePurchaseSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian Per Tanggal', array('/report/payablePurchaseByDate/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Balance Sheet', array('/report/balanceSheet/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Laba / Rugi', array('/report/profitLoss/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Buku Besar', array('/report/generalLedger/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
</div>

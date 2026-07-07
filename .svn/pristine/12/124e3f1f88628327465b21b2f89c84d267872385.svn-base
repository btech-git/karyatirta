<?php
$this->pageTitle = Yii::app()->name . ' - Management';
$this->breadcrumbs = array(
    'Karya Tirta',
);
?>

<h1>Modul Management</h1>

<div class="form">

    <?php if (Yii::app()->user->checkAccess('purchaseEdit') ||
        Yii::app()->user->checkAccess('receiveEdit')):
    ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Pembelian', array('/transaction/purchase/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('receiveEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Pembelian', array('/transaction/receive/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    
    <?php if (Yii::app()->user->checkAccess('deliveryEdit')): ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('deliveryEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Penjualan (SO)', array('/transaction/saleOrder/admin')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Penjualan Indent', array('/transaction/saleIndent/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

    <?php if (Yii::app()->user->checkAccess('transferCreate') ||
        Yii::app()->user->checkAccess('adjustmentCreate')):
    ?>
        <fieldset>
            <legend>Gudang</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('transferCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Transfer Stok', array('/transaction/transfer/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('adjustmentCreate')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penyesuaian Stok', array('/transaction/adjustment/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

    <?php if (Yii::app()->user->checkAccess('purchaseInvoiceEdit') ||
        Yii::app()->user->checkAccess('purchasePaymentEdit') ||
        Yii::app()->user->checkAccess('purchaseReceiptEdit') ||
        Yii::app()->user->checkAccess('saleInvoiceEdit') ||
        Yii::app()->user->checkAccess('salePaymentEdit') ||
        Yii::app()->user->checkAccess('saleReceiptEdit')
    ): ?>
        <fieldset>
            <legend>Accounting</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Faktur Pembelian', array('/accounting/purchaseInvoice/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleInvoiceEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Faktur Pajak', array('/transaction/saleOrder/adminExcel')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
				
                <?php if (Yii::app()->user->checkAccess('purchasePaymentEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian', array('/accounting/purchasePayment/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan', array('/accounting/salePayment/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />    
                <?php //if (Yii::app()->user->checkAccess('salechequeEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Sale Cheque', array('/accounting/saleCheque/admin')); ?></li>
                <?php //endif; ?>    
                <br class="clear" /><br class="clear" />
                
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php if (Yii::app()->user->checkAccess('depositEdit') ||
        Yii::app()->user->checkAccess('expenseEdit')
    ): ?>
        <fieldset>
            <legend>Kas / Bank</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('expenseEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('journalVoucherEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Jurnal Umum', array('/accounting/journalVoucher/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
</div>

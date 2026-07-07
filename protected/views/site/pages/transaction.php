<?php
$this->pageTitle = Yii::app()->name . ' - Transaction';
$this->breadcrumbs = array(
    'Karya Tirta',
);
?>

<h1>Modul Transaction</h1>

<div class="form">
    <?php if (Yii::app()->user->checkAccess('purchaseCreate') ||
        Yii::app()->user->checkAccess('receiveCreate')): 
    ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
            <?php if (Yii::app()->user->checkAccess('purchaseCreate')): ?>                 
                <li style="width: 50%"><?php echo CHtml::link('Order Pembelian (PO)', array('/transaction/purchase/create')); ?></li>
                <br class="clear" />
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('receiveCreate')): ?>                
                <li style="width: 50%"><?php echo CHtml::link('Penerimaan Barang', array('/transaction/receive/purchaseHeaderList')); ?></li>
                <br class="clear" />
            <?php endif; ?>    
            </ul>
        </fieldset>
    <?php endif; ?>
    
    <?php if (Yii::app()->user->checkAccess('saleInvoiceCreate') ||
        Yii::app()->user->checkAccess('deliveryCreate') ||    
        Yii::app()->user->checkAccess('saleIndentCreate')): 
    ?>    
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
            <?php if (Yii::app()->user->checkAccess('saleInvoiceCreate')): ?>                    
                <li style="width: 50%"><?php echo CHtml::link('Order Penjualan (SO)', array('/transaction/saleOrder/create')); ?></li>
                <br class="clear" />                    
                <li style="width: 50%"><?php echo CHtml::link('DP Penjualan', array('/accounting/saleDownpayment/create')); ?></li>
                <br class="clear" />
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('deliveryCreate')): ?>        
                <li style="width: 50%"><?php echo CHtml::link('Surat Jalan (Sementara)', array('/transaction/delivery/saleOrderHeaderList')); ?></li>
                <br class="clear" />
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('saleIndentCreate')): ?>        
                <li style="width: 50%"><?php echo CHtml::link('Penjualan Indent', array('/transaction/saleIndent/create')); ?></li>
                <br class="clear" />            
            <?php endif; ?>    
            </ul>
        </fieldset>
    <?php endif; ?>
    
    <?php if (Yii::app()->user->checkAccess('adjustmentCreate') ||
        Yii::app()->user->checkAccess('transferCreate')): 
    ?>    
        <fieldset>
            <legend>Stok</legend>
            <ul id="accounting-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('adjustmentCreate')): ?>                    
                <li><?php echo CHtml::link('Penyesuaian Stok', array('/transaction/adjustment/create')); ?><br/><br/></li>
            <?php endif; ?>    
            <?php if (Yii::app()->user->checkAccess('transferCreate')): ?>                    
                <li><?php echo CHtml::link('Transfer Stok', array('/transaction/transfer/create')); ?><br/><br/></li>
            <?php endif; ?>    
            </ul>
        </fieldset>
    <?php endif; ?>

</div>

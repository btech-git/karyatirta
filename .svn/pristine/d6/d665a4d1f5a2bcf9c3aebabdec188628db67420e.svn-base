
<?php
$this->breadcrumbs = array(
    'Receive' => array('purchaseHeaderList'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $receive,
        'attributes' => array(
            array(
                'label' => 'Penerimaan #',
                'value' => $receive->getCodeNumber(ReceiveHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $receive->date),
            ),
            array(
                'label' => 'Gudang',
                'value' => CHtml::encode(CHtml::value($receive, 'warehouse.name')),
            ),
            array(
                'label' => 'PO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($receive->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT)), array('/transaction/purchase/view', 'id' => $receive->purchase_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal PO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($receive, 'purchaseHeader.date'))),
            ),
            array(
                'label' => 'Supplier',
                'value' => $supplier->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($receive, 'note')),
            ),
        ),
    ));
    ?>

    <?php 
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'purchaseDetail.product.name: Nama Barang',
            'purchaseDetail.product.size: Ukuran',
            array(
                'header' => 'Jumlah Order',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseDetail.quantity")), 0)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Belum Terima',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseQuantityRemaining")))',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Quantity Terima',
                'value' => 'number_format($data->quantity, 0)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
//			array(
//				'header'=>'Jumlah Terima /Hari Ini',
//				'value'=>'number_format($data->purchaseDetail->totalQuantityReceived, 0)',
//				'htmlOptions'=>array(
//					'style'=>'text-align: right',
//				),
//			),		
            'purchaseDetail.product.unit.name: Satuan',
        ),
    ));
    ?>
    <table>
        <tr style="background-color: skyblue">
            <td style="text-align: right; width: 72%; font-weight: bold">Sub Total:</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($receive, 'subTotalQuantity')))); ?>
            </td>
             <td style="text-align: right; width: 9%; font-weight: bold"></td>
        </tr>
    </table>
    <br />
<!--    <div>
        <h2>List Invoice</h2>
        <table>
            <tr style="background-color: skyblue">
                <th style="text-align: center; width: 20%">Purchase Invoice #</th>
                <th style="text-align: center; width: 20%">Tanggal</th>
                <th style="text-align: center; width: 20%">Grand Total</th>
                <th style="text-align: center">Catatan</th>
            </tr>

            <?php //foreach ($receive->purchaseInvoiceDetails as $purchaseInvoiceDetail): ?>
                <tr>
                    <td><?php //echo CHtml::link($purchaseInvoiceDetail->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT), array('/accounting/purchaseInvoice/view', 'id' => $purchaseInvoiceDetail->purchaseInvoiceHeader->id)); ?>
                    </td>
                    <td style="text-align: center"><?php //echo Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.date')); ?></td>
                    <td style="text-align: right"><?php //echo Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receive, 'grandTotal')); ?></td>
                    <td><?php //echo CHtml::encode(CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.note')); ?>
                </tr>

            <?php //endforeach; ?>
        </table>
    </div>-->

    <br />
    <div id="link">
        <?php echo CHtml::link('Create', array('purchaseHeaderList')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
        <?php //echo CHtml::link('Print', array('memo', 'id'=>$receive->id), array('target'=>'_blank'));  ?>
    </div>
</div>


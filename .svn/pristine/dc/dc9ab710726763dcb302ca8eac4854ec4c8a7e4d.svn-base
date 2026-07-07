<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 60% }
	.width1-2 { width: 40% }

');

$startDateCurrent = $startDate ? $startDate : date('Y-m-d');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Hutang Pembelian per Tanggal</div>
	
    <?php if ($startDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;" >Supplier</th>
        <th class="width1-2" style="text-align: right;border-bottom: 2px solid;" >Total Piutang</th>
    </tr>
	<?php $grandTotalRemaining = 0.00; ?>
    <?php foreach ($suppliers as $supplier): ?>
        <?php $payableValue = $supplier->getPurchasePayableByDate($startDate); ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($supplier, 'company')); ?></td>
            <td class="width1-2" style="text-align: right">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $payableValue)); ?>
			</td>
        </tr>
		<?php $grandTotalRemaining += $payableValue; ?>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="text-align: right;font-weight: bold; border-top: 2px solid;">Total</td>
        <td class="width1-2" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?></td>
    </tr>
</table>
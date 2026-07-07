<?php
Yii::app()->clientScript->registerCss('_report', '
         @page {
            size:auto;
            margin: 5px 0px 0px 0px;
        }
	.width1-1 { width: 12% }
	.width1-2 { width: 12% }
	.width1-3 { width: 25% }
        .width1-4 { width: 25% }
	.width1-5 { width: 10% }
        .width1-7 { width: 2% }
	.width1-6 { width: 14% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Pengeluaran Kas / Bank</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-2" style="text-align: left;border-bottom: 2px solid;">Pengeluaran #</th>
        <th class="width1-3" style="text-align: left;border-bottom: 2px solid;">Akun</th>
        <th class="width1-4" style="text-align: left;border-bottom: 2px solid;">Untuk</th>
        <th class="width1-5" style="text-align: right;border-bottom: 2px solid;">Jumlah</th>
        <th class="width1-7" style="text-align: left;border-bottom: 2px solid;"></th>
        <th class="width1-6" style="text-align: left;border-bottom: 2px solid;">Keterangan</th>

    </tr>
    <?php foreach ($expenseSummary->dataProvider->data as $header): ?>
        <?php $currentAccount = null; ?>
        <?php foreach ($header->expenseDetails as $detail): ?>
            <?php if ($detail->is_inactive == 0): ?>
                <tr class="items1">
                    <?php if ($currentAccount == null || $currentAccount != $header->id): ?>
                        <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
                        <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(ExpenseHeader::CN_CONSTANT)); ?></td>
                        <td class="width1-3" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'account.name')); ?></td>
                    <?php else: ?>
                        <td class="width1-1"></td>
                        <td class="width1-2"></td>
                        <td class="width1-3"></td>
                    <?php endif; ?>
                    <td class="width1-4" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                    <td class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->amount)); ?></td>
                    <td class="width1-7" style="text-align: left"></td>    
                    <td class="width1-6" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'description')); ?></td>
                </tr>
                <?php $currentAccount = $header->id; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>
    <tr id="header1">
        <th class="width1-1" style="text-align: left"></th>
        <th class="width1-2" style="text-align: left"> </th>
        <th class="width1-3" style="text-align: left"></th>
        <th class="width1-4" style="text-align: right">Grand Total</th>
        <th class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($expenseSummary->dataProvider)))); ?></th>
        <th class="width1-7" style="text-align: left"></th>
        <th class="width1-6" style="text-align: left"></th>

    </tr>

</table>
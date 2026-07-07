<table>
	<tr>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][administrator]", CHtml::resolveValue($model, "roles[administrator]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'administrator')); ?>
			<?php echo CHtml::label('Administrator', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][master]", CHtml::resolveValue($model, "roles[master]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'master')); ?>
			<?php echo CHtml::label('Master', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
        <td>
			<?php echo CHtml::checkBox("Admin[roles][purchase]", CHtml::resolveValue($model, "roles[purchase]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'purchase')); ?>
			<?php echo CHtml::label('All Purchase', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
        <td>
			<?php echo CHtml::checkBox("Admin[roles][sale]", CHtml::resolveValue($model, "roles[sale]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'sale')); ?>
			<?php echo CHtml::label('All Sale', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][accounting]", CHtml::resolveValue($model, "roles[accounting]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'accounting')); ?>
			<?php echo CHtml::label('All Accounting', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][warehouse]", CHtml::resolveValue($model, "roles[warehouse]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'warehouse')); ?>
			<?php echo CHtml::label('All Warehouse', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Purchase</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Pemesanan Pembelian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseCreate]", CHtml::resolveValue($model, "roles[purchaseCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseReport]", CHtml::resolveValue($model, "roles[purchaseReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseEdit]", CHtml::resolveValue($model, "roles[purchaseEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseEdit')); ?></td>
	</tr>
	<tr>
		<td>Penerimaan Pembelian Barang</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveCreate]", CHtml::resolveValue($model, "roles[receiveCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveReport]", CHtml::resolveValue($model, "roles[receiveReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveEdit]", CHtml::resolveValue($model, "roles[receiveEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveEdit')); ?></td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Sale</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Pengiriman Barang</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryCreate]", CHtml::resolveValue($model, "roles[deliveryCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryReport]", CHtml::resolveValue($model, "roles[deliveryReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryEdit]", CHtml::resolveValue($model, "roles[deliveryEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryEdit')); ?></td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Finance</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
        <tr>
		<td>Faktur Pembelian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceCreate]", CHtml::resolveValue($model, "roles[purchaseInvoiceCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceReport]", CHtml::resolveValue($model, "roles[purchaseInvoiceReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceEdit]", CHtml::resolveValue($model, "roles[purchaseInvoiceEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceEdit')); ?></td>
	</tr>
	<tr>
		<td>Pembayaran Pembelian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentCreate]", CHtml::resolveValue($model, "roles[purchasePaymentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentReport]", CHtml::resolveValue($model, "roles[purchasePaymentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentEdit]", CHtml::resolveValue($model, "roles[purchasePaymentEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentEdit')); ?></td>
	</tr>
        <tr>
		<td>Faktur Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceCreate]", CHtml::resolveValue($model, "roles[saleInvoiceCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceReport]", CHtml::resolveValue($model, "roles[saleInvoiceReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceEdit]", CHtml::resolveValue($model, "roles[saleInvoiceEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceEdit')); ?></td>
	</tr>
	<tr>
		<td>Pembayaran Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentCreate]", CHtml::resolveValue($model, "roles[salePaymentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentReport]", CHtml::resolveValue($model, "roles[salePaymentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentEdit]", CHtml::resolveValue($model, "roles[salePaymentEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentEdit')); ?></td>
	</tr>
	<tr>
		<td>Pengeluaran Kas / Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseCreate]", CHtml::resolveValue($model, "roles[expenseCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseReport]", CHtml::resolveValue($model, "roles[expenseReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseEdit]", CHtml::resolveValue($model, "roles[expenseEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseEdit')); ?></td>
	</tr>
        <tr>
		<td>Penerimaan Kas / Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositCreate]", CHtml::resolveValue($model, "roles[depositCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositReport]", CHtml::resolveValue($model, "roles[depositReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositEdit]", CHtml::resolveValue($model, "roles[depositEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositEdit')); ?></td>
	</tr>
    <tr>
		<td>Jurnal Penyesuaian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVoucherCreate]", CHtml::resolveValue($model, "roles[journalVoucherCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVoucherCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVoucherReport]", CHtml::resolveValue($model, "roles[journalVoucherReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVoucherReport')); ?></td>
        <td style="text-align: center">&nbsp;</td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Warehouse</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
    <tr>
        <td>Transfer Stok</td>
        <td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][transferCreate]", CHtml::resolveValue($model, "roles[transferCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'transferCreate')); ?></td>
        <td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][transferReport]", CHtml::resolveValue($model, "roles[transferReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'transferReport')); ?></td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>Penyesuaian Stok</td>
        <td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentCreate]", CHtml::resolveValue($model, "roles[adjustmentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentCreate')); ?></td>
        <td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentReport]", CHtml::resolveValue($model, "roles[adjustmentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentReport')); ?></td>
        <td>&nbsp;</td>
    </tr>
    <tr>
        <td>Stok</td>
        <td style="text-align: center">&nbsp;</td>
        <td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][stockCheckReport]", CHtml::resolveValue($model, "roles[stockCheckReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'stockCheckReport')); ?></td>
        <td>&nbsp;</td>
    </tr>
</table>
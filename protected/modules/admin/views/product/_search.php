<div class="wide form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model, 'id'); ?>
		<?php echo $form->textField($model, 'id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>60, 'maxlength'=>60)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>60, 'maxlength'=>200)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'size'); ?>
		<?php echo $form->textArea($model, 'size', array('rows'=>6, 'cols'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'physical_code'); ?>
		<?php echo $form->textField($model, 'physical_code', array('size'=>60, 'maxlength'=>60)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'minimum_stock'); ?>
		<?php echo $form->textField($model, 'minimum_stock'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'product_category_id'); ?>
		<?php echo $form->textField($model, 'product_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'unit_id'); ?>
		<?php echo $form->textField($model, 'unit_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'brand_id'); ?>
		<?php echo $form->textField($model, 'brand_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_inactive'); ?>
		<?php echo $form->textField($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->
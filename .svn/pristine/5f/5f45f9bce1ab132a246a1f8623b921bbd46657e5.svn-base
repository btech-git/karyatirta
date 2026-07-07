<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'tax-number-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'code_number'); ?>
		<?php echo $form->textField($model, 'code_number', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'code_number'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->
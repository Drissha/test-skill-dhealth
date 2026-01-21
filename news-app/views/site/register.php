<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Daftar Akun';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">
                    <h4>Daftar Akun</h4>
                </div>

                <div class="card-body">
                    <?php $form = ActiveForm::begin(['id' => 'register-form']); ?>

                        <?= $form->field($model, 'full_name')->textInput() ?>

                        <?= $form->field($model, 'email')->input('email') ?>

                        <?= $form->field($model, 'birth_year')->input('number', [
                            'min' => 1900,
                            'max' => date('Y')
                        ]) ?>

                        <?= $form->field($model, 'password')->passwordInput() ?>

                        <?= $form->field($model, 'password_repeat')->passwordInput() ?>

                        <div class="form-group mt-3">
                            <?= Html::submitButton('Daftar', ['class' => 'btn btn-success w-100']) ?>
                        </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

        </div>
    </div>
</div>

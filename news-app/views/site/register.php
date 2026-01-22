<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Register';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-6">
            <h1>Register</h1>
            <p>Please fill out the following fields to register:</p>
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
            <div class="mt-3">
                Sudah punya akun?
                <?= Html::a('Login di sini', ['site/login']) ?>
            </div>
        </div>
    </div>
</div>

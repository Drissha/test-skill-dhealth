<?php

use yii\helpers\Html;

$this->title = 'Berhasil';
?>

<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-6">

            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success mb-3">
                        <?= Yii::$app->user->isGuest ? 'Pendaftaran Berhasil!' : 'Login Berhasil!' ?>
                    </h3>

                    <?php if (!Yii::$app->user->isGuest): ?>
                        <p>Selamat datang, <strong><?= Html::encode(Yii::$app->user->identity->full_name) ?></strong></p>
                    <?php else: ?>
                        <p>Akun Anda berhasil dibuat. Silakan login.</p>
                    <?php endif; ?>

                    <div class="mt-4">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('Login', ['site/login'], ['class' => 'btn btn-primary']) ?>
                        <?php else: ?>
                            <?= Html::a('Ke Beranda', ['site/index'], ['class' => 'btn btn-success']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

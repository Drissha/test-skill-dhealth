<?php

use yii\helpers\Html;

/** @var $likedNews app\models\NewsReaction[] */

$this->title = 'News yang Saya Like';
?>

<h3>News yang Saya Like</h3>

<?php if (empty($likedNews)): ?>
    <div class="alert alert-info">
        Anda belum me-like berita apa pun.
    </div>
<?php endif; ?>

<div class="row">
<?php foreach ($likedNews as $news): ?>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">
                    <?= Html::encode($news->title) ?>
                </h6>

                <a href="<?= Html::encode($news->url ?? '#') ?>"
                   target="_blank"
                   class="btn btn-sm btn-primary">
                    Baca Berita
                </a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

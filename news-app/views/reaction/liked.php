<?php

use yii\helpers\Html;

/** @var $likedNews app\models\NewsReaction[] */

$this->title = 'Liked News';
?>

<h3 class="text-center mb-3">Liked News</h3>

<?php if (empty($likedNews)): ?>
    <div class="alert alert-info">
        Anda belum me-like berita apa pun.
    </div>
<?php endif; ?>

<div class="row">
<?php foreach ($likedNews as $news): ?>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <img src="<?= $news->image ?>" class="card-img-top w-100 mb-3" height="300" alt="News Image">
                <h6 class="card-title">
                    <?= Html::encode($news->title) ?>
                </h6>

                <p class="publisher-author mb-1">
                    <?= $news->author ?> - <?= $news->source ?>
                </p>
                <p class="opacity-75">
                    <?= $news->published_at ?>
                </p>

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

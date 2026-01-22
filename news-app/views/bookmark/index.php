<?php

use yii\helpers\Html;

/** @var $bookmarks app\models\Bookmark[] */

$this->title = 'Bookmarked News';
?>

<h1 class="text-center mb-3">Bookmarked News</h1>

<div class="row">
    <?php foreach ($bookmarks as $bookmark): ?>
        <div class="col-md-4">
            <div class="card mb-3">
                <?php if ($bookmark->image): ?>
                    <img src="<?= $bookmark->image ?>" class="card-img-top w-100 mb-3" height="300" alt="Bookmark Image">
                <?php endif; ?>
        
                <div class="card-body">
                    <h5><?= $bookmark->title ?></h5>
        
                    <p class="publisher-author mb-1">
                        <?= $bookmark->author ?> - <?= $bookmark->source ?>
                    </p>
                    <p class="opacity-75">
                        <?= $bookmark->publish_at ?>
                    </p>
        
                    <?php if ($bookmark->url): ?>
                        <a href="<?= $bookmark->url ?>" target="_blank" class="btn btn-sm btn-primary">
                            Buka
                        </a>
                    <?php endif; ?>
        
                    <a href="<?= \yii\helpers\Url::to(['bookmark/remove', 'id' => $bookmark->id]) ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Hapus bookmark?')">
                        Hapus
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>


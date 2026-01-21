<h3>Bookmark Saya</h3>

<?php foreach ($bookmarks as $bookmark): ?>
    <div class="card mb-3">
        <?php if ($bookmark->image_url): ?>
            <img src="<?= $bookmark->image_url ?>" class="card-img-top">
        <?php endif; ?>

        <div class="card-body">
            <h5><?= $bookmark->title ?></h5>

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
<?php endforeach; ?>

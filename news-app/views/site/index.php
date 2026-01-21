<?php
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'My Yii Application'; ?>
<div class="site-index">
  <div class="jumbotron text-center bg-transparent mt-5 mb-5">
    <h1 class="display-4">Welcome!</h1>

    <p class="lead">NewStation world biggest up to date News Website!</p>
  </div>

  <a href=""></a>

  <?php if ($errorMessage && !$isException): ?>
  <div class="alert alert-warning"><?= $errorMessage ?></div>
  <?php endif; ?>

  <h5 class="mb-3">
    Kategori: <strong><?= ucfirst($category) ?></strong>
  </h5>

  <div class="body-content">
    <div class="country">
      <div class="row mb-4">
        <div class="col text-start">
          <a href="#" class="btn btn-outline-primary active me-2">USA</a>
          <a href="#" class="btn btn-outline-primary me-2">UK</a>
          <a href="#" class="btn btn-outline-primary me-2">Canada</a>
          <a href="#" class="btn btn-outline-primary me-2">Australia</a>
          <a href="#" class="btn btn-outline-primary">India</a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">HOT News 1-10</div>
          <?php foreach ($articles as $article): ?>
          <div class="card-body d-flex">
            <img
              src="<?= $article['urlToImage'] ?? 'https://via.placeholder.com/300' ?>"
              alt="news image"
              class="w-50 me-3"
            />
            <div class="mb-3">
              <p class="publisher-author mb-1">
                <?= $article['author']?> - <?= $article['source']['name'] ?>
              </p>
              <p class="opacity-75">
                <?= date('F j, Y, g:i a', strtotime($article['publishedAt'])) ?>
              </p>
              <a
                href="<?= $article['url'] ?>"
                target="_blank"
                class="text-decoration-none text-dark"
                ><h5 class="title"><?= $article['title'] ?></h5></a
              >

              <p class="summary"><?= $article['description'] ?></p>

              <button
                class="btn btn-sm btn-outline-warning bookmark-btn"
                data-title="<?= htmlspecialchars($article['title'], ENT_QUOTES) ?>"
                data-url="<?= $article['url'] ?>"
                data-image="<?= $article['urlToImage'] ?>"
                data-source="<?= htmlspecialchars($article['source']['name'] ?: '', ENT_QUOTES) ?>"
                data-author="<?= htmlspecialchars($article['author'] ?: '', ENT_QUOTES) ?>"
                data-description="<?= htmlspecialchars($article['description'] ?: '', ENT_QUOTES) ?>"
                data-publishedAt="<?= $article['publishedAt'] ? htmlspecialchars($article['publishedAt'], ENT_QUOTES) : '' ?>"
              >
                Bookmark
              </button>
            </div>
            <hr />
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-header">Search</div>
          <div class="card-body">
            <form>
              <div class="input-group">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search for news..."
                />
                <button class="btn btn-primary" type="submit">Search</button>
              </div>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header">News Categories</div>
          <div class="card-body p-0">
            <ul class="list-group list-group-flush">
              <?php $categories = [ 'general' => 'General','business' =>
              'Business', 'entertainment' => 'Entertainment', 'sports' =>
              'Sports', 'health' => 'Health', 'science' => 'Science',
              'technology' => 'Technology', ]; foreach ($categories as $key =>
              $label): $active = ($category === $key) ? 'active' : ''; ?>
              <a
                href="<?= Url::to(['site/index', 'category' => $key]) ?>"
                class="list-group-item list-group-item-action <?= $active ?>"
              >
                <?= $label ?>
              </a>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($isException): ?>
<div class="modal fade" id="errorModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Error</h5>
      </div>
      <div class="modal-body">
        <p><?= $errorMessage ?></p>
      </div>
      <div class="modal-footer">
        <a href="<?= \yii\helpers\Url::current() ?>" class="btn btn-primary">
          Muat Ulang
        </a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?> <?php if ($isException): ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var modal = new bootstrap.Modal(document.getElementById("errorModal"));
    modal.show();
  });
</script>
<?php endif; ?>

<?php
$this->registerJs("
$(document).on('click', '.bookmark-btn', function () {
    const btn = $(this);

    $.post('" . Url::to(['/bookmark/add']) . "', {
        title: btn.data('title'),
        url: btn.data('url'),
        image: btn.data('image'),
        source: btn.data('source'),
        author: btn.data('author'),
        description: btn.data('description'),
        publishedAt: btn.data('publishedAt'),
        _csrf: yii.getCsrfToken()
    }, function (res) {
        alert(res.success ? 'Berhasil dibookmark' : res.message);
    });
});
");

?>


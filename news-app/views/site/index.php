<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

// Data from controller
$hero = $articles[0] ?? null;

$heroImage = $hero['urlToImage'] ?? 'https://via.placeholder.com/1200x500';
$heroTitle = $hero['title'] ?? 'Headline News';
$heroDesc  = $hero['description'] ?? 'No description available.';



/** @var yii\web\View $this */

$this->title = 'My Yii Application'; ?>
<div class="site-index">
  <?php if ($hero): ?>
  <div class="jumbotron mt-5 mb-5 p-0 overflow-hidden rounded shadow">
      <div class="row g-0 align-items-center">
          
          <!-- IMAGE -->
          <div class="col-md-6">
              <img
                  src="<?= htmlspecialchars($heroImage) ?>"
                  class="img-fluid w-100"
                  style="height: 350px; object-fit: cover;"
                  alt="headline news"
              >
          </div>

          <!-- CONTENT -->
          <div class="col-md-6 p-4">
              <h2 class="fw-bold mb-3">
                  <?= htmlspecialchars($heroTitle) ?>
              </h2>

              <p class="text-muted mb-3">
                  <?= htmlspecialchars($heroDesc) ?>
              </p>

              <a href="<?= $hero['url'] ?>"
                target="_blank"
                class="btn btn-primary">
                  Baca Selengkapnya
              </a>
          </div>
      </div>
  </div>
  <?php endif; ?>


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
          <a href="#" class="text-dark mb-0 active me-2">USA</a>
          <a href="#" class="text-dark mb-0 me-2">UK</a>
          <a href="#" class="text-dark mb-0 me-2">Canada</a>
          <a href="#" class="text-dark mb-0 me-2">Australia</a>
          <a href="#" class="text-dark mb-0 ">India</a>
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

              <div class="d-flex gap-2">

                <?php $form = ActiveForm::begin([
                    'action' => ['reaction/vote'],
                    'method' => 'post',
                    'options' => ['class' => 'd-inline'],
                ]); ?>
                    <?= Html::hiddenInput('title', $article['title']) ?>
                    <?= Html::hiddenInput('image', $article['urlToImage']) ?>
                    <?= Html::hiddenInput('author', $article['author']) ?>
                    <?= Html::hiddenInput('url', $article['url']) ?>
                    <?= Html::hiddenInput('published_at', $article['publishedAt']) ?>
                    <?= Html::hiddenInput('source', $article['source']['name']) ?>
                    <?= Html::hiddenInput('reaction', 1) ?>
                    <?= Html::submitButton('👍 Like', [
                        'class' => 'btn btn-sm btn-outline-success'
                    ]) ?>
                <?php ActiveForm::end(); ?>


                <?php $form = ActiveForm::begin([
                    'action' => ['reaction/vote'],
                    'method' => 'post',
                    'options' => ['class' => 'd-inline'],
                ]); ?>
                    <?= Html::hiddenInput('title', $article['title']) ?>
                    <?= Html::hiddenInput('image', $article['urlToImage']) ?>
                    <?= Html::hiddenInput('author', $article['author']) ?>
                    <?= Html::hiddenInput('url', $article['url']) ?>
                    <?= Html::hiddenInput('published_at', $article['publishedAt']) ?>
                    <?= Html::hiddenInput('source', $article['source']['name']) ?>
                    <?= Html::hiddenInput('reaction', -1) ?>
                    <?= Html::submitButton('👎 Dislike', [
                        'class' => 'btn btn-sm btn-outline-danger'
                    ]) ?>
                <?php ActiveForm::end(); ?>

                <?php
                $counts = $reactionCounts[$article['title']] ?? ['likes' => 0, 'dislikes' => 0];
                ?>
                <span class="text-success">👍 <?= $counts['likes'] ?></span>
                <span class="text-danger ms-2">👎 <?= $counts['dislikes'] ?></span>

                <?php $form = ActiveForm::begin([
                    'action' => ['bookmark/add'],
                    'method' => 'post',
                    'options' => [
                        'class' => 'd-inline', // KUNCI: form inline
                        'style' => 'display:inline',
                    ],
                ]); ?>
  
                <?= Html::hiddenInput('title', $article['title'] ?? '') ?>
                <?= Html::hiddenInput('url', $article['url'] ?? '') ?>
                <?= Html::hiddenInput('image', $article['urlToImage'] ?? '') ?>
                <?= Html::hiddenInput('author', $article['author']) ?>
                <?= Html::hiddenInput('published_at', $article['publishedAt']) ?>
                <?= Html::hiddenInput('source', $article['source']['name']) ?>
  
                <?= Html::submitButton('Bookmark', [
                    'class' => 'btn btn-sm btn-outline-warning'
                ]) ?>
  
                <?php ActiveForm::end(); ?>
              </div>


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





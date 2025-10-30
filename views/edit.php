<?php
function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$errors = $errors ?? [];
$values = $values ?? ['id'=>'','item_code'=>'','item_name'=>'','quantity'=>'0','expried_date'=>'','note'=>''];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Item - V_Store</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-" crossorigin="anonymous">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="bg-primary text-white py-3 mb-4">
    <div class="container">
      <h1 class="h3 mb-0">Edit Item</h1>
    </div>
  </header>

  <main class="container mb-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <form method="POST" action="index.php?action=edit&id=<?= h($values['id']) ?>" class="row g-3">
              <input type="hidden" name="id" value="<?= h($values['id']) ?>">

              <div class="col-12">
                <label class="form-label">Item Code</label>
                <input type="text" name="item_code" maxlength="6" value="<?= h($values['item_code']) ?>" class="form-control<?= isset($errors['item_code']) ? ' is-invalid' : '' ?>">
                <?php if (isset($errors['item_code'])): ?><div class="invalid-feedback"><?= h($errors['item_code']) ?></div><?php endif; ?>
              </div>

              <div class="col-12">
                <label class="form-label">Item Name</label>
                <input type="text" name="item_name" maxlength="50" value="<?= h($values['item_name']) ?>" class="form-control<?= isset($errors['item_name']) ? ' is-invalid' : '' ?>">
                <?php if (isset($errors['item_name'])): ?><div class="invalid-feedback"><?= h($errors['item_name']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label">Quantity</label>
                <input type="number" step="0.01" name="quantity" value="<?= h($values['quantity']) ?>" class="form-control<?= isset($errors['quantity']) ? ' is-invalid' : '' ?>">
                <?php if (isset($errors['quantity'])): ?><div class="invalid-feedback"><?= h($errors['quantity']) ?></div><?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label">Expired date</label>
                <input type="datetime-local" name="expried_date" value="<?= h($values['expried_date'] ? date('Y-m-d\\TH:i', strtotime($values['expried_date'])) : '') ?>" class="form-control<?= isset($errors['expried_date']) ? ' is-invalid' : '' ?>">
                <div class="form-text">Để trống để tự lưu thời gian hiện tại, hoặc chọn ngày giờ bạn muốn.</div>
                <?php if (isset($errors['expried_date'])): ?><div class="invalid-feedback"><?= h($errors['expried_date']) ?></div><?php endif; ?>
              </div>

              <div class="col-12">
                <label class="form-label">Note</label>
                <input type="text" name="note" maxlength="60" value="<?= h($values['note']) ?>" class="form-control">
              </div>

              <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-secondary" href="index.php">Back</a>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="text-muted py-3 bg-light mt-auto">
    <div class="container">Số 8, Tôn Thất Thuyết, Cầu giấy, Hà Nội</div>
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-" crossorigin="anonymous"></script>
</body>
</html>

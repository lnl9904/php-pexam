<?php
function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>V_Store - Items</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="" crossorigin="anonymous">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
  <header class="py-3 mb-4" style="background:#e76f51;">
    <div class="container d-flex align-items-center">
      <h1 class="h4 text-white mb-0">V_Store&nbsp;<small class="text-white-50">Items</small></h1>
    </div>
  </header>

  <main class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0 text-center flex-grow-1" style="color:#d1495b;">Sale Items</h2>
      <div class="ms-3">
        <a class="btn btn-success" href="index.php?action=add">Add New</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th scope="col">Id</th>
            <th scope="col">Item Code</th>
            <th scope="col">Item Name</th>
            <th scope="col">Quantity</th>
            <th scope="col">Expired date</th>
            <th scope="col">Note</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="7" class="text-center">No items found.</td></tr>
          <?php else: ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= h($it['id']) ?></td>
                <td><?= h($it['item_code']) ?></td>
                <td><?= h($it['item_name']) ?></td>
                <td><?= h($it['quantity']) ?></td>
                <td><?= h($it['expried_date'] ? date('d/m/Y', strtotime($it['expried_date'])) : '') ?></td>
                <td><?= h($it['note']) ?></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-outline-primary rounded-circle p-2 me-1" href="index.php?action=edit&id=<?= h($it['id']) ?>" title="Edit" aria-label="Edit">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                  </a>
                  <form action="index.php?action=delete" method="POST" style="display:inline;" onsubmit="return confirm('Delete this item?');">
                    <input type="hidden" name="id" value="<?= h($it['id']) ?>">
                    <button class="btn btn-sm btn-outline-danger rounded-circle p-2" type="submit" title="Delete" aria-label="Delete">
                      <i class="bi bi-trash" aria-hidden="true"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="mt-auto py-3" style="background:#e76f51;">
    <div class="container text-white">Số 8, Tôn Thất Thuyết, Cầu giấy, Hà Nội</div>
  </footer>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="" crossorigin="anonymous"></script>
</body>
</html>

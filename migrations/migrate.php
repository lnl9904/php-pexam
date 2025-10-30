<?php
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

$sql = <<<SQL
CREATE TABLE IF NOT EXISTS `item_sale` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `item_code` varchar(6) NOT NULL,
  `item_name` varchar(50) NOT NULL,
  `quantity` decimal(10,2) DEFAULT '0.00',
  `expried_date` date DEFAULT NULL,
  `note` varchar(60) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
);
SQL;

try {
    $pdo->exec($sql);
  echo "Migration completed: item_sale table created or already exists.\n";

  // Ensure timestamp columns exist (safe for tables created earlier without them)
  $cols = ['created_at', 'updated_at'];
  foreach ($cols as $col) {
    $check = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = ? AND table_name = ? AND column_name = ?");
    $check->execute([DB_NAME, 'item_sale', $col]);
    $exists = (int)$check->fetchColumn();
    if ($exists === 0) {
      // add column after `note` if missing
      $pdo->exec("ALTER TABLE `item_sale` ADD COLUMN `$col` TIMESTAMP NULL DEFAULT NULL AFTER `note`");
      echo "Added missing column: $col\n";
    }
  }

  // Ensure expried_date column stores datetime (so it can keep time of operation)
  $checkDate = $pdo->prepare("SELECT DATA_TYPE FROM information_schema.columns WHERE table_schema = ? AND table_name = ? AND column_name = ?");
  $checkDate->execute([DB_NAME, 'item_sale', 'expried_date']);
  $type = $checkDate->fetchColumn();
  if ($type && strtolower($type) !== 'datetime') {
    // change column type to DATETIME NULL DEFAULT NULL
    $pdo->exec("ALTER TABLE `item_sale` CHANGE `expried_date` `expried_date` DATETIME NULL DEFAULT NULL");
    echo "Updated column type: expried_date -> DATETIME\n";
  }
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}

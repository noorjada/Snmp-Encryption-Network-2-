<?php
require_once 'config.php';
require_once 'functions.php';

$oids = [
  'sysDescr'    => '.1.3.6.1.2.1.1.1.0',
  'sysObjectID' => '.1.3.6.1.2.1.1.2.0',
  'sysUpTime'   => '.1.3.6.1.2.1.1.3.0',
  'sysContact'  => '.1.3.6.1.2.1.1.4.0',
  'sysName'     => '.1.3.6.1.2.1.1.5.0',
  'sysLocation' => '.1.3.6.1.2.1.1.6.0',
];

$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])){
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';
    if(isset($oids[$field])){
        $oid = $oids[$field];
        $res = @snmp2_set($agent, $community_rw, $oid, "s", $value);
        if($res === false){
            $message = "SET failed — check SNMP service and community write permission.";
        } else {
            $message = "Updated $field successfully.";
        }
    } else {
        $message = "Invalid field.";
    }
}

$sys = snmp_get_multi($agent, $community_ro, $oids);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Page1 - System Group</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>Page1 - System Group</h1></header>
  <nav>
    <a href="index.php">Home</a> |
    <a href="page1.php">Page1</a> |
    <a href="page2.php">Page2</a> |
    <a href="page3.php">Page3</a> |
  </nav>

  <main>
    <?php if($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <table class="info">
      <thead><tr><th>Item</th><th>Value</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach($sys as $key => $val): ?>
        <tr>
          <td><?php echo htmlspecialchars($key); ?></td>
          <td><?php echo nl2br(htmlspecialchars($val)); ?></td>
          <td>
            <?php if(in_array($key, ['sysContact','sysName','sysLocation'])): ?>
              <form method="post" style="display:inline;">
                <input type="hidden" name="field" value="<?php echo htmlspecialchars($key); ?>">
                <input type="text" name="value" value="<?php echo htmlspecialchars($val); ?>" required>
                <button name="edit" type="submit">Save</button>
              </form>
            <?php else: ?>
              &mdash;
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <p class="note">Note: sysServices is excluded by requirement.</p>

    <div class="pager">
      <a href="index.php">&laquo; Main</a>
      <a href="page2.php">Next &raquo;</a>
    </div>
  </main>

  <footer>SNMP Manager</footer>
</div>
</body>
</html>

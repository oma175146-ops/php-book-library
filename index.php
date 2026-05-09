<?php
session_start();

$asnaf = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];

if (!isset($_SESSION['library_v3'])) {
    $_SESSION['library_v3'] = [
        ["id" => 1, "title" => "تطوير الويب 2", "author" => "أحمد محمود", "genre" => "Technology", "year" => 2023, "pages" => 250],
        ["id" => 2, "title" => "برمجة الوسائط 2", "author" => "محمد حسن", "genre" => "History", "year" => 2021, "pages" => 400],
        ["id" => 3, "title" => "امن الويب", "author" => "محمد عمر", "genre" => "Science", "year" => 2024, "pages" => 180]
    ];
}

$books = &$_SESSION['library_v3'];
$errs = [];
$val = ['t' => '', 'a' => '', 'g' => 'Fiction', 'y' => '', 'p' => ''];
$edit_id = null;

if (isset($_POST['confirm_del'])) {
    $id_del = $_POST['b_id'];
    foreach ($books as $k => $b) {
        if ($b['id'] == $id_del) unset($books[$k]);
    }
    $_SESSION['library_v3'] = array_values($books);
    header("Location: index.php");
    exit();
}

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    foreach ($books as $b) {
        if ($b['id'] == $edit_id) {
            $val = ['t' => $b['title'], 'a' => $b['author'], 'g' => $b['genre'], 'y' => $b['year'], 'p' => $b['pages']];
            break;
        }
    }
}

if (isset($_POST['save'])) {
    $val = ['t' => trim(htmlspecialchars($_POST['t'])), 'a' => trim(htmlspecialchars($_POST['a'])), 'g' => $_POST['g'], 'y' => $_POST['y'], 'p' => $_POST['p']];
    
    if (empty($errs)) {
        if ($_POST['up_id'] != '') {
            foreach ($books as &$bk) {
                if ($bk['id'] == $_POST['up_id']) {
                    $bk['title']=$val['t']; $bk['author']=$val['a']; $bk['genre']=$val['g']; $bk['year']=$val['y']; $bk['pages']=$val['p'];
                }
            }
        } else {
            $m = 0; foreach ($books as $bk) { if ($bk['id'] > $m) $m = $bk['id']; }
            $books[] = ["id" => $m + 1, "title" => $val['t'], "author" => $val['a'], "genre" => $val['g'], "year" => $val['y'], "pages" => $val['p']];
        }
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المكتبة - عرض احترافي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma; padding: 40px 0; }
        .card { border: none; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
        .table thead { background: #212529; color: white; }
        .form-label { font-weight: 600; color: #444; }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">نظام إدارة الكتب الشخصية</h2>
    </div>

    <div class="row g-4 flex-row-reverse"> <div class="col-lg-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">
                    <?php echo $edit_id ? "تعديل الكتاب" : "إضافة كتاب جديد"; ?>
                </h5>
                <form method="POST">
                    <input type="hidden" name="up_id" value="<?php echo $edit_id; ?>">
                    <div class="mb-3">
                        <label class="form-label">العنوان:</label>
                        <input type="text" name="t" class="form-control" value="<?php echo $val['t']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المؤلف:</label>
                        <input type="text" name="a" class="form-control" value="<?php echo $val['a']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التصنيف:</label>
                        <select name="g" class="form-select">
                            <?php foreach($asnaf as $cat) { ?>
                                <option value="<?php echo $cat; ?>" <?php echo ($val['g']==$cat)?'selected':''; ?>><?php echo $cat; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-4">
                        <div class="col-6"><label class="form-label">السنة:</label><input type="number" name="y" class="form-control" value="<?php echo $val['y']; ?>" required></div>
                        <div class="col-6"><label class="form-label">الصفحات:</label><input type="number" name="p" class="form-control" value="<?php echo $val['p']; ?>" required></div>
                    </div>
                    <button type="submit" name="save" class="btn btn-primary w-100 py-2 fw-bold"><?php echo $edit_id ? "تحديث الآن" : "حفظ في القائمة"; ?></button>
                    <?php if($edit_id) echo '<a href="index.php" class="btn btn-link w-100 mt-2 text-muted text-decoration-none">إلغاء</a>'; ?>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card overflow-hidden">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>الكتاب</th>
                            <th>المؤلف</th>
                            <th>النوع</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $bk) { ?>
                        <tr>
                            <td class="ps-3">#<?php echo $bk['id']; ?></td>
                            <td class="fw-bold"><?php echo $bk['title']; ?></td>
                            <td><?php echo $bk['author']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $bk['genre']; ?></span></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="?edit=<?php echo $bk['id']; ?>" class="btn btn-sm btn-outline-primary">تعديل</a>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#d<?php echo $bk['id']; ?>">حذف</button>
                                </div>

                                <div class="modal fade" id="d<?php echo $bk['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content shadow border-0">
                                            <div class="modal-header bg-danger text-white">
                                                <h6 class="modal-title">تأكيد الحذف</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body py-4 text-start">
                                                هل أنت متأكد من حذف <strong>"<?php echo $bk['title']; ?>"</strong>؟
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST">
                                                    <input type="hidden" name="b_id" value="<?php echo $bk['id']; ?>">
                                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">تراجع</button>
                                                    <button type="submit" name="confirm_del" class="btn btn-sm btn-danger">نعم، احذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

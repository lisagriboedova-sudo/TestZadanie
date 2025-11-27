<?php
include $_SERVER["DOCUMENT_ROOT"] . "/php/config.php";
include $_SERVER["DOCUMENT_ROOT"] . "/php/functions.php";

db_connect();

$res = db_query("
    SELECT 
        p.*,
        v.name AS view_name,
        h.name AS house_type_name,
        m.name AS material_name
    FROM NL_PROP_RESALE p
    LEFT JOIN NL_VIEW v       ON p.ID_NL_VIEW = v.id
    LEFT JOIN NL_HOUSES h     ON p.house_type_id = h.id
    LEFT JOIN NL_MATERIAL m   ON p.material_id = m.id
    WHERE p.active = 1 OR p.active IS NULL
    ORDER BY p.NL_PROP_RESALE_DATE_INSERT DESC
");
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Квартиры на продажу</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 14px; text-align: left; vertical-align: top; }
        th { background: #2c3e50; color: white; }
        img { max-width: 180px; height: auto; margin: 5px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .price { font-weight: bold; color: #e74c3c; font-size: 1.3em; }
        .address { font-size: 1.2em; color: #2c3e50; }
    </style>
</head>
<body>
<h1>Квартиры на продажу</h1>

<?php if (db_num_rows($res) == 0): ?>
    <p>Пока нет объявлений.</p>
<?php else: ?>
<table>
    <tr>
        <th>Фото</th>
        <th>Адрес и параметры</th>
        <th>Описание</th>
        <th class="price">Цена</th>
    </tr>
    <?php while ($row = db_fetch_assoc($res)): ?>
        <?php
            $photos = json_decode($row['NL_PROP_RESALE_PHOTO_URLS'] ?? '[]', true);
            $desc_json = $row['NL_PROP_RESALE_DESCRIPTION'] ?? '{"ops":[{"insert":"Нет описания"}]';
            $ops = json_decode($desc_json, true)['ops'] ?? [];
            $text = '';
            foreach ($ops as $op) {
                if (!empty($op['insert'])) {
                    $text .= $op['insert'];
                }
            }
            $text = trim($text) ?: 'Нет описания';
        ?>
        <tr>
            <td>
                <?php if (!empty($photos)): ?>
                    <?php foreach ($photos as $photo): ?>
                        <img src="<?= htmlspecialchars($photo) ?>" alt="Фото квартиры">
                    <?php endforeach; ?>
                <?php else: ?>
                    <i>Нет фото</i>
                <?php endif; ?>
            </td>
            <td>
                <div class="address"><?= htmlspecialchars($row['NL_PROP_RESALE_ADDRESS'] ?? '—') ?></div><br>
                Площадь: <b><?= htmlspecialchars($row['NL_PROP_RESALE_AREA_FULL']) ?> м²</b><br>
                Этаж: <b><?= htmlspecialchars($row['NL_PROP_RESALE_FLOOR'] ?? '—') ?></b><br>
                Вид из окна: <b><?= htmlspecialchars($row['view_name'] ?? '—') ?></b><br>
                Тип дома: <b><?= htmlspecialchars($row['house_type_name'] ?? '—') ?></b><br>
                Материал дома: <b><?= htmlspecialchars($row['material_name'] ?? '—') ?></b>
            </td>
            <td><?= nl2br(htmlspecialchars($text) ?></td>
            <td class="price">
                <?= number_format($row['NL_PROP_RESALE_COST_TOTAL'] ?? 0, 0, '', ' ') ?> ₽
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

</body>
</html>
<?php db_disconnect(); ?>
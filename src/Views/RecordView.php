<?php
namespace Crud\Views;

class RecordView
{
    public static function getTemplate($data, array $pagination): string
    {
        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <title>CRUD: Products</title>
        </head>
        <body>
        <div class="container mt-4">
            <h3 class="mb-4">Товары</h3>
            <p class="text-muted mb-2">Страница {$pagination['current']} из {$pagination['total']} (всего: {$pagination['count']})</p>
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Название</th>
                        <th scope="col">Описание</th>
                        <th scope="col">Изображение</th>
                        <th scope="col">Цена</th>
                        <th scope="col">Создан</th>
                        <th scope="col">Обновлён</th>
                        <th scope="col">Действия</th>
                    </tr>
                </thead>
                <tbody>
        HTML;

        if (empty($data)) {
            $html .= "<tr><td colspan='8' class='text-center'>Нет данных</td></tr>";
        } else {
            foreach ($data as $row) {
                $id          = htmlspecialchars($row['id_product'] ?? '');
                $name        = htmlspecialchars($row['name'] ?? '');
                $desc        = htmlspecialchars(mb_substr($row['description'] ?? '', 0, 45));
                $image       = htmlspecialchars($row['image'] ?? '');
                $price       = number_format((float)($row['price'] ?? 0), 2, '.', ' ');
                $created     = htmlspecialchars($row['created'] ?? '—');
                $updated     = htmlspecialchars($row['updated'] ?? '—');
                
                $html .= "<tr>
                    <td>{$id}</td>
                    <td><strong>{$name}</strong></td>
                    <td>" . ($desc ? "{$desc}..." : "—") . "</td>
                    <td>" . ($image ? "🖼️ {$image}" : "—") . "</td>
                    <td>{$price} ₽</td>
                    <td style='font-size: 0.85em;'>{$created}</td>
                    <td style='font-size: 0.85em;'>{$updated}</td>
                    <td>
                        <a href='?action=edit&id={$id}' class='btn btn-sm btn-outline-secondary'>✏️ Ред.</a>
                        <a href='?action=delete&id={$id}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Удалить товар?\")'>🗑️ Удал.</a>
                    </td>
                </tr>";
            }
        }

        $html .= <<<TABLE
                </tbody>
            </table>
            <a href="?action=insert" class="btn btn-primary mb-4">+ Добавить товар</a>
        TABLE;

        $html .= self::renderPagination($pagination['current'], $pagination['total']);
        $html .= "</div></body></html>";
        return $html;
    }

    private static function renderPagination(int $current, int $total): string
    {
        if ($total <= 1) return '';

        $html = '<nav><ul class="pagination justify-content-center">';
        $html .= $current > 1 
            ? '<li class="page-item"><a class="page-link" href="?page=1">&laquo;</a></li>'
            : '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
        $html .= $current > 1 
            ? '<li class="page-item"><a class="page-link" href="?page=' . ($current - 1) . '">←</a></li>'
            : '<li class="page-item disabled"><span class="page-link">←</span></li>';

        $start = max(1, $current - 2);
        $end = min($total, $current + 2);
        for ($i = $start; $i <= $end; $i++) {
            $active = $i === $current ? 'active' : '';
            $html .= "<li class='page-item $active'><a class='page-link' href='?page=$i'>$i</a></li>";
        }

        $html .= $current < $total 
            ? '<li class="page-item"><a class="page-link" href="?page=' . ($current + 1) . '">→</a></li>'
            : '<li class="page-item disabled"><span class="page-link">→</span></li>';
        $html .= $current < $total 
            ? '<li class="page-item"><a class="page-link" href="?page=' . $total . '">&raquo;</a></li>'
            : '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';

        $html .= '</ul></nav>';
        return $html;
    }

    public static function getForm(?array $rec): string
    {
        $isEdit = $rec !== null;
        $title  = $isEdit ? "Редактирование" : "Добавление";
        $id     = $rec['id_product'] ?? '';
        $name   = htmlspecialchars($rec['name'] ?? '');
        $desc   = htmlspecialchars($rec['description'] ?? '');
        $image  = htmlspecialchars($rec['image'] ?? '');
        $price  = $rec['price'] ?? '';

        return <<<FORM
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <title>CRUD: $title</title>
        </head>
        <body>
        <div class="container mt-5">
            <h3 class="mb-4">$title товара</h3>        
            <form method="POST">
                <input type="hidden" name="id" value="$id">
                
                <div class="mb-3">
                    <label for="name" class="form-label">Название *</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="$name" required maxlength="120" placeholder="Введите название">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Описание</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Краткое описание товара">$desc</textarea>
                </div>
                
                <div class="mb-3">
                    <label for="image" class="form-label">Изображение (имя файла)</label>
                    <input type="text" class="form-control" id="image" name="image" 
                           value="$image" maxlength="120" placeholder="например: product.jpg">
                </div>
                
                <div class="mb-4">
                    <label for="price" class="form-label">Цена *</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" 
                           value="$price" required placeholder="0.00">
                </div>
                
                <button type="submit" class="btn btn-success">💾 Сохранить</button>
                <a href="?" class="btn btn-secondary">✖ Отмена</a>
            </form>
        </div>
        </body>
        </html>
        FORM;
    }
}
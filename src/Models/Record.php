<?php
namespace Crud\Models;

class Record
{
    private \PDO $pdo;
    private const PER_PAGE = 10;

    public function __construct()
    {
        $dsn = 'mysql:dbname=is231;host=127.0.0.1';
        $user = 'root';
        $pass = '';
        
        $this->pdo = new \PDO($dsn, $user, $pass);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
    }

    public function loadData(int $page = 1): array
    {
        $offset = ($page - 1) * self::PER_PAGE;
        $stmt = $this->pdo->prepare("SELECT * FROM products ORDER BY id_product DESC LIMIT ? OFFSET ?");
        $stmt->bindValue(1, self::PER_PAGE, \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalPages(): int
    {
        $count = $this->pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        return (int) ceil($count / self::PER_PAGE);
    }

    public function getTotalCount(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    public function delete(string $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id_product = ?");
        $stmt->execute([$id]);
    }

    public function loadRecord(string $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id_product = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function saveRecord(string $id = null): void
    {
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'image'       => trim($_POST['image'] ?? ''),
            'price'       => (float) ($_POST['price'] ?? 0)
        ];

        if ($id) {
            $stmt = $this->pdo->prepare("UPDATE products SET name=?, description=?, image=?, price=? WHERE id_product = ?");
            $stmt->execute([$data['name'], $data['description'], $data['image'], $data['price'], $id]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO products (name, description, image, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$data['name'], $data['description'], $data['image'], $data['price']]);
        }
    }
}
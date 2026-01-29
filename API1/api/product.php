<?php

class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM product");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($naam, $prijs)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO product (naam, prijs) VALUES (:naam, :prijs)"
        );
        return $stmt->execute([
            ':naam' => $naam,
            ':prijs' => $prijs
        ]);
    }

    public function update($id, $naam, $prijs)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE product SET naam = :naam, prijs = :prijs WHERE id = :id"
        );
        $stmt->execute([
            ':id' => $id,
            ':naam' => $naam,
            ':prijs' => $prijs
        ]);
        return $stmt->rowCount();
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM product WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}

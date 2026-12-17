<?php

namespace app\models;

use PDO;
class produits
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function produits_par_categorie(int $idCategorie): array
    {
        $stmt = $this->db->prepare("SELECT * FROM produit WHERE categorie_id = ?");
        $stmt->execute([$idCategorie]);
        return $stmt->fetchAll();
    }

    public function fiche_produit(int $idProduit): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM produit WHERE id = ?");
        $stmt->execute([$idProduit]);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }
}

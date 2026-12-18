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

    public function liste_produits(): array
    {
        return $this->db->query('SELECT p.id , p.nom , p.prix , p.description , p.note, p.photo , p.categorie_id , c.nom as nom_categorie FROM produit p JOIN categorie c ON c.id=p.categorie_id')->fetchAll();
    }

    public function produits_par_categorie(int $idCategorie): array
    {
        $stmt = $this->db->prepare("SELECT * FROM produit WHERE categorie_id = ?");
        $stmt->execute([$idCategorie]);
        return $stmt->fetchAll();
    }

    public function save(String $nom , float $prix, String $description, int $note, String $photo , int $categorie_id): void {
        $stmt = $this->db->prepare("INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (? , ? , ? , ? , ? , ? ) ");
        $stmt->execute([$nom , $prix, $description, $note, $photo , $categorie_id]);
    }
    public function fiche_produit(int $idProduit): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM produit WHERE id = ?");
        $stmt->execute([$idProduit]);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }
}

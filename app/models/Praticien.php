<?php
namespace App\Models;

use Core\Model;

class Praticien extends Model
{
    public function findAll(): array
    {
        return $this->db->query(
            "SELECT pra_num, pra_nom, pra_prenom, pra_adresse, pra_cp, pra_ville, pra_coefconfiance
             FROM PRATICIEN ORDER BY pra_nom"
        )->fetchAll();
    }
    public function findAllBasic(): array
    {
        return $this->db->query(
            "SELECT pra_num, pra_nom, pra_ville FROM PRATICIEN ORDER BY pra_nom, pra_ville"
        )->fetchAll();
    }
    public function findAllForDropdown(): array
    {
        return $this->db->query(
            "SELECT pra_num, pra_nom, pra_prenom FROM PRATICIEN ORDER BY pra_nom, pra_prenom"
        )->fetchAll();
    }
    public function findAllPublic(): array
    {
        return $this->db->query(
            "SELECT pra_nom, pra_ville, pra_coefconfiance FROM PRATICIEN ORDER BY pra_nom"
        )->fetchAll();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO PRATICIEN (pra_nom, pra_prenom, pra_adresse, pra_cp, pra_ville, pra_coefconfiance)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['pra_nom'],
            $data['pra_prenom'],
            $data['pra_adresse'],
            $data['pra_cp'],
            $data['pra_ville'],
            $data['pra_coefconfiance'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM PRATICIEN WHERE pra_num = ?");
        $stmt->execute([$id]);
    }
    public function findLastVisits(string $matricule, bool $isAdmin, string $role, string $userRegion = ''): array
    {
        $params = [];

        if ($isAdmin && $role === 'délégué régional') {
            $query = "
                SELECT p.pra_num, p.pra_nom, p.pra_ville, MAX(rv.rap_date) AS derniere_visite
                FROM PRATICIEN p
                LEFT JOIN (
                    SELECT rv_inner.rap_date, rv_inner.pra_num
                    FROM RAPPORT_VISITE rv_inner
                    JOIN VISITEUR v ON rv_inner.vis_matricule = v.vis_matricule
                    WHERE v.reg_code = ?
                ) AS rv ON p.pra_num = rv.pra_num
                GROUP BY p.pra_num, p.pra_nom, p.pra_ville
                ORDER BY p.pra_nom";
            $params[] = $userRegion;
        } elseif (!$isAdmin) {
            $query = "
                SELECT p.pra_num, p.pra_nom, p.pra_ville, MAX(rv.rap_date) AS derniere_visite
                FROM PRATICIEN p
                LEFT JOIN RAPPORT_VISITE rv ON p.pra_num = rv.pra_num AND rv.vis_matricule = ?
                GROUP BY p.pra_num, p.pra_nom, p.pra_ville
                ORDER BY p.pra_nom";
            $params[] = $matricule;
        } else {
            $query = "
                SELECT p.pra_num, p.pra_nom, p.pra_ville, MAX(rv.rap_date) AS derniere_visite
                FROM PRATICIEN p
                LEFT JOIN RAPPORT_VISITE rv ON p.pra_num = rv.pra_num
                GROUP BY p.pra_num, p.pra_nom, p.pra_ville
                ORDER BY p.pra_nom";
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}

<?php
namespace App\Models;

use Core\Model;

class Medicament extends Model
{
    public function findAll(): array
    {
        return $this->db->query("
            SELECT m.med_depotlegal, m.med_nomcommercial, m.med_effets, m.med_contreindic,
                   f.fam_libelle
            FROM MEDICAMENT m
            LEFT JOIN FAMILLE f ON m.fam_code = f.fam_code
            ORDER BY m.med_nomcommercial
        ")->fetchAll();
    }
    public function findAllBasic(): array
    {
        return $this->db->query(
            "SELECT med_depotlegal, med_nomcommercial FROM MEDICAMENT ORDER BY med_nomcommercial"
        )->fetchAll();
    }
    public function findAllWithComposition(): array
    {
        return $this->db->query(
            "SELECT med_depotlegal, med_nomcommercial, med_composition
             FROM MEDICAMENT ORDER BY med_nomcommercial"
        )->fetchAll();
    }
    public function findAllFamilies(): array
    {
        return $this->db->query(
            "SELECT fam_code, fam_libelle FROM FAMILLE ORDER BY fam_libelle"
        )->fetchAll();
    }
    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO MEDICAMENT
             (med_depotlegal, med_nomcommercial, med_composition, med_effets, med_contreindic, fam_code)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['med_depotlegal'],
            $data['med_nomcommercial'],
            $data['med_composition'],
            $data['med_effets'],
            $data['med_contreindic'],
            $data['fam_code'],
        ]);
    }

    public function delete(string $depotLegal): void
    {
        $stmt = $this->db->prepare("DELETE FROM MEDICAMENT WHERE med_depotlegal = ?");
        $stmt->execute([$depotLegal]);
    }
}

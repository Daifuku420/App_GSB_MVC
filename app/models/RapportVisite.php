<?php
namespace App\Models;

use Core\Model;

class RapportVisite extends Model
{
    public function countThisMonth(string $matricule): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM RAPPORT_VISITE rv
            WHERE rv.vis_matricule = ?
              AND EXTRACT(MONTH FROM rap_date) = EXTRACT(MONTH FROM NOW())
              AND EXTRACT(YEAR  FROM rap_date) = EXTRACT(YEAR  FROM NOW())
        ");
        $stmt->execute([$matricule]);
        return (int) $stmt->fetchColumn();
    }

    public function countThisYear(string $matricule): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM RAPPORT_VISITE rv
            WHERE rv.vis_matricule = ?
              AND EXTRACT(YEAR FROM rap_date) = EXTRACT(YEAR FROM NOW())
        ");
        $stmt->execute([$matricule]);
        return (int) $stmt->fetchColumn();
    }

    public function getAverageConfidence(string $matricule): string
    {
        $stmt = $this->db->prepare("
            SELECT AVG(p.pra_coefconfiance)
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num = p.pra_num
            WHERE rv.vis_matricule = ?
        ");
        $stmt->execute([$matricule]);
        $val = $stmt->fetchColumn();
        return $val ? (string) round((float) $val, 1) : 'N/A';
    }

    public function getLastVisitDate(string $matricule): string|false
    {
        $stmt = $this->db->prepare("
            SELECT MAX(rap_date)
            FROM RAPPORT_VISITE
            WHERE vis_matricule = ?
        ");
        $stmt->execute([$matricule]);
        return $stmt->fetchColumn();
    }
    public function findByUser(string $matricule, array $filters = []): array
    {
        $sql = "
            SELECT rv.rap_num, rv.rap_date, rv.rap_motif, rv.rap_bilan, rv.rap_coefconfiance,
                   p.pra_nom, p.pra_ville, v.vis_nom, v.vis_prenom
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num = p.pra_num
            JOIN VISITEUR  v ON rv.vis_matricule = v.vis_matricule
            WHERE rv.vis_matricule = ?";
        $params = [$matricule];

        if (!empty($filters['pra_num'])) {
            $sql .= " AND rv.pra_num = ?";
            $params[] = $filters['pra_num'];
        }
        if (!empty($filters['date_debut'])) {
            $sql .= " AND rv.rap_date >= ?";
            $params[] = $filters['date_debut'];
        }
        if (!empty($filters['date_fin'])) {
            $sql .= " AND rv.rap_date <= ?";
            $params[] = $filters['date_fin'];
        }

        $sql .= " ORDER BY rv.rap_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function findAll(array $filters = []): array
    {
        $sql = "
            SELECT rv.rap_num, rv.rap_date, rv.rap_motif, rv.rap_bilan, rv.rap_coefconfiance,
                   p.pra_nom, p.pra_ville, v.vis_nom, v.vis_prenom
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num = p.pra_num
            JOIN VISITEUR  v ON rv.vis_matricule = v.vis_matricule";
        $params = [];
        $where  = [];

        if (!empty($filters['vis_matricule'])) {
            $where[]  = "v.vis_matricule = ?";
            $params[] = $filters['vis_matricule'];
        }
        if (!empty($filters['reg_code'])) {
            $where[]  = "v.reg_code = ?";
            $params[] = $filters['reg_code'];
        }
        if (!empty($filters['pra_num'])) {
            $where[]  = "rv.pra_num = ?";
            $params[] = $filters['pra_num'];
        }
        if (!empty($filters['date_debut'])) {
            $where[]  = "rv.rap_date >= ?";
            $params[] = $filters['date_debut'];
        }
        if (!empty($filters['date_fin'])) {
            $where[]  = "rv.rap_date <= ?";
            $params[] = $filters['date_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY rv.rap_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function findByRegion(string $regCode, array $filters = []): array
    {
        $sql = "
            SELECT rv.rap_num, rv.rap_date, rv.rap_motif, rv.rap_bilan,
                   p.pra_nom, p.pra_ville, v.vis_nom, v.vis_prenom, r.reg_nom
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num = p.pra_num
            JOIN VISITEUR  v ON rv.vis_matricule = v.vis_matricule
            JOIN REGION    r ON v.reg_code = r.reg_code
            WHERE v.reg_code = ?";
        $params = [$regCode];

        if (!empty($filters['date_debut'])) {
            $sql .= " AND rv.rap_date >= ?";
            $params[] = $filters['date_debut'];
        }
        if (!empty($filters['date_fin'])) {
            $sql .= " AND rv.rap_date <= ?";
            $params[] = $filters['date_fin'];
        }

        $sql .= " ORDER BY rv.rap_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("
            SELECT rv.*, p.pra_nom, p.pra_prenom, p.pra_ville,
                   v.vis_nom, v.vis_prenom, v.reg_code
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num  = p.pra_num
            JOIN VISITEUR  v ON rv.vis_matricule = v.vis_matricule
            WHERE rv.rap_num = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findEchantillonsByRapport(int $rapNum): array
    {
        $stmt = $this->db->prepare("
            SELECT m.med_nomcommercial, o.off_qte
            FROM OFFRIR o
            JOIN MEDICAMENT m ON o.med_depotlegal = m.med_depotlegal
            WHERE o.rap_num = ?
        ");
        $stmt->execute([$rapNum]);
        return $stmt->fetchAll();
    }
    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                INSERT INTO RAPPORT_VISITE
                    (vis_matricule, pra_num, rap_date, rap_bilan, rap_motif, rap_coefconfiance)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['vis_matricule'],
                $data['pra_num'],
                $data['rap_date'],
                $data['rap_bilan'],
                $data['rap_motif'],
                $data['rap_coefconfiance'],
            ]);
            $rapNum = (int) $this->db->lastInsertId();

            if (!empty($data['echantillons'])) {
                $stmtOffrir = $this->db->prepare(
                    "INSERT INTO OFFRIR (rap_num, med_depotlegal, off_qte) VALUES (?, ?, ?)"
                );
                foreach ($data['echantillons'] as $medId) {
                    $stmtOffrir->execute([$rapNum, $medId, 1]);
                }
            }

            $this->db->commit();
            return $rapNum;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function findEchantillons(array $filters = []): array
    {
        $sql = "
            SELECT v.vis_nom  AS visiteur_nom,
                   v.vis_prenom AS visiteur_prenom,
                   p.pra_nom  AS praticien_nom,
                   p.pra_prenom AS praticien_prenom,
                   m.med_nomcommercial,
                   o.off_qte,
                   rv.rap_date,
                   rv.rap_num
            FROM OFFRIR o
            JOIN RAPPORT_VISITE rv ON o.rap_num        = rv.rap_num
            JOIN VISITEUR       v  ON rv.vis_matricule = v.vis_matricule
            JOIN PRATICIEN      p  ON rv.pra_num       = p.pra_num
            JOIN MEDICAMENT     m  ON o.med_depotlegal = m.med_depotlegal";
        $params = [];
        $where  = [];

        if (!empty($filters['date_debut']))     { $where[] = "rv.rap_date >= ?";   $params[] = $filters['date_debut']; }
        if (!empty($filters['date_fin']))        { $where[] = "rv.rap_date <= ?";   $params[] = $filters['date_fin']; }
        if (!empty($filters['vis_matricule']))   { $where[] = "v.vis_matricule = ?"; $params[] = $filters['vis_matricule']; }
        if (!empty($filters['pra_num']))         { $where[] = "p.pra_num = ?";      $params[] = $filters['pra_num']; }
        if (!empty($filters['med_depotlegal']))  { $where[] = "m.med_depotlegal = ?"; $params[] = $filters['med_depotlegal']; }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY rv.rap_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function findForCsv(): array
    {
        return $this->db->query("
            SELECT v.vis_matricule, v.vis_nom, v.vis_prenom,
                   p.pra_nom, p.pra_prenom,
                   rv.rap_motif
            FROM RAPPORT_VISITE rv
            JOIN VISITEUR  v ON rv.vis_matricule = v.vis_matricule
            JOIN PRATICIEN p ON rv.pra_num       = p.pra_num
        ")->fetchAll();
    }
}

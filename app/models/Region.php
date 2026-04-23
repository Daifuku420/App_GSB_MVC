<?php
namespace App\Models;

use Core\Model;

class Region extends Model
{
    public function findAll(): array
    {
        return $this->db->query(
            "SELECT reg_code, reg_nom FROM REGION ORDER BY reg_nom"
        )->fetchAll();
    }
    public function findBySectorOfUser(string $matricule): array
    {
        $stmt = $this->db->prepare("
            SELECT r.reg_code, r.reg_nom
            FROM REGION r
            WHERE r.sec_code = (
                SELECT r_user.sec_code
                FROM REGION r_user
                JOIN VISITEUR v_user ON r_user.reg_code = v_user.reg_code
                WHERE v_user.vis_matricule = ?
            )
            ORDER BY r.reg_nom
        ");
        $stmt->execute([$matricule]);
        return $stmt->fetchAll();
    }
}

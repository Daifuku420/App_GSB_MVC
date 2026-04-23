<?php
namespace App\Models;

use Core\Model;

class Visiteur extends Model
{
    public function findByMatricule(string $matricule): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM VISITEUR WHERE vis_matricule = ?");
        $stmt->execute([$matricule]);
        return $stmt->fetch();
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT vis_matricule, vis_prenom, vis_nom FROM VISITEUR WHERE vis_email = ?"
        );
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public function findAll(): array
    {
        $stmt = $this->db->prepare("
            SELECT v.vis_matricule, v.vis_nom, v.vis_prenom, v.vis_role, r.reg_nom
            FROM VISITEUR v
            LEFT JOIN REGION r ON v.reg_code = r.reg_code
            WHERE v.vis_role != 'responsable de secteur'
            ORDER BY v.vis_nom, v.vis_prenom
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findAllNonAdmin(): array
    {
        $stmt = $this->db->query(
            "SELECT vis_matricule, vis_nom, vis_prenom FROM VISITEUR
             WHERE vis_role != 'responsable de secteur'
             ORDER BY vis_nom, vis_prenom"
        );
        return $stmt->fetchAll();
    }

    public function getRegionCode(string $matricule): string|false
    {
        $stmt = $this->db->prepare("SELECT reg_code FROM VISITEUR WHERE vis_matricule = ?");
        $stmt->execute([$matricule]);
        return $stmt->fetchColumn();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO VISITEUR
             (vis_matricule, vis_nom, vis_prenom, vis_adresse, vis_cp, vis_ville,
              vis_dateembauche, vis_role, reg_code, vis_password)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['matricule'],
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['cp'],
            $data['ville'],
            $data['date_embauche'],
            $data['role'],
            $data['reg_code'],
            password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
    }

    public function update(string $matricule, array $data): void
    {
        $stmt = $this->db->prepare(
            "UPDATE VISITEUR SET
             vis_nom = ?, vis_prenom = ?, vis_adresse = ?, vis_cp = ?, vis_ville = ?,
             vis_dateembauche = ?, vis_role = ?, reg_code = ?
             WHERE vis_matricule = ?"
        );
        $stmt->execute([
            $data['nom'], $data['prenom'], $data['adresse'], $data['cp'], $data['ville'],
            $data['date_embauche'], $data['role'], $data['reg_code'],
            $matricule,
        ]);
    }

    public function updateProfile(string $matricule, string $nom, string $prenom): void
    {
        $stmt = $this->db->prepare(
            "UPDATE VISITEUR SET vis_nom = ?, vis_prenom = ? WHERE vis_matricule = ?"
        );
        $stmt->execute([$nom, $prenom, $matricule]);
    }

    public function updatePassword(string $matricule, string $newPassword): void
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "UPDATE VISITEUR SET vis_password = ? WHERE vis_matricule = ?"
        );
        $stmt->execute([$hash, $matricule]);
    }
    public function delete(string $matricule): int
    {
        $stmt = $this->db->prepare(
            "DELETE FROM VISITEUR WHERE vis_matricule = ? AND vis_role != 'responsable de secteur'"
        );
        $stmt->execute([$matricule]);
        return $stmt->rowCount();
    }

    public function setResetToken(string $matricule, string $token, string $expiry): void
    {
        $stmt = $this->db->prepare(
            "UPDATE VISITEUR SET reset_token = ?, reset_token_expiry = ? WHERE vis_matricule = ?"
        );
        $stmt->execute([$token, $expiry, $matricule]);
    }
}

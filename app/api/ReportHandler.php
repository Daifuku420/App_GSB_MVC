<?php
namespace App\Api;

use PDO;
use InvalidArgumentException;

class ReportHandler
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @param string|null $matricule
     * @return array
     * @throws InvalidArgumentException
     */
    public function getReportsByMatricule(?string $matricule): array
    {
        if (empty($matricule)) {
            throw new InvalidArgumentException("Missing 'matricule' in POST body", 400);
        }

        $stmt = $this->pdo->prepare("
            SELECT 
                rv.rap_num, 
                rv.rap_date, 
                rv.rap_motif, 
                rv.rap_bilan, 
                p.pra_nom, 
                p.pra_prenom,
                p.pra_ville
            FROM RAPPORT_VISITE rv
            JOIN PRATICIEN p ON rv.pra_num = p.pra_num
            WHERE rv.vis_matricule = ?
            ORDER BY rv.rap_date DESC
        ");
        
        $stmt->execute([$matricule]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
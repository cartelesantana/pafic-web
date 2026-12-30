<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use PDO;

final class OffreRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(bool $onlyOpen = false): array
    {
        $sql = 'SELECT * FROM offres_emploi';
        if ($onlyOpen) {
            $sql .= " WHERE statut = 'Ouvert'";
        }
        $sql .= ' ORDER BY created_at DESC, id DESC';

        $rows = $this->pdo->query($sql)->fetchAll();

        return array_map(static function (array $row): array {
            $missions = json_decode((string) ($row['missions_json'] ?? '[]'), true);
            $profil   = json_decode((string) ($row['profil_json'] ?? '[]'), true);
            $row['missions'] = is_array($missions) ? $missions : [];
            $row['profil']   = is_array($profil) ? $profil : [];
            return $row;
        }, $rows);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM offres_emploi WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['missions'] = json_decode((string) ($row['missions_json'] ?? '[]'), true) ?: [];
        $row['profil']   = json_decode((string) ($row['profil_json'] ?? '[]'), true) ?: [];
        return $row;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO offres_emploi
                (reference, titre, departement, site, contrat, date_limite, statut, resume, missions_json, profil_json)
                VALUES
                (:reference, :titre, :departement, :site, :contrat, :date_limite, :statut, :resume, :missions_json, :profil_json)';

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'reference'     => $data['reference'],
            'titre'         => $data['titre'],
            'departement'   => $data['departement'],
            'site'          => $data['site'],
            'contrat'       => $data['contrat'],
            'date_limite'   => $data['date_limite'],
            'statut'        => $data['statut'],
            'resume'        => $data['resume'],
            'missions_json' => json_encode($data['missions'], JSON_UNESCAPED_UNICODE),
            'profil_json'   => json_encode($data['profil'], JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE offres_emploi SET
                    reference = :reference,
                    titre = :titre,
                    departement = :departement,
                    site = :site,
                    contrat = :contrat,
                    date_limite = :date_limite,
                    statut = :statut,
                    resume = :resume,
                    missions_json = :missions_json,
                    profil_json = :profil_json
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id'            => $id,
            'reference'     => $data['reference'],
            'titre'         => $data['titre'],
            'departement'   => $data['departement'],
            'site'          => $data['site'],
            'contrat'       => $data['contrat'],
            'date_limite'   => $data['date_limite'],
            'statut'        => $data['statut'],
            'resume'        => $data['resume'],
            'missions_json' => json_encode($data['missions'], JSON_UNESCAPED_UNICODE),
            'profil_json'   => json_encode($data['profil'], JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM offres_emploi WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /** @return array<int, array<string, mixed>> */
    public function getCandidatures(): array
    {
        return $this->pdo->query(
            'SELECT * FROM candidatures ORDER BY created_at DESC, id DESC'
        )->fetchAll();
    }

    public function saveCandidature(array $data): bool
    {
        $sql = 'INSERT INTO candidatures
                (offre_id, reference_offre, nom, email, telephone, cv_fichier, message)
                VALUES
                (:offre_id, :reference_offre, :nom, :email, :telephone, :cv_fichier, :message)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
}
<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use PDO;
use RuntimeException;

class OffreRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Retourne toutes les offres (ou uniquement celles au statut "Ouvert").
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(bool $onlyOpen = false): array
    {
        $sql = 'SELECT id, reference, titre, departement, site, contrat, date_limite, statut, resume, missions_json, profil_json, created_at, updated_at
                FROM offres_emploi';

        if ($onlyOpen) {
            $sql .= " WHERE statut = 'Ouvert'";
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'hydrateOffre'], $rows);
    }

    /**
     * Récupère une offre par son identifiant.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, reference, titre, departement, site, contrat, date_limite, statut, resume, missions_json, profil_json, created_at, updated_at
             FROM offres_emploi
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $this->hydrateOffre($row) : null;
    }

    /**
     * Crée une nouvelle offre d'emploi et retourne son identifiant.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $missions = $this->normalizeStringList($data['missions'] ?? []);
        $profil   = $this->normalizeStringList($data['profil'] ?? []);

        $stmt = $this->pdo->prepare(
            'INSERT INTO offres_emploi
                (reference, titre, departement, site, contrat, date_limite, statut, resume, missions_json, profil_json)
             VALUES
                (:reference, :titre, :departement, :site, :contrat, :date_limite, :statut, :resume, :missions_json, :profil_json)'
        );

        $stmt->execute([
            ':reference'     => trim((string) ($data['reference'] ?? '')),
            ':titre'         => trim((string) ($data['titre'] ?? '')),
            ':departement'   => trim((string) ($data['departement'] ?? 'Général')),
            ':site'          => trim((string) ($data['site'] ?? 'Yaoundé')),
            ':contrat'       => trim((string) ($data['contrat'] ?? 'CDI')),
            ':date_limite'   => $this->normalizeDate((string) ($data['date_limite'] ?? '')),
            ':statut'        => $this->normalizeStatut((string) ($data['statut'] ?? 'Ouvert')),
            ':resume'        => trim((string) ($data['resume'] ?? '')),
            ':missions_json' => json_encode($missions, JSON_UNESCAPED_UNICODE),
            ':profil_json'   => json_encode($profil, JSON_UNESCAPED_UNICODE),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Met à jour une offre existante.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $missions = $this->normalizeStringList($data['missions'] ?? []);
        $profil   = $this->normalizeStringList($data['profil'] ?? []);

        $stmt = $this->pdo->prepare(
            'UPDATE offres_emploi
             SET reference     = :reference,
                 titre         = :titre,
                 departement   = :departement,
                 site          = :site,
                 contrat       = :contrat,
                 date_limite   = :date_limite,
                 statut        = :statut,
                 resume        = :resume,
                 missions_json = :missions_json,
                 profil_json   = :profil_json
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id'            => $id,
            ':reference'     => trim((string) ($data['reference'] ?? '')),
            ':titre'         => trim((string) ($data['titre'] ?? '')),
            ':departement'   => trim((string) ($data['departement'] ?? 'Général')),
            ':site'          => trim((string) ($data['site'] ?? 'Yaoundé')),
            ':contrat'       => trim((string) ($data['contrat'] ?? 'CDI')),
            ':date_limite'   => $this->normalizeDate((string) ($data['date_limite'] ?? '')),
            ':statut'        => $this->normalizeStatut((string) ($data['statut'] ?? 'Ouvert')),
            ':resume'        => trim((string) ($data['resume'] ?? '')),
            ':missions_json' => json_encode($missions, JSON_UNESCAPED_UNICODE),
            ':profil_json'   => json_encode($profil, JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * Change uniquement le statut d'une offre ("Ouvert" / "Clôturé").
     */
    public function updateStatut(int $id, string $statut): bool
    {
        $stmt = $this->pdo->prepare('UPDATE offres_emploi SET statut = :statut WHERE id = :id');
        return $stmt->execute([
            ':id'     => $id,
            ':statut' => $this->normalizeStatut($statut),
        ]);
    }

    /**
     * Supprime une offre par son identifiant.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM offres_emploi WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Enregistre une candidature et retourne son identifiant.
     *
     * @param array<string, mixed> $data
     */
    public function saveCandidature(array $data): int
    {
        $offreId = isset($data['offre_id']) && $data['offre_id'] !== '' ? (int) $data['offre_id'] : null;

        $stmt = $this->pdo->prepare(
            'INSERT INTO candidatures
                (offre_id, reference_offre, nom, email, telephone, cv_fichier, message)
             VALUES
                (:offre_id, :reference_offre, :nom, :email, :telephone, :cv_fichier, :message)'
        );

        $stmt->execute([
            ':offre_id'        => $offreId,
            ':reference_offre' => trim((string) ($data['reference_offre'] ?? 'Candidature spontanée')),
            ':nom'             => trim((string) ($data['nom'] ?? '')),
            ':email'           => trim((string) ($data['email'] ?? '')),
            ':telephone'       => trim((string) ($data['telephone'] ?? '')),
            ':cv_fichier'      => $data['cv_fichier'] ?? null,
            ':message'         => $data['message'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Liste toutes les candidatures avec les informations de l'offre liée.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCandidatures(): array
    {
        $sql = 'SELECT c.id, c.offre_id, c.reference_offre, c.nom, c.email, c.telephone,
                       c.cv_fichier, c.message, c.created_at,
                       o.titre AS offre_titre, o.departement AS offre_departement, o.site AS offre_site
                FROM candidatures c
                LEFT JOIN offres_emploi o ON o.id = c.offre_id
                ORDER BY c.created_at DESC, c.id DESC';

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un dossier complet de candidature par identifiant.
     *
     * @return array<string, mixed>|null
     */
    public function findCandidatureById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.id, c.offre_id, c.reference_offre, c.nom, c.email, c.telephone,
                    c.cv_fichier, c.message, c.created_at,
                    o.titre AS offre_titre, o.departement AS offre_departement,
                    o.site AS offre_site, o.contrat AS offre_contrat
             FROM candidatures c
             LEFT JOIN offres_emploi o ON o.id = c.offre_id
             WHERE c.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    /**
     * Supprime une candidature par identifiant.
     */
    public function deleteCandidature(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM candidatures WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function hydrateOffre(array $row): array
    {
        $missions = json_decode((string) ($row['missions_json'] ?? '[]'), true);
        $profil   = json_decode((string) ($row['profil_json'] ?? '[]'), true);

        $row['missions'] = is_array($missions) ? array_values(array_map('strval', $missions)) : [];
        $row['profil']   = is_array($profil) ? array_values(array_map('strval', $profil)) : [];

        return $row;
    }

    /**
     * Accepte un tableau ou une chaîne multiligne et retourne une liste propre.
     *
     * @param mixed $raw
     * @return array<int, string>
     */
    private function normalizeStringList(mixed $raw): array
    {
        if (is_array($raw)) {
            $lines = array_map(static fn($v): string => trim((string) $v), $raw);
        } else {
            $lines = preg_split('/\R+/', (string) $raw) ?: [];
            $lines = array_map(static fn(string $line): string => trim(ltrim($line, "-•* \t")), $lines);
        }

        return array_values(array_filter($lines, static fn(string $line): bool => $line !== ''));
    }

    private function normalizeStatut(string $statut): string
    {
        return in_array($statut, ['Ouvert', 'Clôturé', 'Cloture'], true)
            ? ($statut === 'Cloture' ? 'Clôturé' : $statut)
            : 'Ouvert';
    }

    private function normalizeDate(string $date): string
    {
        $trimmed = trim($date);
        if ($trimmed === '') {
            throw new RuntimeException('La date limite est obligatoire.');
        }
        return $trimmed;
    }
}
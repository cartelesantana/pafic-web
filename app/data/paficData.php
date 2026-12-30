<?php
declare(strict_types=1);

namespace App\Data;

final class PaficData
{
    public static function getNavigation(): array
    {
        return [
            ['label' => 'Accueil', 'url' => 'index.php'],
            ['label' => 'Entreprise', 'url' => 'a-propos.php'],
            ['label' => 'Secteurs', 'url' => 'secteurs.php'],
            ['label' => 'Production', 'url' => 'production.php'],
            ['label' => 'Points de vente', 'url' => 'points-de-vente.php'],
            ['label' => 'Contact', 'url' => 'contact.php'],
            ['label' => 'Carriere', 'url' => 'carrieres.php'],
        ];
    }

    public static function getSecteurs(): array
    {
        return [
            [
                'id' => 'agro-industrie',
                'titre' => 'Transformation & Agro-industrie',
                'resume' => 'Transformation industrielle de matières premières locales selon des standards rigoureux d’hygiène et de traçabilité.',
                'details' => 'Nos chaînes de transformation assurent une qualité constante, du contrôle des intrants jusqu’au conditionnement final destiné aux ménages et professionnels.',
                'points_cles' => ['Contrôle qualité continu', 'Valorisation des filières locales', 'Conditionnement sécurisé'],
                'lien' => 'secteurs.php#agro-industrie',
            ],
            [
                'id' => 'boulangerie-patisserie',
                'titre' => 'Boulangerie, Pâtisserie & Farines Composées',
                'resume' => 'Production quotidienne de pains, viennoiseries et produits élaborés intégrant des farines composées de qualité.',
                'details' => 'Un savoir-faire artisanal allié à des équipements modernes pour offrir chaque jour des produits frais dans l’ensemble de nos boutiques.',
                'points_cles' => ['Cuisson fraîche quotidienne', 'Recettes à base de farine de manioc', 'Normes d’hygiène strictes'],
                'lien' => 'secteurs.php#boulangerie-patisserie',
            ],
            [
                'id' => 'distribution-proximite',
                'titre' => 'Distribution & Réseau de Proximité',
                'resume' => 'Approvisionnement régulier et vente directe via un réseau maillé de points de vente urbains.',
                'details' => 'Grâce à une logistique intégrée, nos points de vente sont approvisionnés en continu afin de garantir disponibilité et fraîcheur aux consommateurs.',
                'points_cles' => ['Logistique intégrée', 'Réseau multi-quartiers', 'Service client de proximité'],
                'lien' => 'secteurs.php#distribution-proximite',
            ],
        ];
    }

    public static function getUnites(): array
    {
        return [
            [
                'nom' => 'Usine & Site Industriel PAFIC — Leboudi',
                'zone' => 'Leboudi (Site Industriel — Hors Point de Vente)',
                'statut' => 'Opérationnel',
                'capacite' => 'Production industrielle, raffinerie & coordination logistique',
                'description' => 'Site de production principal situé à Leboudi. Ce site n’est pas un point de vente au détail : il assure la fabrication, le contrôle qualité et l’approvisionnement des boutiques.',
            ],
            [
                'nom' => 'Unité Centrale de Boulangerie & Viennoiserie',
                'zone' => 'Yaoundé',
                'statut' => 'Opérationnel',
                'capacite' => 'Fournées quotidiennes multi-gammes',
                'description' => 'Atelier équipé de fours rotatifs haute capacité et de lignes de pétrissage dédiées aux pains spéciaux et produits composites.',
            ],
            [
                'nom' => 'Plateforme Logistique & Expédition',
                'zone' => 'Yaoundé · Réseau Urbain',
                'statut' => 'Actif 7j/7',
                'capacite' => 'Flotte de livraison dédiée',
                'description' => 'Gestion des flux sortants, préparation des commandes par boutique et suivi des stocks en temps réel.',
            ],
        ];
    }

    /**
     * Site industriel de Leboudi : traité séparément des points de vente.
     */
    public static function getUsineLeboudi(): array
    {
        return [
            'id' => 'usine-leboudi',
            'type' => 'usine',
            'nom' => 'Usine PAFIC SARL — Leboudi',
            'quartier' => 'Leboudi',
            'adresse' => 'Zone Industrielle de Leboudi (Site de production — pas un point de vente)',
            'horaires' => 'Site industriel · Accueil sur rendez-vous / logistique',
            'telephone' => '+237 6 00 00 00 00',
            'lat' => 3.909143,
            'lng' => 11.448848,
            'note_exception' => 'Exception : le site de Leboudi est notre usine de production et non un point de vente grand public.',
            'images' => [
                'assets/img/usine/leboudi-usine-1.jpg',
                'assets/img/usine/leboudi-usine-2.jpg',
            ],
        ];
    }

    /**
     * Liste officielle des 15 points de vente PAFIC SARL.
     */
    public static function getPointsDeVente(): array
    {
        $rawPoints = [
            ['Mbandjock', 'Centre Mbandjock', 'Mbandjock, axe principal', 4.4510, 12.8980, 'mbandjock'],
            ['Melen', 'Melen, Yaoundé', 'Carrefour Melen, Yaoundé', 3.8645, 11.4970, 'melen'],
            ['Biyem-Assi', 'Biyem-Assi, Yaoundé', 'Rond-point Biyem-Assi, Yaoundé', 3.8412, 11.4880, 'biyem-assi'],
            ['Carrefour IPTEC', 'Carrefour IPTEC, Yaoundé', 'Carrefour IPTEC, Yaoundé', 3.8765, 11.5160, 'iptec'],
            ['Carrefour de l’Amitié', 'Carrefour de l’Amitié, Yaoundé', 'Carrefour de l’Amitié, Yaoundé', 3.8678, 11.5015, 'amitie'],
            ['Awae', 'Awae, Yaoundé', 'Axe Awae, Yaoundé', 3.8350, 11.5450, 'awae'],
            ['Mvog-Mbi', 'Mvog-Mbi, Yaoundé', 'Carrefour Mvog-Mbi, Yaoundé', 3.8540, 11.5235, 'mvog-mbi'],
            ['Tsinga Village', 'Tsinga Village, Yaoundé', 'Tsinga Village, Yaoundé', 3.8920, 11.5025, 'tsinga'],
            ['Chapelle Ngousso', 'Ngousso, Yaoundé', 'Chapelle Ngousso, Yaoundé', 3.8955, 11.5260, 'chapelle-ngousso'],
            ['Fabrique Ngousso', 'Ngousso, Yaoundé', 'Fabrique Ngousso, Yaoundé', 3.8980, 11.5295, 'fabrique-ngousso'],
            ['Terminus', 'Terminus, Yaoundé', 'Zone Terminus, Yaoundé', 3.8610, 11.5120, 'terminus'],
            ['Liberté', 'Liberté, Yaoundé', 'Lieu-dit Liberté, Yaoundé', 3.8590, 11.4930, 'liberte'],
            ['Boulevard', 'Boulevard, Yaoundé', 'Axe Boulevard, Yaoundé', 3.8715, 11.5190, 'boulevard'],
            ['Béatitude', 'Béatitude, Yaoundé', 'Quartier Béatitude, Yaoundé', 3.8790, 11.5240, 'beatitude'],
            ['Nkomkana', 'Nkomkana, Yaoundé', 'Quartier Nkomkana, Yaoundé', 3.8840, 11.5140, 'nkomkana'],
        ];

        $points = [];
        foreach ($rawPoints as $index => $item) {
            $id = $index + 1;
            [$lieu, $quartier, $adresse, $lat, $lng, $slug] = $item;
            $points[] = [
                'id' => $id,
                'type' => 'point_de_vente',
                'nom' => 'Point de Vente PAFIC — ' . $lieu,
                'quartier' => $quartier,
                'adresse' => $adresse,
                'horaires' => 'Tous les jours : 06h30 - 21h00',
                'telephone' => '+237 6 00 00 00 ' . str_pad((string) $id, 2, '0', STR_PAD_LEFT),
                'lat' => $lat,
                'lng' => $lng,
                'images' => [
                    'assets/img/pdv/' . $slug . '-1.jpg',
                    'assets/img/pdv/' . $slug . '-2.jpg',
                ],
            ];
        }

        return $points;
    }
}
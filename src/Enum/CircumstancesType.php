<?php

namespace App\Enum;

enum CircumstancesType: string
{
    case EN_STATIONNEMENT = 'en_stationnement'; // 1. En stationnement
    case QUITTANT_STATIONNEMENT = 'quittant_stationnement'; // 2. Quittant un stationnement
    case PRENANT_STATIONNEMENT = 'prenant_stationnement'; // 3. Prenant un stationnement
    case SORTANT_PARKING = 'sortant_parking'; // 4. Sortant d'un parking, d'un lieu privé, d'un chemin de terre
    case ENGAGEE_PARKING = 'engagee_parking'; // 5. S'engageait dans un parking, un lieu privé, un chemin de terre
    case ARRET_CIRCULATION = 'arret_circulation'; // 6. Arrêt de circulation
    case FROTTEMENT_FILE = 'frottement_file'; // 7. Frottement sans changement de file
    case HEURTANT_ARRIERE = 'heurtant_arriere'; // 8. Heurtant à l'arrière, en roulant dans le même sens et sur une même file
    case ROULANT_SENS = 'roulant_sens'; // 9. Roulant dans le même sens et sur une file différente
    case CHANGEMENT_FILE = 'changement_file'; // 10. Changement de file
    case DOUBLANT = 'doublant'; // 11. Doublant
    case VIRAIT_DROITE = 'virait_droite'; // 12. Virait à droite
    case VIRAIT_GAUCHE = 'virait_gauche'; // 13. Virait à gauche
    case RECULANT = 'reculant'; // 14. Reculant
    case EMPETAR_CHAUSSEE = 'empetar_chaussee'; // 15. Empiétant sur la partie de chaussée réservée à la circulation en sens inverse
    case CIRCULANT_INVERSE = 'circulant_inverse'; // 16. Circulant en sens inverse (venait de droite dans un carrefour)
    case SANS_PRIORITE = 'sans_priorite'; // 17. N'avait pas observé le signal de priorité

    public function label(): string
    {
        return match($this) {
            self::EN_STATIONNEMENT => 'En stationnement',
            self::QUITTANT_STATIONNEMENT => 'Quittant un stationnement',
            self::PRENANT_STATIONNEMENT => 'Prenant un stationnement',
            self::SORTANT_PARKING => 'Sortant d\'un parking, d\'un lieu privé, d\'un chemin de terre',
            self::ENGAGEE_PARKING => 'S\'engageait dans un parking, un lieu privé, un chemin de terre',
            self::ARRET_CIRCULATION => 'Arrêt de circulation',
            self::FROTTEMENT_FILE => 'Frottement sans changement de file',
            self::HEURTANT_ARRIERE => 'Heurtant à l\'arrière, en roulant dans le même sens et sur une même file',
            self::ROULANT_SENS => 'Roulant dans le même sens et sur une file différente',
            self::CHANGEMENT_FILE => 'Changement de file',
            self::DOUBLANT => 'Doublant',
            self::VIRAIT_DROITE => 'Virait à droite',
            self::VIRAIT_GAUCHE => 'Virait à gauche',
            self::RECULANT => 'Reculant',
            self::EMPETAR_CHAUSSEE => 'Empiétant sur la partie de chaussée réservée à la circulation en sens inverse',
            self::CIRCULANT_INVERSE => 'Circulant en sens inverse (venait de droite dans un carrefour)',
            self::SANS_PRIORITE => 'N\'avait pas observé le signal de priorité',
        };
    }
}

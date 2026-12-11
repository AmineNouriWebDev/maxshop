<?php
/**
 * site-info.php — Source unique de vérité pour les coordonnées du site.
 *
 * Problème historique : le téléphone, l'e-mail, l'adresse et la carte sont
 * stockés dans plusieurs colonnes de `site_configuration` et chaque page en
 * lisait une différente (`gsm`, `tel`, `tel2`, `adresse`, `adresse_contact`,
 * `map`...). Résultat : des coordonnées incohérentes entre le footer, la page
 * contact et le header.
 *
 * Ce fichier centralise la lecture et la normalisation. Il ne modifie pas la
 * base : il applique seulement des règles de priorité et ignore les valeurs
 * manifestement factices (ex. « ADRESSE PHYSIQUE »).
 *
 * Toutes les fonctions sont défensives : si une colonne ou la table manque,
 * elles renvoient une chaîne vide au lieu de casser la page.
 */

if (!function_exists('site_config_row')) {
    /**
     * Retourne la ligne de configuration, mise en cache pour la requête.
     */
    function site_config_row(): array
    {
        static $row = null;
        if ($row !== null) {
            return $row;
        }

        $row = [];
        if (!empty($GLOBALS['connexion']) && $GLOBALS['connexion'] instanceof mysqli) {
            $res = @mysqli_query($GLOBALS['connexion'], "SELECT * FROM `site_configuration` LIMIT 1");
            if ($res && ($data = mysqli_fetch_assoc($res))) {
                $row = $data;
            }
        }

        return $row;
    }
}

if (!function_exists('site_cfg')) {
    /**
     * Lit une valeur de configuration et la nettoie.
     */
    function site_cfg(string $key, string $default = ''): string
    {
        $row = site_config_row();
        if (!array_key_exists($key, $row) || $row[$key] === null) {
            return $default;
        }
        $value = is_string($row[$key]) ? trim($row[$key]) : (string) $row[$key];
        return $value === '' ? $default : $value;
    }
}

if (!function_exists('site_phone_digits')) {
    /**
     * Normalise un numéro pour les liens `tel:` et `wa.me`.
     */
    function site_phone_digits(string $phone): string
    {
        $digits = preg_replace('/[^\d+]/', '', $phone);
        $digits = str_replace('+', '', (string) $digits);
        if (strpos($digits, '00') === 0) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }
}

if (!function_exists('site_phone')) {
    /**
     * Téléphone public : GSM prioritaire, puis fixe, puis secondaire.
     * `num_appel_vocale` est réservé au bouton d'appel (voir site_call_phone).
     */
    function site_phone(): string
    {
        foreach (['gsm', 'tel', 'tel2', 'num_appel_vocale'] as $key) {
            $value = site_cfg($key);
            if ($value !== '') {
                return $value;
            }
        }
        return '';
    }
}

if (!function_exists('site_call_phone')) {
    /**
     * Numéro utilisé par les boutons « appeler » (header, sticky footer).
     */
    function site_call_phone(): string
    {
        foreach (['num_appel_vocale', 'gsm', 'tel', 'tel2'] as $key) {
            $value = site_cfg($key);
            if ($value !== '') {
                return $value;
            }
        }
        return '';
    }
}

if (!function_exists('site_phone_href')) {
    function site_phone_href(string $phone): string
    {
        $digits = site_phone_digits($phone);
        return $digits === '' ? '#' : 'tel:' . $digits;
    }
}

if (!function_exists('site_phone_numbers')) {
    /**
     * Liste dédupliquée des numéros publics (GSM, fixe, secondaire).
     *
     * @return array<int, array{label:string, value:string}>
     */
    function site_phone_numbers(): array
    {
        $out = [];
        $seen = [];
        $labels = [
            'gsm' => 'Mobile',
            'tel' => 'Téléphone',
            'tel2' => 'Téléphone 2',
        ];
        foreach ($labels as $key => $label) {
            $value = site_cfg($key);
            $digits = site_phone_digits($value);
            if ($digits === '' || isset($seen[$digits])) {
                continue;
            }
            $seen[$digits] = true;
            $out[] = ['label' => $label, 'value' => $value];
        }
        return $out;
    }
}

if (!function_exists('site_whatsapp')) {
    /**
     * Numéro WhatsApp affiché (config principale, sinon numéro de commande).
     */
    function site_whatsapp(): string
    {
        $value = site_cfg('whatsapp');
        if ($value !== '') {
            return $value;
        }
        return site_cfg('cmd_num_whatsapp');
    }
}

if (!function_exists('site_whatsapp_link')) {
    /**
     * Lien wa.me prêt à l'emploi, avec message pré-rempli optionnel.
     */
    function site_whatsapp_link(string $message = ''): string
    {
        $digits = site_phone_digits(site_whatsapp());
        if ($digits === '') {
            return '';
        }
        $url = 'https://wa.me/' . $digits;
        if ($message !== '') {
            $url .= '?text=' . rawurlencode($message);
        }
        return $url;
    }
}

if (!function_exists('site_email')) {
    /**
     * E-mail public principal, sans doublon ni valeur non e-mail.
     */
    function site_email(): string
    {
        $candidates = [site_cfg('email_contact'), site_cfg('adresse_contact')];
        foreach ($candidates as $candidate) {
            foreach (preg_split('/[;,]+/', $candidate) as $email) {
                $email = trim($email);
                if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $email;
                }
            }
        }
        return '';
    }
}

if (!function_exists('site_emails')) {
    /**
     * @return string[]
     */
    function site_emails(): array
    {
        $emails = [];
        foreach ([site_cfg('email_contact'), site_cfg('adresse_contact')] as $raw) {
            foreach (preg_split('/[;,]+/', $raw) as $email) {
                $email = trim($email);
                if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[strtolower($email)] = $email;
                }
            }
        }
        return array_values($emails);
    }
}

if (!function_exists('site_address_is_placeholder')) {
    /**
     * Détecte les adresses de démonstration à ne pas afficher en production.
     */
    function site_address_is_placeholder(string $address): bool
    {
        $address = trim(mb_strtolower($address, 'UTF-8'));
        if ($address === '') {
            return true;
        }
        return (bool) preg_match(
            '/^(adresse(\s+(physique|postale|du\s+magasin))?|votre\s+adresse|adresse\s+ici|à\s+compléter|a\s+completer|lorem\s+ipsum|xxx+)$/u',
            $address
        );
    }
}

if (!function_exists('site_address')) {
    /**
     * Adresse physique réelle. Retourne '' si seule une valeur factice existe.
     */
    function site_address(): string
    {
        $address = site_cfg('adresse');
        if (!site_address_is_placeholder($address)) {
            return $address;
        }

        $address_en = site_cfg('adresseen');
        if (!site_address_is_placeholder($address_en)) {
            return $address_en;
        }

        return '';
    }
}

if (!function_exists('site_address_complement')) {
    /**
     * Complément d'adresse (étage, zone, repère). `adresse_contact` a longtemps
     * été utilisée à tort pour stocker un e-mail : on ignore ce cas.
     */
    function site_address_complement(): string
    {
        $value = site_cfg('adresse_contact');
        if ($value === '' || strpos($value, '@') !== false) {
            return '';
        }
        return $value;
    }
}

if (!function_exists('site_full_address')) {
    function site_full_address(): string
    {
        $parts = array_filter([site_address(), site_address_complement()]);
        return implode(', ', $parts);
    }
}

if (!function_exists('site_map_coordinates')) {
    /**
     * Coordonnées fiables pour la carte et l'itinéraire.
     *
     * Historique : `latitude`/`longitude` contiennent parfois du texte
     * (« 36,8000° N ») et non des nombres. On accepte uniquement des valeurs
     * numériques (point ou virgule décimale), sinon on récupère les
     * coordonnées présentes dans l'iframe Google Maps déjà configurée.
     *
     * @return array{lat:float, lng:float}|null
     */
    function site_map_coordinates(): ?array
    {
        $lat = str_replace(',', '.', trim(site_cfg('latitude')));
        $lng = str_replace(',', '.', trim(site_cfg('longitude')));
        if (is_numeric($lat) && is_numeric($lng) && abs((float) $lat) <= 90 && abs((float) $lng) <= 180) {
            return ['lat' => (float) $lat, 'lng' => (float) $lng];
        }

        $map = site_cfg('map');
        if ($map === '') {
            return null;
        }

        // Format « embed » : ...!2d<longitude>!3d<latitude>...
        if (preg_match('/!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)/', $map, $m)) {
            return ['lat' => (float) $m[2], 'lng' => (float) $m[1]];
        }
        // Format « @latitude,longitude,zoom ».
        if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $map, $m)) {
            return ['lat' => (float) $m[1], 'lng' => (float) $m[2]];
        }

        return null;
    }
}

if (!function_exists('site_map_query')) {
    /**
     * Requête géographique : coordonnées si disponibles, sinon adresse.
     */
    function site_map_query(): string
    {
        $coords = site_map_coordinates();
        if ($coords !== null) {
            return $coords['lat'] . ',' . $coords['lng'];
        }
        return site_full_address();
    }
}

if (!function_exists('site_map_link')) {
    /**
     * Lien « itinéraire » vers Google Maps.
     */
    function site_map_link(): string
    {
        $query = site_map_query();
        if ($query === '') {
            return '';
        }
        return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($query);
    }
}

if (!function_exists('site_map_embed')) {
    /**
     * Carte intégrée. On reconstruit l'iframe à partir de son `src` pour
     * maîtriser le rendu responsive, puis on génère une carte depuis l'adresse
     * si aucune carte n'est configurée.
     */
    function site_map_embed(): string
    {
        $src = '';
        $map = site_cfg('map');

        if ($map !== '') {
            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $map, $matches)) {
                $src = $matches[1];
            } elseif (preg_match('#^https?://#i', $map)) {
                $src = $map;
            }
        }

        if ($src === '') {
            $query = site_map_query();
            if ($query === '') {
                return '';
            }
            $src = 'https://www.google.com/maps?q=' . rawurlencode($query) . '&output=embed';
        }

        if (!preg_match('#^https?://#i', $src)) {
            return '';
        }

        return '<iframe src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" '
            . 'width="100%" height="100%" style="border:0; display:block; min-height:320px;" '
            . 'loading="lazy" referrerpolicy="no-referrer-when-downgrade" '
            . 'allowfullscreen title="Localisation du magasin"></iframe>';
    }
}

if (!function_exists('site_jsonld_local_business')) {
    /**
     * Données structurées Schema.org pour le référencement local.
     *
     * @return array<string, mixed>
     */
    function site_jsonld_local_business(): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Store',
            'name' => site_cfg('nom_site', $GLOBALS['nom_site'] ?? ''),
            'url' => site_cfg('chemin_absolu', ''),
            'telephone' => site_phone(),
            'email' => site_email(),
        ];

        $address = site_address();
        if ($address !== '') {
            $data['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'TN',
            ];
        }

        $coords = site_map_coordinates();
        if ($coords !== null) {
            $data['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $coords['lat'],
                'longitude' => $coords['lng'],
            ];
        }

        return array_filter($data, static function ($value) {
            return $value !== '' && $value !== null && $value !== [];
        });
    }
}

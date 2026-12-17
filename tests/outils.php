<?php
/**
 * Outils des tests automatiques : base de test, serveur PHP local, navigateur simulé et vérifications.
 * Aucune dépendance à installer : PHP 8 avec les extensions curl et pdo_sqlite suffit.
 */
declare(strict_types=1);

const RACINE = __DIR__ . '/..';
const PORT = 8099;
const GERANT = 'gerant';
const MOT_DE_PASSE = 'Recette974snack';

/** Échec d'une vérification. */
final class EchecTest extends Exception
{
}

final class Banc
{
    public static string $dossier;
    public static string $base;
    public static string $basePropre;
    public static string $horloge;
    /** @var resource|null */
    private static $serveur = null;
    /** @var array<int, array{id: string, us: string, titre: string, ok: bool, detail: string}> */
    public static array $resultats = [];
    /** Mode « en direct » : le navigateur affiche chaque test et chaque page visitée. */
    public static bool $direct = false;
    /** Pause après chaque page en mode en direct, en microsecondes (pour avoir le temps de voir). */
    public static int $pause = 300000;
    private static array $etat = ['en_cours' => null, 'tests' => [], 'page' => 0, 'adresse' => '', 'termine' => false];

    /** Écrit l'état lu par la page « en direct » (tests/en-direct.html). */
    public static function publier(array $changement = []): void
    {
        if (!self::$direct) {
            return;
        }
        self::$etat = array_merge(self::$etat, $changement);
        file_put_contents(self::$dossier . '/etat.json.tmp', json_encode(self::$etat, JSON_UNESCAPED_UNICODE));
        rename(self::$dossier . '/etat.json.tmp', self::$dossier . '/etat.json');
    }

    /** Montre dans la page « en direct » l'écran que le test vient de recevoir. */
    public static function montrer(string $methode, string $chemin, string $html): void
    {
        if (!self::$direct || !str_contains($html, '<html')) {
            return;
        }
        file_put_contents(self::$dossier . '/page.html', $html);
        self::publier(['page' => self::$etat['page'] + 1, 'adresse' => "$methode $chemin"]);
        usleep(self::$pause);
    }

    public static function noterTest(string $id, string $us, string $titre, ?bool $ok, string $detail = ''): void
    {
        if (!self::$direct) {
            return;
        }
        $tests = self::$etat['tests'];
        $tests[$id] = ['id' => $id, 'us' => $us, 'titre' => $titre, 'ok' => $ok, 'detail' => $detail];
        self::publier(['tests' => $tests, 'en_cours' => $ok === null ? $id : null]);
    }

    /** Ouvre la page « en direct » dans le navigateur par défaut de l'ordinateur. */
    public static function ouvrirNavigateur(): void
    {
        self::publier();
        $adresse = 'http://127.0.0.1:' . PORT . '/__recette';
        echo "Page en direct : $adresse\n";
        if (PHP_OS_FAMILY === 'Windows') {
            pclose(popen('start "" "' . $adresse . '"', 'r'));
        } elseif (PHP_OS_FAMILY === 'Darwin') {
            exec('open ' . escapeshellarg($adresse));
        } else {
            exec('xdg-open ' . escapeshellarg($adresse) . ' > /dev/null 2>&1 &');
        }
        sleep(3);
    }

    /** Crée la base SQLite à partir de sql/schema.sql, la configuration de test et lance le serveur. */
    public static function preparer(): void
    {
        self::$dossier = sys_get_temp_dir() . '/snack-tests-' . getmypid();
        @mkdir(self::$dossier);
        self::$base = self::$dossier . '/base.sqlite';
        self::$basePropre = self::$dossier . '/base-propre.sqlite';
        self::$horloge = self::$dossier . '/horloge.txt';

        $pdo = new PDO('sqlite:' . self::$basePropre);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        foreach (self::schemaSqlite((string) file_get_contents(RACINE . '/application/sql/schema.sql')) as $requete) {
            $pdo->exec($requete);
        }
        $pdo->prepare('INSERT INTO gerant (identifiant, mot_de_passe_hache) VALUES (?, ?)')
            ->execute([GERANT, password_hash(MOT_DE_PASSE, PASSWORD_DEFAULT)]);
        $pdo = null;

        $config = require RACINE . '/application/config/config.example.php';
        $config['db'] = ['dsn' => 'sqlite:' . self::$base, 'user' => null, 'password' => 'cle-des-tests'];
        $config['commandes_toujours_ouvertes'] = false;
        $config['horloge_test'] = self::$horloge;
        $config['fichier_parametres'] = self::$dossier . '/parametres.json';
        file_put_contents(self::$dossier . '/config.php', '<?php return ' . var_export($config, true) . ';');

        // Un ancien lancement encore ouvert répondrait à la place du nouveau serveur : on s'arrête net
        if (@fsockopen('127.0.0.1', PORT)) {
            throw new RuntimeException('Le port ' . PORT . ' est déjà utilisé. Fermez l’autre lancement des tests (Entrée dans sa fenêtre), puis recommencez.');
        }
        $commande = [PHP_BINARY, '-S', '127.0.0.1:' . PORT, '-t', RACINE . '/application', __DIR__ . '/serveur.php'];
        $env = array_merge(getenv(), ['SNACK_CONFIG' => self::$dossier . '/config.php']);
        self::$serveur = proc_open($commande, [1 => ['file', self::$dossier . '/serveur.log', 'a'], 2 => ['file', self::$dossier . '/serveur.log', 'a']], $tubes, null, $env);
        for ($i = 0; $i < 50; $i++) {
            if (@fsockopen('127.0.0.1', PORT)) {
                return;
            }
            usleep(100000);
        }
        throw new RuntimeException('Le serveur PHP de test n’a pas démarré.');
    }

    public static function arreter(): void
    {
        if (self::$serveur) {
            proc_terminate(self::$serveur);
            proc_close(self::$serveur);
        }
        foreach (glob(self::$dossier . '/*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir(self::$dossier);
    }

    /** Chaque test part d'une base neuve, à 10h un jour ordinaire (commandes du midi ouvertes). */
    public static function reinitialiser(string $heure = '10:00'): void
    {
        copy(self::$basePropre, self::$base);
        @unlink(self::$dossier . '/parametres.json');
        self::heure($heure);
    }

    public static function heure(string $hhmm): void
    {
        file_put_contents(self::$horloge, date('Y-m-d') . ' ' . $hhmm . ':00');
    }

    public static function pdo(): PDO
    {
        $pdo = new PDO('sqlite:' . self::$base);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }

    /** Adapte le script MySQL à SQLite (mêmes tables, mêmes données). */
    private static function schemaSqlite(string $sql): array
    {
        $sql = (string) preg_replace('/--[^\n]*/', '', $sql);
        $sql = str_replace('SET NAMES utf8mb4;', '', $sql);
        $sql = (string) preg_replace('/\)\s*ENGINE=[^;]*;/', ');', $sql);
        $sql = str_replace('id INT UNSIGNED NOT NULL AUTO_INCREMENT', 'id INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
        $sql = (string) preg_replace('/,\s*PRIMARY KEY \(id\)/', '', $sql);
        $sql = (string) preg_replace('/,\s*KEY \w+ \([^)]*\)/', '', $sql);
        $sql = (string) preg_replace('/UNIQUE KEY \w+ \(/', 'UNIQUE (', $sql);
        $sql = str_replace('INT UNSIGNED', 'INTEGER', $sql);
        return array_filter(array_map('trim', explode(';', $sql)));
    }
}

/** Réponse HTTP reçue par le navigateur simulé. */
final class Reponse
{
    public function __construct(public int $code, public string $corps, public ?string $redirection)
    {
    }
}

/** Navigateur simulé : garde ses cookies comme un vrai téléphone ou un vrai PC. */
final class Navigateur
{
    private CurlHandle $curl;
    private string $jeton = '';
    public Reponse $page;

    public function __construct()
    {
        $this->curl = curl_init();
        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEFILE     => '',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => 20,
        ]);
    }

    public function get(string $chemin, bool $suivre = true): Reponse
    {
        return $this->requete('GET', $chemin, null, $suivre);
    }

    /** Envoie un formulaire. Le jeton anti-CSRF est ajouté comme le ferait la page, sauf si $csrf = false. */
    public function post(string $chemin, array $champs = [], bool $suivre = true, bool $csrf = true): Reponse
    {
        if ($csrf && !isset($champs['csrf'])) {
            if ($this->jeton === '') {
                $this->get('/');
            }
            $champs['csrf'] = $this->jeton;
        }
        return $this->requete('POST', $chemin, $champs, $suivre);
    }

    /** Valeur d'un cookie gardé par le navigateur, ou null. */
    public function cookie(string $nom): ?string
    {
        foreach (curl_getinfo($this->curl, CURLINFO_COOKIELIST) as $ligne) {
            $p = explode("\t", $ligne);
            if (($p[5] ?? '') === $nom) {
                return $p[6] ?? '';
            }
        }
        return null;
    }

    /** Pose un cookie à la main, comme un appareil qui l'aurait gardé d'une visite précédente. */
    public function poserCookie(string $nom, string $valeur): void
    {
        curl_setopt($this->curl, CURLOPT_COOKIELIST, "127.0.0.1\tFALSE\t/\tFALSE\t0\t$nom\t$valeur");
    }

    public function connecterGerant(): void
    {
        $this->get('/gerant/connexion');
        $r = $this->post('/gerant/connexion', ['identifiant' => GERANT, 'mot_de_passe' => MOT_DE_PASSE]);
        verifier(str_contains($r->corps, 'À préparer'), 'La connexion du gérant a échoué.');
    }

    /** Ajoute des barquettes à la sélection : [id du plat => quantité]. */
    public function choisir(array $plats): void
    {
        foreach ($plats as $id => $quantite) {
            for ($i = 0; $i < $quantite; $i++) {
                $this->post('/panier', ['plat' => $id, 'action' => 'ajouter'], false);
            }
        }
    }

    /** Passe une commande complète et renvoie la page de confirmation. */
    public function commander(array $plats, string $nom, string $prenom, string $telephone = '0693 27 54 81'): Reponse
    {
        $this->choisir($plats);
        $this->get('/commande');
        return $this->post('/commande', ['nom' => $nom, 'prenom' => $prenom, 'telephone' => $telephone]);
    }

    private function requete(string $methode, string $chemin, ?array $champs, bool $suivre): Reponse
    {
        curl_setopt($this->curl, CURLOPT_URL, 'http://127.0.0.1:' . PORT . $chemin);
        curl_setopt($this->curl, CURLOPT_CUSTOMREQUEST, $methode);
        curl_setopt($this->curl, CURLOPT_POSTFIELDS, $champs ?? '');
        if ($champs === null) {
            curl_setopt($this->curl, CURLOPT_HTTPGET, true);
        }
        $brut = (string) curl_exec($this->curl);
        $taille = curl_getinfo($this->curl, CURLINFO_HEADER_SIZE);
        $entetes = substr($brut, 0, $taille);
        $corps = substr($brut, $taille);
        $code = (int) curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE);
        $location = preg_match('/^Location:\s*(\S+)/mi', $entetes, $m) ? $m[1] : null;
        if (preg_match('/name="csrf" value="([0-9a-f]+)"/', $corps, $m)) {
            $this->jeton = $m[1];
        }
        $this->page = new Reponse($code, $corps, $location);
        Banc::montrer($methode, $chemin, $corps);
        if ($suivre && $location !== null) {
            return $this->get(parse_url($location, PHP_URL_PATH) ?: '/');
        }
        return $this->page;
    }
}

/** Déclare un test : identifiant, user story ou exigence liée, titre, et la fonction qui vérifie. */
function test(string $id, string $us, string $titre, callable $verification): void
{
    Banc::reinitialiser();
    Banc::noterTest($id, $us, $titre, null);
    try {
        $detail = (string) ($verification() ?? 'Conforme');
        Banc::$resultats[] = ['id' => $id, 'us' => $us, 'titre' => $titre, 'ok' => true, 'detail' => $detail];
        Banc::noterTest($id, $us, $titre, true, $detail);
        echo "  OK     $id  $titre\n";
    } catch (Throwable $ex) {
        Banc::$resultats[] = ['id' => $id, 'us' => $us, 'titre' => $titre, 'ok' => false, 'detail' => $ex->getMessage()];
        Banc::noterTest($id, $us, $titre, false, $ex->getMessage());
        echo "  ÉCHEC  $id  $titre\n         " . $ex->getMessage() . "\n";
    }
}

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new EchecTest($message);
    }
}

function contient(string $texte, string $attendu, string $ou = 'la page'): void
{
    verifier(str_contains($texte, $attendu), "« $attendu » est absent de $ou.");
}

function absent(string $texte, string $interdit, string $ou = 'la page'): void
{
    verifier(!str_contains($texte, $interdit), "« $interdit » ne devrait pas apparaître dans $ou.");
}

/** Texte visible d'un morceau de HTML, sans balises et avec les espaces regroupés. */
function texte(string $html): string
{
    $html = (string) preg_replace('#<(script|style)\b.*?</\1>#s', '', $html);
    return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode((string) preg_replace('/<[^>]+>/', ' ', $html), ENT_QUOTES, 'UTF-8')));
}

/** Morceau de HTML de la carte d'un plat sur le menu client. */
function cartePlat(string $html, int $id): string
{
    verifier((bool) preg_match('#<li id="plat-' . $id . '".*?</li>#s', $html, $m), "Le plat $id n'apparaît pas sur le menu.");
    return $m[0];
}

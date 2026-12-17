#!/usr/bin/env bash
# Envoie application/ sur InfinityFree par FTP, puis télécharge le résultat et le compare fichier par fichier.
# Un fichier vide ou différent est renvoyé, jusqu'à 4 fois. Le déploiement échoue s'il reste une différence.
# Les images (jpg, png, ico) sont parfois modifiées ou verrouillées par l'hébergeur : pour elles, on vérifie seulement
# qu'elles existent et ne sont pas vides. Le code (PHP, CSS, JavaScript, SVG...) doit être identique à l'octet près.
# Les photos envoyées par le gérant (uploads/) et config/parametres.json, propres au serveur, ne sont jamais touchés.
set -uo pipefail

LOCAL=application
DISTANT=/htdocs

ftp() {
    lftp -u "$FTP_USERNAME,$FTP_PASSWORD" "$FTP_SERVER" -e "
        set ftp:ssl-allow no; set ftp:passive-mode on;
        set net:timeout 30; set net:max-retries 5; set net:reconnect-interval-base 5;
        set xfer:clobber on;
        $1; bye"
}

# Liste des fichiers à livrer (chemins relatifs à application/)
mapfile -t FICHIERS < <(cd "$LOCAL" && find . -type f ! -name 'README.md' ! -name '.gitkeep' \
    ! -path './uploads/*.jpg' ! -path './uploads/*.png' ! -path './uploads/*.webp' | sed 's#^\./##' | sort)
echo "${#FICHIERS[@]} fichiers à livrer"

envoyer() {
    local cmds="" f
    for f in "$@"; do
        local dossier
        dossier=$(dirname "$f")
        [ "$dossier" = "." ] && dossier="" || dossier="/$dossier"
        cmds+="mkdir -p -f $DISTANT$dossier; put -O $DISTANT$dossier $LOCAL/$f; "
    done
    ftp "$cmds" || true
}

XX
    rm -rf /tmp/serveur && mkdir -p /tmp/serveur
    cmds=""
    for f in "${FICHIERS[@]}"; do
        cmds+="get -O /tmp/serveur/$(dirname "$f") $DISTANT/$f; "
    done
    for f in "${FICHIERS[@]}"; do mkdir -p "/tmp/serveur/$(dirname "$f")"; done
    ftp "$cmds" > /dev/null 2>&1 || true
    # Compare le serveur au dépôt et remplit A_ENVOYER avec les fichiers absents, vides ou différents
verifier() {
    rm -rf /tmp/serveur && mkdir -p /tmp/serveur
    local cmds="" f
    for f in "${FICHIERS[@]}"; do
        mkdir -p "/tmp/serveur/$(dirname "$f")"
        cmds+="get -O /tmp/serveur/$(dirname "$f") $DISTANT/$f; "
    done
    ftp "$cmds" > /dev/null 2>&1 || true
    A_ENVOYER=()
    for f in "${FICHIERS[@]}"; do
        case "$f" in
            *.jpg|*.png|*.ico)
                if [ -s "/tmp/serveur/$f" ]; then continue; fi ;;
        esac
        if ! cmp -s "$LOCAL/$f" "/tmp/serveur/$f"; then
            echo "Absent ou différent : $f"
            A_ENVOYER+=("$f")
        fi
    done
}

# Fichiers retirés du projet à effacer du serveur
ftp "rm -f $DISTANT/diag.php" > /dev/null 2>&1 || true

IMAGES_REFUSEES=()

# On n'envoie que ce qui a changé : chaque envoi inutile est une occasion pour l'hébergeur d'abîmer un fichier
for essai in 1 2 3 4; do
    echo "::group::Vérification $essai"
    verifier
    echo "::endgroup::"
    # Une image refusée une première fois est en général verrouillée par l'hébergeur : on ne la renvoie qu'une fois
    if [ "$essai" -gt 1 ]; then
        RESTE=()
        for f in "${A_ENVOYER[@]}"; do
            case "$f" in *.jpg|*.png|*.ico) IMAGES_REFUSEES+=("$f") ;; *) RESTE+=("$f") ;; esac
        done
        A_ENVOYER=("${RESTE[@]}")
    fi
    if [ ${#A_ENVOYER[@]} -eq 0 ]; then
        for f in $(printf '%s\n' "${IMAGES_REFUSEES[@]}" | sort -u); do
            echo "::warning::Image refusée par l'hébergeur : $f"
        done
        echo "Les fichiers de code du serveur sont à jour."
        exit 0
    fi
    [ "$essai" -eq 4 ] && break
    echo "::group::Envoi $essai : ${#A_ENVOYER[@]} fichiers"
    envoyer "${A_ENVOYER[@]}"
    echo "::endgroup::"
    sleep 10
done

# Une image refusée par l'hébergeur ne bloque pas la mise en ligne : l'application affiche alors un dessin
# et le gérant peut envoyer la photo depuis « Ma carte ». Un fichier de code refusé, lui, fait échouer le déploiement.
CODE=()
for f in "${A_ENVOYER[@]}"; do
    case "$f" in
        *.jpg|*.png|*.ico) echo "::warning::Image refusée par l'hébergeur : $f" ;;
        *) CODE+=("$f") ;;
    esac
done
if [ ${#CODE[@]} -eq 0 ]; then
    exit 0
fi
echo "::error::Fichiers de code toujours absents ou différents sur le serveur : ${CODE[*]}"
exit 1

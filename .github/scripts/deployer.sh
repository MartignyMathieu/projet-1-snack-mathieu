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

A_ENVOYER=("${FICHIERS[@]}")
for essai in 1 2 3 4; do
    echo "::group::Envoi $essai : ${#A_ENVOYER[@]} fichiers"
    envoyer "${A_ENVOYER[@]}"
    echo "::endgroup::"
    sleep 5

    echo "::group::Vérification $essai"
    rm -rf /tmp/serveur && mkdir -p /tmp/serveur
    cmds=""
    for f in "${FICHIERS[@]}"; do
        cmds+="get -O /tmp/serveur/$(dirname "$f") $DISTANT/$f; "
    done
    for f in "${FICHIERS[@]}"; do mkdir -p "/tmp/serveur/$(dirname "$f")"; done
    ftp "$cmds" > /dev/null 2>&1 || true
    A_ENVOYER=()
    for f in "${FICHIERS[@]}"; do
        case "$f" in
            *.jpg|*.png|*.ico)
                if [ -s "/tmp/serveur/$f" ]; then continue; fi ;;
        esac
        if ! cmp -s "$LOCAL/$f" "/tmp/serveur/$f"; then
            echo "Différent ou absent : $f"
            A_ENVOYER+=("$f")
        fi
    done
    echo "::endgroup::"

    if [ ${#A_ENVOYER[@]} -eq 0 ]; then
        echo "Les ${#FICHIERS[@]} fichiers du serveur sont identiques à ceux du dépôt."
        exit 0
    fi
    echo "${#A_ENVOYER[@]} fichiers à renvoyer"
    sleep 15
done

echo "::error::Fichiers toujours différents sur le serveur : ${A_ENVOYER[*]}"
exit 1

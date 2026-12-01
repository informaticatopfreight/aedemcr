#!/usr/bin/env bash
# Crea aedemcr.zip listo para subir en WordPress → Apariencia → Temas → Añadir nuevo → Subir tema.
set -euo pipefail
cd "$(dirname "$0")/.."
rm -f aedemcr.zip
zip -rq aedemcr.zip aedemcr -x "*.DS_Store"
echo "Creado: $(pwd)/aedemcr.zip"

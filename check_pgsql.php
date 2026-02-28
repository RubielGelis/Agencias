<?php
echo "Verificando extensiones de PostgreSQL...\n";

if (extension_loaded('pgsql')) {
    echo "Extension pgsql: INSTALADA\n";
} else {
    echo "Extension pgsql: NO INSTALADA (Requerida para funciones nativas)\n";
}

if (extension_loaded('pdo_pgsql')) {
    echo "Extension pdo_pgsql: INSTALADA\n";
} else {
    echo "Extension pdo_pgsql: NO INSTALADA (Recomendada para usar PDO)\n";
}

echo "\nSi ambas dicen NO INSTALADA, necesitas habilitarlas en tu php.ini.\n";
?>

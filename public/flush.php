<?php
// Vide le cache d'opcode pour forcer PHP à relire Message.php
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "<div style='color:green; font-family:monospace;'>[SUCCESS] OPcache a été réinitialisé ! Le serveur a oublié l'ancienne version de vos fichiers.</div>";
}
else {
    echo "<div style='color:orange; font-family:monospace;'>[INFO] OPcache n'est pas activé. Le problème vient d'ailleurs.</div>";
}

echo "<br><a href='/admin/contact' style='display:inline-block; margin-top:20px; padding:10px 15px; background:#3B82F6; color:white; text-decoration:none; font-family:sans-serif; border-radius:4px;'>&rarr; Retourner sur la Messagerie</a>";
?>

<?php
/**
 * process_wahlinfo.php - Schaltet die manuelle Freigabe des Links "Info und
 * Kandidierende" (mvtexte.wahlinfo_freigegeben, siehe tab_wahlinfo.php).
 * Wird nur bei POST auf tab=wahlinfo OHNE gesetztes feld eingebunden (siehe
 * index.php, das den Textformularen dort mit $_POST['feld'] vorbehalten
 * bleibt) - das dortige Gating prueft bereits ist_redaktion().
 */

if (!$ist_redaktion) {
    http_response_code(403);
    die('Keine Berechtigung.');
}

csrf_check();
nur_aktuelles_jahr_bearbeitbar_oder_abbrechen($pdo, $jahr);

mvtexte_spalten_sicherstellen($pdo);

$wahlinfo_freigegeben = !empty($_POST['wahlinfo_freigegeben']) ? 1 : 0;
$pdo->prepare('UPDATE mvtexte SET wahlinfo_freigegeben = ? WHERE jahr = ?')->execute([$wahlinfo_freigegeben, $jahr]);
mv_log($pdo, $jahr, $mitglied, 'Wahl-Info: "Info und Kandidierende" ' . ($wahlinfo_freigegeben ? 'eingeblendet' : 'ausgeblendet'),
    sql_update('mvtexte', ['wahlinfo_freigegeben' => $wahlinfo_freigegeben], ['jahr' => $jahr]));

header('Location: ?tab=wahlinfo');
exit;

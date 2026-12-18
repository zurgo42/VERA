<?php
/**
 * process_rechte.php - Aendert die Rollen (mehrere moeglich, Tabelle mvrollen,
 * je Versammlungsjahr) und/oder das Vorstandsamt (mvmitglieder.Vorstand)
 * eines Mitglieds (siehe tab_rechte.php).
 * Wird nur bei POST auf tab=admin&bereich=rechte eingebunden (siehe index.php).
 * Zugriff ist bereits in index.php auf ist_redaktion() beschraenkt.
 */

csrf_check();
nur_aktuelles_jahr_bearbeitbar_oder_abbrechen($pdo, $jahr);

$mnr = trim($_POST['mnr'] ?? '');
$entfernen = isset($_POST['entfernen']);
$neue_rollen = $entfernen ? [] : array_map('intval', (array)($_POST['rollen'] ?? []));
$neu_vorstand = $entfernen ? 0 : (isset($_POST['vorstand']) ? 1 : 0);
$erlaubt = array_filter(array_keys(get_rollen()), fn($r) => $r > 0);

if ($mnr === '' || array_diff($neue_rollen, $erlaubt)) {
    $_SESSION['admin_fehler'] = 'Ungültige Eingabe.';
} else {
    $tabelle = 'mvmitglieder_' . (int)$jahr;
    $vorher = mv_rollen_der_person($pdo, (int)$jahr, $mnr);
    $stmt = $pdo->prepare("UPDATE `$tabelle` SET Vorstand = ? WHERE MNr = ?");
    $stmt->execute([$neu_vorstand, $mnr]);
    $existiert = $pdo->prepare("SELECT COUNT(*) FROM `$tabelle` WHERE MNr = ?");
    $existiert->execute([$mnr]);
    if ((int)$existiert->fetchColumn() > 0) {
        mv_rollen_setzen($pdo, (int)$jahr, $mnr, $neue_rollen);
        mv_log($pdo, $jahr, $mitglied, 'Rollen/Vorstandsamt geändert',
            'MNr ' . $mnr . ': Rollen [' . implode(',', $vorher) . '] -> [' . implode(',', $neue_rollen) . '], Vorstand=' . $neu_vorstand . ' (Jahr ' . (int)$jahr . ')');
        $_SESSION['admin_erfolg'] = 'Rollen/Vorstandsamt für ' . $mnr . ' aktualisiert (gilt für ' . (int)$jahr . ').';
    } else {
        $_SESSION['admin_fehler'] = 'Mitglied mit Mitgliedsnummer ' . h($mnr) . ' nicht gefunden.';
    }
}

header('Location: ?tab=admin&bereich=rechte');
exit;

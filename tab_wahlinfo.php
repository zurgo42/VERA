<?php
/**
 * tab_wahlinfo.php - Wahl-Information: kurzer, jahresabhängiger
 * Redaktionstext (mvtexte.wahltext) plus Sprung zum bestehenden
 * Wahltool/Wahlausschuss. Nutzt die je Jahr in mvtexte hinterlegten
 * Felder wahllink/wahlinfo - beides Links, genau wie im Altsystem
 * (mv.php: "Wahlverfahren" / "Info und Kandidierende") -, damit hier
 * keine Wahl-Logik dupliziert werden muss. Die Links selbst werden unter
 * Admin > Termine gepflegt, der Text hier direkt auf dieser Seite.
 */

const WAHLTEXT_DEFAULT = 'Zu wählen sind diesmal X Vorstandsmitglieder';

if (!empty($_SESSION['admin_erfolg'])) {
    echo '<div class="info-box">' . h($_SESSION['admin_erfolg']) . '</div>';
    unset($_SESSION['admin_erfolg']);
}
if (!empty($_SESSION['admin_fehler'])) {
    echo '<div class="info-box" style="border-left-color:var(--danger); color:var(--danger);">' . h($_SESSION['admin_fehler']) . '</div>';
    unset($_SESSION['admin_fehler']);
}

$wahllink = $mvtexte['wahllink'] ?? null;
$wahlinfo_link = $mvtexte['wahlinfo'] ?? null;
// "Info & Kandidierende" erscheint erst, wenn die Redaktion das manuell
// freigibt (Checkbox "wahlinfo_freigegeben" unter Admin > Termine) - bewusst
// kein Datum, da erst feststehen muss, dass die Kandidaturen bekannt und
// deren Informationen freigegeben sind, und das organisatorisch
// unterschiedlich lange dauern kann - und nur im aktuellen Jahr (fuer ein
// vergangenes Jahr ist eine laufende Kandidatur ohnehin gegenstandslos).
// $wahlinfo_link bleibt der rohe Wert, damit die Meldung unten weiterhin
// korrekt zwischen "nichts hinterlegt" und "schon hinterlegt, aber noch
// nicht freigegeben" unterscheidet.
$wahlinfo_freigegeben = (int)($mvtexte['wahlinfo_freigegeben'] ?? 0) === 1;
$wahlinfo = $wahlinfo_link && $ist_aktuelles_jahr && $wahlinfo_freigegeben ? $wahlinfo_link : null;
$wahltext = trim((string)($mvtexte['wahltext'] ?? ''));
?>
<h2>Wahl-Information</h2>

<div class="top-item">
    <?= format_antragstext($wahltext !== '' ? $wahltext : WAHLTEXT_DEFAULT) ?>
</div>

<?php if ($ist_redaktion): ?>
    <details style="margin-bottom:16px;">
        <summary style="cursor:pointer; color:var(--primary); font-weight:600;">✏️ Diesen einleitenden Text verändern</summary>
        <form method="post" style="margin-top:10px;">
            <?= csrf_field() ?>
            <input type="hidden" name="feld" value="wahltext">
            <input type="hidden" name="rueck_tab" value="wahlinfo">
            <div class="form-group" style="margin-bottom:12px;">
                <label>Text für <?= h((string)$jahr) ?> (leer lassen für den Standardtext „<?= h(WAHLTEXT_DEFAULT) ?>“)</label>
                <textarea name="text" rows="4" style="width:100%; padding:8px 10px; font-family:inherit;"><?= h($wahltext) ?></textarea>
            </div>
            <button type="submit" class="btn">Speichern</button>
        </form>
    </details>
<?php endif; ?>

<?php if (!$wahllink && !$wahlinfo_link): ?>
    <div class="info-box">Für <?= h((string)$jahr) ?> sind noch keine Wahl-Links hinterlegt.</div>
<?php elseif (!$wahllink && !$wahlinfo && $ist_aktuelles_jahr): ?>
    <div class="info-box">Der Link „Info und Kandidierende" für <?= h((string)$jahr) ?> ist noch nicht freigegeben (siehe Admin &gt; Termine).</div>
<?php elseif (!$wahllink && !$wahlinfo): ?>
    <div class="info-box">Für <?= h((string)$jahr) ?> ist kein Link „Wahlverfahren" hinterlegt; „Info und Kandidierende" erscheint nur im aktuellen Jahr.</div>
<?php else: ?>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <?php if ($wahllink): ?>
            <a class="btn" href="<?= h($wahllink) ?>" target="_blank" rel="noopener">Wahlverfahren</a>
        <?php endif; ?>
        <?php if ($wahlinfo): ?>
            <a class="btn" href="<?= h($wahlinfo) ?>" target="_blank" rel="noopener">Info und Kandidierende</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

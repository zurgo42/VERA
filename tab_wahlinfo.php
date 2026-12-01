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
// "Info & Kandidierende" erscheint erst, wenn die Redaktion das weiter unten
// per Checkbox manuell freigibt (mvtexte.wahlinfo_freigegeben, siehe
// process_wahlinfo.php) - bewusst kein Datum, da erst feststehen muss, dass
// die Kandidaturen bekannt und deren Informationen freigegeben sind, und das
// organisatorisch unterschiedlich lange dauern kann - und nur im aktuellen
// Jahr (fuer ein vergangenes Jahr ist eine laufende Kandidatur ohnehin
// gegenstandslos). $wahlinfo_link bleibt der rohe Wert, damit die Redaktion
// die Checkbox auch sieht, bevor sie sie zum ersten Mal anhakt.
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

<?php
// Admin-Umschalter steht bewusst direkt hier, neben dem Button "Wahlverfahren"
// (nicht unter Admin > Termine, wo ihn niemand vermuten würde) - sachlich
// gehört die Freigabe-Entscheidung zur Wahl-Info-Seite selbst.
$zeige_umschalter = $ist_redaktion && $wahlinfo_link && $ist_aktuelles_jahr;
?>
<?php if ($wahllink || $wahlinfo || $zeige_umschalter): ?>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-bottom:8px;">
        <?php if ($wahllink): ?>
            <a class="btn" href="<?= h($wahllink) ?>" target="_blank" rel="noopener">Wahlverfahren</a>
        <?php endif; ?>
        <?php if ($wahlinfo): ?>
            <a class="btn" href="<?= h($wahlinfo) ?>" target="_blank" rel="noopener">Info und Kandidierende</a>
        <?php endif; ?>
        <?php if ($zeige_umschalter): ?>
            <form method="post" style="margin:0;">
                <?= csrf_field() ?>
                <label style="font-weight:400; font-size:13px; display:inline-flex; align-items:center; gap:6px; white-space:nowrap;">
                    <input type="checkbox" name="wahlinfo_freigegeben" <?= $wahlinfo_freigegeben ? 'checked' : '' ?> onchange="this.form.submit()">
                    „Info und Kandidierende" einblenden
                </label>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (!$wahllink && !$wahlinfo && !$zeige_umschalter): ?>
    <div class="info-box">Für <?= h((string)$jahr) ?> sind noch keine Wahl-Links hinterlegt.</div>
<?php endif; ?>

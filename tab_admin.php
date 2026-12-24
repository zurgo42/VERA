<?php
/**
 * tab_admin.php - Admin-Bereich, aufgeteilt in Unterbereiche
 * (?tab=admin&bereich=...). Nur für Redaktionsteam sichtbar (siehe index.php).
 */

$bereich = $_GET['bereich'] ?? '';

$bereiche = [
    'rechte'   => ['icon' => '🔑', 'label' => 'Rechteverwaltung',  'fertig' => true],
    'vorgaben' => ['icon' => '📐', 'label' => 'Vereinsspezifische Vorgaben', 'fertig' => true],
    'termine'  => ['icon' => '📅', 'label' => 'Termine',            'fertig' => true],
    'jahr'     => ['icon' => '🗓️', 'label' => 'Neues Jahr anlegen', 'fertig' => true],
    'reihenfolge' => ['icon' => '🔢', 'label' => 'Reihenfolge & Gruppierung', 'fertig' => true],
    'protokoll' => ['icon' => '📜', 'label' => 'Protokoll',          'fertig' => true],
    'abstimmung' => ['icon' => '📲', 'label' => 'Abstimmungsmaschine: Stimmkarten', 'fertig' => true],
    'wahlgaenge' => ['icon' => '🗳️', 'label' => 'Abstimmungsmaschine: Wahlgänge', 'fertig' => true],
    'anwesenheit' => ['icon' => '📋', 'label' => 'Anwesenheitsliste', 'fertig' => true],
    'backup'   => ['icon' => '💾', 'label' => 'Datensicherung',      'fertig' => true],
];
// Nur sichtbar, wenn die Mitgliederquelle auf die lokale Tabelle gestellt
// ist (siehe tab_vorgaben.php) - bei LDAP (Mensa-Default) irrelevant.
if (($config['mitglieder_quelle'] ?? 'ldap') === 'tabelle') {
    $bereiche['mitgliederstamm'] = ['icon' => '👥', 'label' => 'Mitgliederstamm', 'fertig' => true];
}
?>
<div class="mv-redaktion-aktiv">
<h2>Admin-Funktionen</h2>

<?php if (!empty($_SESSION['admin_erfolg'])): ?>
    <div class="info-box"><?= h($_SESSION['admin_erfolg']) ?></div>
    <?php unset($_SESSION['admin_erfolg']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['admin_fehler'])): ?>
    <div class="info-box" style="border-left-color:var(--danger); color:var(--danger);"><?= h($_SESSION['admin_fehler']) ?></div>
    <?php unset($_SESSION['admin_fehler']); ?>
<?php endif; ?>

<?php
// Gruppen der Navigation (Schluessel aus $bereiche; fehlende, z.B. mitgliederstamm, werden uebersprungen)
$gruppen = [
    '📅 Tagesgeschäft' => ['termine', 'abstimmung', 'wahlgaenge', 'anwesenheit'],
    '🏛️ Aufbau und Rechte' => ['rechte', 'vorgaben', 'reihenfolge', 'mitgliederstamm'],
    '🗓️ Jahr und System' => ['jahr', 'protokoll', 'backup'],
];
if ($bereich === '' || !isset($bereiche[$bereich])) $bereich = '';
?>
<style>
.adm-wrap { display:flex; gap:22px; align-items:flex-start; }
.adm-nav { flex:0 0 230px; position:sticky; top:10px; }
.adm-nav-select { display:none; width:100%; padding:10px; font-size:15px; margin-bottom:14px; }
.adm-nav-liste { background:var(--bg-primary,#fff); border:1px solid var(--border-color,#ddd); border-radius:10px; padding:6px 0 10px; }
.adm-nav-gruppe { font-size:11px; text-transform:uppercase; letter-spacing:.04em; color:#888; padding:10px 14px 3px; }
.adm-nav-link { display:block; padding:5px 14px 5px 22px; text-decoration:none; font-size:14px; border-left:3px solid transparent; color:var(--primary,#005596); }
.adm-nav-link.aktiv { background:rgba(0,0,0,.06); border-left-color:var(--primary,#005596); font-weight:600; }
.adm-inhalt { flex:1; min-width:0; overflow-x:auto; }
@media (max-width:760px) { .adm-wrap { display:block; } .adm-nav { position:static; } .adm-nav-select { display:block; } .adm-nav-liste { display:none; } }
</style>
<div class="adm-wrap"><nav class="adm-nav">
    <select class="adm-nav-select" onchange="if(this.value){location.href=this.value;}">
        <option value="?tab=admin">– Bereich wählen –</option>
        <?php foreach ($gruppen as $gt => $keys): ?><optgroup label="<?= h($gt) ?>">
            <?php foreach ($keys as $k): if (!isset($bereiche[$k])) continue; ?>
                <option value="?tab=admin&amp;bereich=<?= h($k) ?>"<?= $bereich === $k ? ' selected' : '' ?>><?= h($bereiche[$k]['label']) ?></option>
            <?php endforeach; ?></optgroup>
        <?php endforeach; ?>
        <option value="wartung_umschalten.php">🚧 Wartungsmodus</option>
    </select>
    <div class="adm-nav-liste">
        <?php foreach ($gruppen as $gt => $keys): ?>
            <div class="adm-nav-gruppe"><?= h($gt) ?></div>
            <?php foreach ($keys as $k): if (!isset($bereiche[$k])) continue; ?>
                <a class="adm-nav-link<?= $bereich === $k ? ' aktiv' : '' ?>" href="?tab=admin&amp;bereich=<?= h($k) ?>"><?= h($bereiche[$k]['label']) ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <!-- wartung_umschalten.php ist eine eigenstaendige Seite mit eigener Passwort-Pruefung, oeffnet daher in neuem Tab -->
        <a class="adm-nav-link" href="wartung_umschalten.php" target="_blank" rel="noopener">🚧 Wartungsmodus</a>
    </div>
</nav><div class="adm-inhalt">
<?php if ($bereich === ''): ?><div class="info-box">Bitte links einen Bereich wählen.</div><?php endif; ?>
<?php
if ($bereich !== '' && isset($bereiche[$bereich])) echo admin_sperrleiste_html($bereich, $config);
$unterseite = __DIR__ . '/tab_' . $bereich . '.php';
if ($bereich !== '' && isset($bereiche[$bereich]) && $bereiche[$bereich]['fertig'] && is_file($unterseite)) {
    include $unterseite;
}
?>
</div></div>
</div>

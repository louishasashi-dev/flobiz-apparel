<?php
$tab = isset($tab_active) ? $tab_active : '';
$tabs = array(
	'ringkasan' => array('label' => 'Ringkasan', 'url' => site_url('pemasaran')),
	'kampanye' => array('label' => 'Kampanye', 'url' => site_url('pemasaran/kampanye')),
	'reklame' => array('label' => 'Iklan & Reklame', 'url' => site_url('pemasaran/reklame')),
	'sosmed' => array('label' => 'Sosial Media', 'url' => site_url('pemasaran/sosmed')),
	'strategi' => array('label' => 'Strategi', 'url' => site_url('pemasaran/strategi')),
	'analisis' => array('label' => 'Analisis', 'url' => site_url('pemasaran/analisis')),
);
?>
<div class="mb-5 flex flex-wrap gap-2 border-b border-[#282b32]">
  <?php foreach ($tabs as $key => $item): $active = ($tab === $key); ?>
    <a href="<?= $item['url'] ?>" class="inline-flex items-center border-b-2 px-4 py-2.5 text-xs font-bold tracking-wide <?= $active ? 'border-[#e5252a] text-slate-100' : 'border-transparent text-slate-500 hover:text-slate-200' ?>"><?= html_escape($item['label']) ?></a>
  <?php endforeach; ?>
</div>

<?php
$tab = isset($tab_active) ? $tab_active : '';
$tabs = array(
	'bahan_baku' => array('label' => 'Bahan Baku', 'url' => site_url('bahan_baku')),
	'belanja' => array('label' => 'Belanja', 'url' => site_url('belanja_bahan')),
	'produksi' => array('label' => 'Produksi', 'url' => site_url('produksi')),
);
?>
<div class="mb-5 flex flex-wrap gap-2 border-b border-[#282b32]">
  <?php foreach ($tabs as $key => $item): $active = ($tab === $key); ?>
    <a href="<?= $item['url'] ?>" class="inline-flex items-center border-b-2 px-4 py-2.5 text-xs font-bold tracking-wide <?= $active ? 'border-[#e5252a] text-slate-100' : 'border-transparent text-slate-500 hover:text-slate-200' ?>"><?= html_escape($item['label']) ?></a>
  <?php endforeach; ?>
</div>

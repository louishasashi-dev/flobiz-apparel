<?php
$tab = isset($tab_active) ? $tab_active : '';
$tabs = array(
	'rekening' => array('label' => 'Rekening', 'url' => site_url('keuangan')),
	'biaya' => array('label' => 'Biaya', 'url' => site_url('keuangan/biaya')),
	'mutasi' => array('label' => 'Mutasi', 'url' => site_url('keuangan/mutasi')),
	'hutang_piutang' => array('label' => 'Hutang & Piutang', 'url' => site_url('hutang_piutang')),
	'rekonsiliasi' => array('label' => 'Rekonsiliasi', 'url' => site_url('keuangan/rekonsiliasi')),
	'anggaran' => array('label' => 'Anggaran', 'url' => site_url('keuangan/anggaran')),
	'insentif' => array('label' => 'Insentif', 'url' => site_url('keuangan/insentif')),
	'aset' => array('label' => 'Aset', 'url' => site_url('keuangan/aset')),
);
?>
<div class="mb-5 flex flex-wrap gap-2 border-b border-[#282b32]">
  <?php foreach ($tabs as $key => $item): $active = ($tab === $key); ?>
    <a href="<?= $item['url'] ?>" class="inline-flex items-center border-b-2 px-4 py-2.5 text-xs font-bold tracking-wide <?= $active ? 'border-[#e5252a] text-slate-100' : 'border-transparent text-slate-500 hover:text-slate-200' ?>"><?= html_escape($item['label']) ?></a>
  <?php endforeach; ?>
</div>

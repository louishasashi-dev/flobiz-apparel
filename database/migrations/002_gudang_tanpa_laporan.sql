UPDATE role_permissions SET allowed = 0
WHERE role = 'gudang' AND permission = 'laporan.view';

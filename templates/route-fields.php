<div class="grid">
<div><label for="code">Línea</label><select required name="code" id="code"><option value="">Elige una línea</option>
<?php foreach (array_unique(array_column($lines,'code')) as $value): ?><option <?= $code===$value?'selected':'' ?> value="<?= h($value) ?>"><?= h($value) ?></option><?php endforeach; ?></select></div>
<div><label for="line">Sentido</label><select required name="line" id="line"><option value="">Elige un sentido</option>
<?php foreach ($lines as $l): ?><option data-parent="<?= h($l['code']) ?>" value="<?= h($l['id']) ?>" <?= $lineId===(int)$l['id']?'selected':'' ?>><?= h($l['code'].' · '.$l['direction']) ?></option><?php endforeach; ?></select></div>
<div><label for="stop">Parada</label><select required name="stop" id="stop"><option value="">Elige una parada</option>
<?php foreach ($stops as $s): ?><option data-parent="<?= h($s['line_id']) ?>" value="<?= h($s['id']) ?>" <?= $lineId===(int)$s['line_id'] && $stopId===(int)$s['id']?'selected':'' ?>><?= h($s['name']) ?></option><?php endforeach; ?></select></div>
</div><script src="/assets/js/route-filter.js" defer></script>

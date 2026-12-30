<?php $themes = contenu('questions'); ?>
<section class="ouverture large"><h1>Vos questions, nos réponses</h1><p class="chapo">Il manque la vôtre&nbsp;? <a class="lien" href="<?= e(whatsapp()) ?>">Écrivez-nous</a></p></section>
<section class="large faq"><?php foreach ($themes as $a => $t): ?><div class="deux"><h2><?= $t['theme'] ?></h2><div><?php foreach ($t['questions'] as $b => $q): ?><details<?= $a + $b === 0 ? ' open' : '' ?>><summary><?= $q['q'] ?></summary><p><?= $q['r'] ?></p></details><?php endforeach ?></div></div><?php endforeach ?></section>

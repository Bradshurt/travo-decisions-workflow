<div class="mb-6 flex items-center justify-between">
    <div>
        <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>" class="text-sm text-blue-600 hover:underline">← Retour au chantier</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">Décisions — <?php echo htmlspecialchars($project['title']); ?></h1>
    </div>
    <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/create"
       class="rounded-xl bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        + Nouvelle décision
    </a>
</div>

<?php if (empty($decisions)): ?>
    <p class="text-slate-500">Aucune décision pour ce chantier.</p>
<?php else: ?>
    <div class="space-y-4">
        <?php foreach ($decisions as $d): ?>
            <?php
                $colors = [
                    'draft'     => 'bg-slate-100 text-slate-700',
                    'pending'   => 'bg-yellow-100 text-yellow-700',
                    'approved'  => 'bg-green-100 text-green-700',
                    'rejected'  => 'bg-red-100 text-red-700',
                    'cancelled' => 'bg-gray-200 text-gray-500',
                ];
                $labels = [
                    'draft'     => 'Brouillon',
                    'pending'   => 'En attente',
                    'approved'  => 'Approuvée',
                    'rejected'  => 'Rejetée',
                    'cancelled' => 'Annulée',
                ];
            ?>
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $d['id']; ?>"
               class="block rounded-2xl bg-white p-5 shadow ring-1 ring-slate-200 hover:ring-blue-400 transition">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800"><?php echo htmlspecialchars($d['title']); ?></h2>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $colors[$d['status']]; ?>">
                        <?php echo $labels[$d['status']]; ?>
                    </span>
                </div>
                <p class="mt-1 text-sm text-slate-500">Par <?php echo htmlspecialchars($d['author_name']); ?> — <?php echo $d['created_at']; ?></p>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
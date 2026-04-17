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
$btnColors = [
    'pending'   => 'bg-yellow-500 hover:bg-yellow-600',
    'approved'  => 'bg-green-600 hover:bg-green-700',
    'rejected'  => 'bg-red-600 hover:bg-red-700',
    'cancelled' => 'bg-gray-500 hover:bg-gray-600',
    'draft'     => 'bg-slate-500 hover:bg-slate-600',
];
$btnLabels = [
    'pending'   => 'Soumettre pour validation',
    'approved'  => 'Approuver',
    'rejected'  => 'Rejeter',
    'cancelled' => 'Annuler',
    'draft'     => 'Remettre en brouillon',
];
$availableTransitions = $transitions[$decision['status']] ?? [];
?>

<div class="mb-6">
    <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions" class="text-sm text-blue-600 hover:underline">← Retour aux décisions</a>
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($decision['title']); ?></h1>
        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $colors[$decision['status']]; ?>">
            <?php echo $labels[$decision['status']]; ?>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

    <!-- Détail + Actions -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Description -->
        <div class="rounded-2xl bg-white p-6 shadow ring-1 ring-slate-200">
            <h2 class="font-semibold text-slate-700 mb-2">Description</h2>
            <p class="text-slate-600 text-sm"><?php echo nl2br(htmlspecialchars($decision['description'] ?? 'Aucune description.')); ?></p>
        </div>

        <!-- Actions de transition -->
        <?php if (!empty($availableTransitions)): ?>
        <div class="rounded-2xl bg-white p-6 shadow ring-1 ring-slate-200">
            <h2 class="font-semibold text-slate-700 mb-4">Actions</h2>
            <?php foreach ($availableTransitions as $status): ?>
            <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>/transition" method="POST" class="mb-4">
                <input type="hidden" name="status" value="<?php echo $status; ?>">
                <div class="mb-2">
                    <label class="block text-sm font-medium text-slate-600 mb-1">Commentaire (optionnel)</label>
                    <input type="text" name="comment" placeholder="Raison, remarque..."
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
                <button type="submit" class="rounded-xl px-5 py-2 text-sm font-semibold text-white <?php echo $btnColors[$status]; ?>">
                    <?php echo $btnLabels[$status]; ?>
                </button>
            </form>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Suppression -->
        <?php if (!in_array($decision['status'], ['pending', 'approved'])): ?>
        <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>/delete" method="POST">
            <button type="submit" onclick="return confirm('Supprimer cette décision ?')"
                    class="rounded-xl border border-red-300 px-5 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                Supprimer
            </button>
        </form>
        <?php endif; ?>
    </div>

    <!-- Historique des logs -->
    <div class="rounded-2xl bg-white p-6 shadow ring-1 ring-slate-200 h-fit">
        <h2 class="font-semibold text-slate-700 mb-4">Historique</h2>
        <?php if (empty($logs)): ?>
            <p class="text-sm text-slate-400">Aucun historique.</p>
        <?php else: ?>
            <ol class="space-y-4">
                <?php foreach ($logs as $log): ?>
                <li class="text-sm border-l-2 border-blue-200 pl-3">
                    <div class="font-medium text-slate-700">
                        <?php echo $log['old_status'] ? ($labels[$log['old_status']] . ' → ') : ''; ?>
                        <span class="text-blue-700"><?php echo $labels[$log['new_status']]; ?></span>
                    </div>
                    <?php if ($log['comment']): ?>
                        <div class="text-slate-500 italic">"<?php echo htmlspecialchars($log['comment']); ?>"</div>
                    <?php endif; ?>
                    <div class="text-slate-400 text-xs mt-1"><?php echo htmlspecialchars($log['author_name']); ?> — <?php echo $log['created_at']; ?></div>
                </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>

</div>
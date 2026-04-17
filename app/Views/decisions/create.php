<div class="mb-6">
    <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions" class="text-sm text-blue-600 hover:underline">← Retour aux décisions</a>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">Nouvelle décision</h1>
</div>

<div class="rounded-2xl bg-white p-8 shadow ring-1 ring-slate-200 max-w-2xl">
    <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/store" method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Titre *</label>
            <input type="text" name="title" required
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="4"
                      class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"></textarea>
        </div>
        <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Créer la décision
        </button>
    </form>
</div>
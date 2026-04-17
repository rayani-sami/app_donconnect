<?php $__env->startSection('title','Tableau de bord'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card green"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['total_users']); ?></h3><p class="mb-0 opacity-75">Utilisateurs</p></div><i class="bi bi-people-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card orange"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['total_dons']); ?></h3><p class="mb-0 opacity-75">Total Dons</p></div><i class="bi bi-gift-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card blue"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['dons_en_attente']); ?></h3><p class="mb-0 opacity-75">En attente</p></div><i class="bi bi-hourglass-split" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
    <div class="col-md-3"><div class="stat-card red"><div class="d-flex justify-content-between align-items-start"><div><h3><?php echo e($stats['reclamations_attente']); ?></h3><p class="mb-0 opacity-75">Réclamations</p></div><i class="bi bi-chat-left-text-fill" style="font-size:2.5rem;opacity:.5"></i></div></div></div>
</div>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-600 mb-0">Derniers dons à valider</h6>
                <a href="<?php echo e(route('admin.dons')); ?>" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Titre</th><th>Utilisateur</th><th>Statut</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $recent_dons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e(Str::limit($don->titre,30)); ?></strong></td>
                            <td><?php echo e($don->user->full_name); ?></td>
                            <td><?php echo $don->statut_badge; ?></td>
                            <td>
                                <?php if($don->statut === 'en_attente'): ?>
                                <form method="POST" action="<?php echo e(route('admin.dons.valider',$don)); ?>" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-success" title="Valider"><i class="bi bi-check"></i></button></form>
                                <form method="POST" action="<?php echo e(route('admin.dons.rejeter',$don)); ?>" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-danger" title="Rejeter"><i class="bi bi-x"></i></button></form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-600 mb-0">Derniers inscrits</h6>
                <a href="<?php echo e(route('admin.utilisateurs')); ?>" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <?php $__currentLoopData = $recent_users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#e8f5e9;color:#2E7D5E;font-weight:700"><?php echo e(substr($user->prenom,0,1)); ?></div>
                <div class="flex-grow-1"><strong style="font-size:.9rem"><?php echo e($user->full_name); ?></strong><div style="font-size:.8rem;color:#888"><?php echo e($user->email); ?></div></div>
                <span class="badge <?php echo e($user->is_active?'bg-success':'bg-danger'); ?>"><?php echo e($user->is_active?'Actif':'Inactif'); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\donconnect_complet_2\donconnect\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
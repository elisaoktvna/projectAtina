<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="#" class="logo d-flex align-items-center">
      <img src="<?php echo e(asset('assets/img/atina.png')); ?>" alt="" style="height: 200px;">
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div><nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      
      <?php if(auth()->guard()->check()): ?>
      <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

          
          
          <img src="<?php echo e(auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('asset/img/profile-img.jpg')); ?>" alt="Profile" class="rounded-circle">

          
          <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo e(auth()->user()->nama); ?></span>
        </a><ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">

            
            <h6><?php echo e(auth()->user()->nama); ?></h6>

            
            
            <span>
              <?php if(auth()->user()->role->name == 'inspektur_admin'): ?>
                Admin
              <?php elseif(auth()->user()->role->name == 'inspektur_petugas'): ?>
                Petugas
              <?php elseif(auth()->user()->role->name == 'inspektur_approved'): ?>
                Approver
              <?php else: ?>
                
                <?php echo e(auth()->user()->role->name); ?>

              <?php endif; ?>
            </span>

          </li>
          <li><hr class="dropdown-divider"></li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="<?php echo e(route('profile.show')); ?>">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
            </a>
            </li>
          <li><hr class="dropdown-divider"></li>


           <li>
            <a class="dropdown-item d-flex align-items-center"
               href="https://wa.me/6281455057453?text=Halo%20Admin%2C%20saya%20butuh%20bantuan%20Aplikasi%20Inspeksi."
               target="_blank">
              <i class="bi bi-whatsapp"></i>
              <span>Contact Support</span> 
            </a>
          </li>
          <li><hr class="dropdown-divider"></li>

          <li>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" class="dropdown-item d-flex align-items-center">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </button>
            </form>
          </li>
        </ul></li><?php endif; ?>

    </ul>
  </nav></header>
<?php /**PATH D:\project\projectAtina\project-atina\resources\views/layout/inspektur/navbar.blade.php ENDPATH**/ ?>
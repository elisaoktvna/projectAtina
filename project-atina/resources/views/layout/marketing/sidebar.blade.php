<nav class="pcoded-navbar menu-light ">
		<div class="navbar-wrapper  ">
			<div class="navbar-content scroll-div " >

				<div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="{{ asset('layoutmarketing/images/auth/profilee.png') }}" alt="User-Profile-Image">
						<div class="user-details">
							<div id="more-details">UX Designer <i class="fa fa-caret-down"></i></div>
						</div>
					</div>
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
							<li class="list-group-item"><a href="user-profile.html"><i class="feather icon-user m-r-5"></i>View Profile</a></li>
							<li class="list-group-item"><a href="#!"><i class="feather icon-settings m-r-5"></i>Settings</a></li>
							<li class="list-group-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 m-0 align-baseline">
                                    <i class="feather icon-log-out m-r-5"></i>Logout
                                </button>
                            </form>
                        </li>

						</ul>
					</div>
				</div>

				<ul class="nav pcoded-inner-navbar ">
					<li class="nav-item pcoded-menu-caption">
					    <label>DATA MASTER</label>
					</li>
					<li class="nav-item">
					    <a href="{{ route('dashboard.marketing') }}" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
					</li>
                    <li class="nav-item">
					    <a href="/pengguna" class="nav-link "><span class="pcoded-micon"><i class="feather icon-users"></i></span><span class="pcoded-mtext">Pengguna</span></a>
					</li>
                    <li class="nav-item">
					    <a href="/kategori" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layers"></i></span><span class="pcoded-mtext">Kategori</span></a>
					</li>
                    <li class="nav-item">
					    <a href="/produk" class="nav-link "><span class="pcoded-micon"><i class="fa-solid fa-shrimp"></i></span><span class="pcoded-mtext">Produk</span></a>
					</li>
                    <li class="nav-item">
					    <a href="/stok" class="nav-link "><span class="pcoded-micon"><i class="feather icon-package"></i></span><span class="pcoded-mtext">Stok</span></a>
					</li>
					<li class="nav-item pcoded-menu-caption">
					    <label>TRANSAKSI</label>
					</li>
                    <li class="nav-item">
					    <a href="#" class="nav-link "><span class="pcoded-micon"><i class="feather icon-package"></i></span><span class="pcoded-mtext">Import Plan</span></a>
					</li>
				</ul>

			</div>
		</div>
	</nav>

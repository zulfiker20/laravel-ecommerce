<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="assets/images/logo-icon.png" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">Rukada</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="javascript:;">
                <div class="parent-icon"><i class='bx bx-home-circle'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">product manage</div>
            </a>
            <ul>
                 <li>
                        <a href="{{ route('vendor.product.index') }}">
                            <i class="bx bx-right-arrow-alt"></i>Products
                        </a>
                    </li>

            </ul>
        </li>
         <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i>
                </div>
                <div class="menu-title">order manage</div>
            </a>
            <ul>
                 <li>
                        <a href="{{ route('vendor.order') }}">
                            <i class="bx bx-right-arrow-alt"></i>orders
                        </a>
                    </li>

            </ul>
        </li>
    </ul>
    <!--end navigation-->
</div>

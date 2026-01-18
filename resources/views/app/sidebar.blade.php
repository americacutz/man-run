<!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image"  src="C:\Users\gilme\OneDrive\Desktop\IMG-20230127-WA0007.jpg" alt="Imagen de perfil">
        </div>
        <div class="info">
          <a href="#" class="d-block"></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
      
          <!-- <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Consolas
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../../index.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v1</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../index2.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v2</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../index3.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v3</p>
                </a>
              </li>
            </ul>
          </li> -->
      
          @if(validar_permiso_rol(auth()->user()->idrol,'ROL'))
          <li class="nav-item">
            <a href="{{action('RolController@listado')}}" class="nav-link">
              <i class="nav-icon fas fa-user-tag"></i>
              <p>
                Roles
              </p>
            </a>
          </li>
          @endif
          @if(validar_permiso_rol(auth()->user()->idrol,'RECORD'))
          <li class="nav-item">
            <a href="{{action('RecordController@listado')}}" class="nav-link">
              <i class="nav-icon fas fa-user-tag"></i>
              <p>
                Records
              </p>
            </a>
          </li>
          @endif

          <li class="nav-item">
                <a href="http://localhost/game1/catalogo/perfilusuario/listado" class="nav-link">
                 <i class="bi bi-emoji-smile-fill"></i>
                  <p>Record Top 5</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="http://localhost/game1/catalogo/amigo/listado" class="nav-link">
                 <i class="bi bi-emoji-smile-fill"></i>
                  <p>Amigos</p>
                </a>
              </li>

          @if(validar_permiso_rol(auth()->user()->idrol,'PERMISOS'))
          <li class="nav-item">
            <a href="{{action('PermisoController@listado')}}" class="nav-link">
              <i class="nav-icon fas fa-lock"></i>
              <p>
                Permisos
              </p>
            </a>
          </li>
          @endif
              
               <li class="nav-item">
                <a href="http://localhost/game1/pagos/ventanilla" class="nav-link">
                 <i class="bi bi-emoji-smile-fill"></i>
                  <p>Ventanilla</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="http://localhost/game1/tienda" class="nav-link">
                 <i class="bi bi-emoji-smile-fill"></i>
                  <p>Tienda</p>
                </a>
              </li>



               <!-- Sidebar Menu -->
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
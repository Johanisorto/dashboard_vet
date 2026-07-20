<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Veterinario</title>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
body {
    margin:0;
    background:#f4f6f9;
    font-family:Arial, Helvetica, sans-serif;
}

.sidebar {
    width:270px;
    height:100%;
}

.main {
    margin-left:270px;
    padding:20px;
}

.logo {
    width:90px;
    height:90px;
    border-radius:50%;
}

.titulo {
    color:#0b6efd;
    font-weight:bold;
}

.card {
    border-radius:12px;
}

.submenu {
    background:#1976d2;
}

.submenu a {
    padding-left:40px;
    font-size:15px;
}

.submenu a:hover {
    background:#2196f3 !important;
    color:white;
}

button {
    font-weight:bold;
}

input, select, textarea {
    border-radius:8px !important;
}

.seccion-contenido {
    display: none;
}
</style>
</head>

<body>

<div class="w3-sidebar w3-bar-block w3-blue sidebar">
  <div class="w3-center w3-padding-32 w3-card">
    <img src="https://img.icons8.com/color/96/veterinarian.png" class="logo" alt="Logo">
    <h3>Clínica Veterinaria</h3>
    <p>Administrador</p>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('mascotas')">
    <i class="fa-solid fa-dog"></i> Mascotas <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="mascotas" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-lista-mascotas')">Lista de Mascotas</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-registro-pacientes')">Registro de Pacientes</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-actualizar-datos')">Actualizar Datos</a>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('cirugias')">
    <i class="fa-solid fa-stethoscope"></i> Cirugías <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="cirugias" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-calendario-cirugias')">Calendario de Cirugías</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-programar-cirugia')">Programar Cirugía</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-seguimiento-postop')">Seguimiento Postoperatorio</a>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('vacunas')">
    <i class="fa-solid fa-syringe"></i> Vacunación <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="vacunas" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-historial-vacunas')">Historial de Vacunación</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-registrar-vacuna')">Registrar Nueva Vacuna</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-proximas-vacunas')">Próximas Vacunas</a>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('farmacia')">
    <i class="fa-solid fa-capsules"></i> Farmacia <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="farmacia" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-inventario')">Inventario</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-entrada-medicamentos')">Entrada de Medicamentos</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-por-vencer')">Medicamentos por Vencer</a>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('facturacion')">
    <i class="fa-solid fa-file-invoice-dollar"></i> Facturación <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="facturacion" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-nueva-factura')">Nueva Factura</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-historial-facturas')">Historial de Facturas</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-pagos-pendientes')">Pagos Pendientes</a>
  </div>

  <button class="w3-button w3-block w3-left-align w3-hover-blue" onclick="toggleMenu('configuracion')">
    <i class="fa-solid fa-gear"></i> Configuración <i class="fa-solid fa-chevron-down w3-right"></i>
  </button>
  <div id="configuracion" class="submenu w3-hide">
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-datos-clinica')">Datos de la Clínica</a>
    <a href="#" class="w3-bar-item w3-button" onclick="mostrarSeccion('sec-usuarios')">Usuarios del Sistema</a>
    <a href="#" class="w3-bar-item w3-button" onclick="cerrarSesion()">Cerrar Sesión</a>
  </div>
</div>

<div class="main">
  <div class="w3-container">
    <h2 class="titulo">Dashboard Administrativo Veterinario</h2>

    <div id="sec-lista-mascotas" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-list"></i> Lista de Mascotas Registradas</h3>
      <table class="w3-table-all w3-hoverable w3-margin-top">
        <thead>
          <tr class="w3-blue">
            <th>ID</th><th>Mascota</th><th>Especie</th><th>Raza</th><th>Propietario</th><th>Acciones</th>
          </tr>
        </thead>
        <tr>
          <td>001</td><td>Firulais</td><td>Perro</td><td>Golden Retriever</td><td>Juan Pérez</td>
          <td><button class="w3-button w3-small w3-yellow w3-round" onclick="mostrarSeccion('sec-actualizar-datos')"><i class="fa-solid fa-pen"></i> Editar</button></td>
        </tr>
        <tr>
          <td>002</td><td>Michi</td><td>Gato</td><td>Siamés</td><td>María López</td>
          <td><button class="w3-button w3-small w3-yellow w3-round" onclick="mostrarSeccion('sec-actualizar-datos')"><i class="fa-solid fa-pen"></i> Editar</button></td>
        </tr>
      </table>
    </div>

    <div id="sec-registro-pacientes" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-plus"></i> Registro de Nuevos Pacientes</h3>
      <form>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Nombre de la Mascota</label><input class="w3-input w3-border" type="text"></div>
          <div class="w3-half"><label>Especie</label><input class="w3-input w3-border" type="text"></div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Raza</label><input class="w3-input w3-border" type="text"></div>
          <div class="w3-half"><label>Peso (kg)</label><input class="w3-input w3-border" type="number" step="0.1"></div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half"><label>DNI del Propietario</label><input class="w3-input w3-border" type="text"></div>
          <div class="w3-half">
            <label>Sexo</label>
            <select class="w3-select w3-border"><option>Macho</option><option>Hembra</option></select>
          </div>
        </div><br>
        <label>Alergias / Observaciones</label>
        <textarea class="w3-input w3-border" rows="3"></textarea><br>
        <button type="button" class="w3-button w3-green w3-round">Guardar Registro</button>
        <button type="reset" class="w3-button w3-red w3-round">Limpiar</button>
      </form>
    </div>

    <div id="sec-actualizar-datos" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-pen-to-square"></i> Actualizar Datos del Paciente</h3>
      <div class="w3-row-padding w3-margin-bottom">
        <div class="w3-threequarter">
          <input class="w3-input w3-border" type="text" placeholder="Ingresar ID o Nombre del Paciente a buscar...">
        </div>
        <div class="w3-quarter">
          <button class="w3-button w3-blue w3-block w3-round">Buscar</button>
        </div>
      </div>
      <form>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Nombre</label><input class="w3-input w3-border" type="text" value="Firulais"></div>
          <div class="w3-half"><label>Peso Actual (kg)</label><input class="w3-input w3-border" type="number" value="28.5"></div>
        </div><br>
        <label>Historial Clínico / Modificaciones</label>
        <textarea class="w3-input w3-border" rows="3">Paciente en buen estado general. Vacunas al día.</textarea><br>
        <button type="button" class="w3-button w3-blue w3-round">Actualizar Información</button>
      </form>
    </div>

    <div id="sec-calendario-cirugias" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-calendar-days"></i> Calendario de Cirugías</h3>
      <ul class="w3-ul w3-card-4 w3-margin-top">
        <li class="w3-padding-16">
          <span class="w3-large">Esterilización Canina</span><br>
          <span><strong>Paciente:</strong> Firulais | <strong>Fecha:</strong> Mañana - 09:00 AM</span>
        </li>
        <li class="w3-padding-16">
          <span class="w3-large">Limpieza Dental Profiláctica</span><br>
          <span><strong>Paciente:</strong> Michi | <strong>Fecha:</strong> Jueves - 11:30 AM</span>
        </li>
      </ul>
    </div>

    <div id="sec-programar-cirugia" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-calendar-plus"></i> Programar Nueva Cirugía</h3>
      <form>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Mascota / Paciente</label><input class="w3-input w3-border" type="text" placeholder="Ej: Firulais"></div>
          <div class="w3-half"><label>Cirujano Responsable</label><input class="w3-input w3-border" type="text" placeholder="Dr. Carlos Mendoza"></div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Tipo de Intervención</label><input class="w3-input w3-border" type="text"></div>
          <div class="w3-half"><label>Fecha y Hora</label><input class="w3-input w3-border" type="datetime-local"></div>
        </div><br>
        <button type="button" class="w3-button w3-blue w3-round">Agendar Cirugía</button>
      </form>
    </div>

    <div id="sec-seguimiento-postop" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-notes-medical"></i> Seguimiento Postoperatorio</h3>
      <form>
        <label>Seleccionar Paciente Quirúrgico</label>
        <select class="w3-select w3-border">
          <option>Firulais - Esterilización</option>
          <option>Michi - Limpieza Dental</option>
        </select><br><br>
        <label>Evolución y Medicación Postoperatoria</label>
        <textarea class="w3-input w3-border" rows="4" placeholder="Registrar constantes vitales, recuperación de la anestesia, analgésicos recetados..."></textarea><br>
        <button type="button" class="w3-button w3-green w3-round">Guardar Reporte</button>
      </form>
    </div>

    <div id="sec-historial-vacunas" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-book-medical"></i> Historial y Carnet de Vacunación</h3>
      <div class="w3-row-padding w3-margin-bottom">
        <div class="w3-threequarter">
          <input class="w3-input w3-border" id="buscarMascotaVacuna" type="text" placeholder="Ingrese nombre de la mascota o DNI del propietario...">
        </div>
        <div class="w3-quarter">
          <button class="w3-button w3-blue w3-block w3-round" onclick="buscarHistorialVacunas()"><i class="fa-solid fa-magnifying-glass"></i> Consultar Carnet</button>
        </div>
      </div>
      
      <!-- Detalle de Carnet Activo -->
      <div id="carnetHeader" class="w3-panel w3-light-grey w3-padding w3-leftbar w3-border-blue card" style="display:none;">
        <h4><strong>Paciente:</strong> <span id="carnetNombre">Firulais</span> | <strong>Especie:</strong> Canino</h4>
        <p><strong>Tutor:</strong> Juan Pérez | <strong>Próximo control general:</strong> 15/10/2026</p>
      </div>

      <table class="w3-table-all w3-hoverable w3-margin-top">
        <thead>
          <tr class="w3-blue">
            <th>Fecha Apl.</th>
            <th>Vacuna</th>
            <th>Lote / Lab</th>
            <th>Próxima Dosis</th>
            <th>Veterinario</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody id="tablaHistorialVacunas">
          <tr>
            <td>10/01/2026</td>
            <td>Rabia</td>
            <td>RB-2025 (Zoetis)</td>
            <td>10/01/2027</td>
            <td>Dr. Carlos Mendoza</td>
            <td><span class="w3-tag w3-green w3-round">Vigente</span></td>
          </tr>
          <tr>
            <td>15/03/2026</td>
            <td>Múltiple Octavante</td>
            <td>MO-884 (MSD)</td>
            <td>15/03/2027</td>
            <td>Dra. Ana Gómez</td>
            <td><span class="w3-tag w3-green w3-round">Vigente</span></td>
          </tr>
          <tr>
            <td>05/02/2025</td>
            <td>Desparasitación Interna</td>
            <td>DP-102 (Bayer)</td>
            <td>05/05/2025</td>
            <td>Dr. Carlos Mendoza</td>
            <td><span class="w3-tag w3-red w3-round">Vencida</span></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div id="sec-registrar-vacuna" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-syringe"></i> Registrar Aplicación de Vacuna</h3>
      <form id="formVacuna">
        <div class="w3-row-padding">
          <div class="w3-half">
            <label>Nombre de la Mascota</label>
            <input class="w3-input w3-border" type="text" placeholder="Ej. Firulais" required>
          </div>
          <div class="w3-half">
            <label>Tipo de Inmunización / Vacuna</label>
            <select class="w3-select w3-border" required>
              <option value="" disabled selected>Seleccione una opción</option>
              <option>Rabia</option>
              <option>Múltiple Octavante (Puppy / Anual)</option>
              <option>Triple Felina</option>
              <option>Leucemia Felina</option>
              <option>Tos de las Kennels (Bordetella)</option>
              <option>Desparasitación Interna/Externa</option>
            </select>
          </div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half">
            <label>Número de Lote y Laboratorio</label>
            <input class="w3-input w3-border" type="text" placeholder="Ej. Lote #99482 - Zoetis">
          </div>
          <div class="w3-half">
            <label>Veterinario Aplicador</label>
            <input class="w3-input w3-border" type="text" value="Dr. Carlos Mendoza">
          </div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half">
            <label>Fecha de Aplicación</label>
            <input class="w3-input w3-border" type="date" id="fechaAplicacion" required>
          </div>
          <div class="w3-half">
            <label>Fecha Próxima Dosis / Refuerzo</label>
            <input class="w3-input w3-border" type="date" id="fechaProxima" required>
          </div>
        </div><br>
        <label>Observaciones del Estado del Paciente</label>
        <textarea class="w3-input w3-border" rows="2" placeholder="Temperamento, temperatura previa, reacciones..."></textarea><br>
        <button type="button" class="w3-button w3-green w3-round" onclick="guardarVacuna()"><i class="fa-solid fa-floppy-disk"></i> Guardar en Carnet</button>
      </form>
    </div>

    <div id="sec-proximas-vacunas" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-clock"></i> Recordatorios y Próximas Vacunas Pendientes</h3>
      <p class="w3-text-gray">Monitoreo de vacunas programadas para vencer en los próximos 30 días.</p>
      
      <table class="w3-table-all w3-hoverable w3-margin-top">
        <thead>
          <tr class="w3-blue">
            <th>Mascota</th>
            <th>Propietario</th>
            <th>Contacto</th>
            <th>Vacuna / Refuerzo</th>
            <th>Vencimiento</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Michi</strong></td>
            <td>María López</td>
            <td>+123 998 877</td>
            <td>Triple Felina</td>
            <td><span class="w3-tag w3-orange w3-text-white w3-round">En 5 días</span></td>
            <td>
              <button class="w3-button w3-small w3-teal w3-round" onclick="enviarRecordatorio('Michi')">
                <i class="fa-solid fa-envelope"></i> Notificar Tutor
              </button>
            </td>
          </tr>
          <tr>
            <td><strong>Rocco</strong></td>
            <td>Pedro Gómez</td>
            <td>+123 554 112</td>
            <td>Refuerzo Antirrábico</td>
            <td><span class="w3-tag w3-amber w3-round">En 12 días</span></td>
            <td>
              <button class="w3-button w3-small w3-teal w3-round" onclick="enviarRecordatorio('Rocco')">
                <i class="fa-solid fa-envelope"></i> Notificar Tutor
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div id="sec-inventario" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-boxes-stacked"></i> Inventario de Farmacia y Suministros</h3>
      
      <div class="w3-row-padding w3-margin-top w3-margin-bottom">
        <div class="w3-half">
          <input class="w3-input w3-border" id="filtroFarmacia" type="text" onkeyup="filtrarInventario()" placeholder="🔍 Buscar medicamento por nombre o categoría...">
        </div>
        <div class="w3-half">
          <select class="w3-select w3-border" id="filtroEstado" onchange="filtrarInventario()">
            <option value="">Todos los estados</option>
            <option value="Disponible">Disponible</option>
            <option value="Stock Bajo">Stock Bajo / Crítico</option>
            <option value="Agotado">Agotado</option>
          </select>
        </div>
      </div>

      <table class="w3-table-all w3-hoverable" id="tablaInventario">
        <thead>
          <tr class="w3-teal">
            <th>Código</th>
            <th>Medicamento / Producto</th>
            <th>Categoría</th>
            <th>Stock Actual</th>
            <th>F. Vencimiento</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>MED-001</td>
            <td>Amoxicilina 250mg (Caja x 30)</td>
            <td>Antibiótico</td>
            <td>45 Cajas</td>
            <td>15/08/2026</td>
            <td><span class="w3-tag w3-green w3-round">Disponible</span></td>
            <td><button class="w3-button w3-small w3-light-grey w3-round" onclick="ajustarStock('MED-001')"><i class="fa-solid fa-plus-minus"></i> Ajustar</button></td>
          </tr>
          <tr>
            <td>MED-002</td>
            <td>Meloxicam 10ml Inyectable</td>
            <td>Analgésico / Antiinflamatorio</td>
            <td>3 Frascos</td>
            <td>02/09/2026</td>
            <td><span class="w3-tag w3-orange w3-round">Stock Bajo</span></td>
            <td><button class="w3-button w3-small w3-light-grey w3-round" onclick="ajustarStock('MED-002')"><i class="fa-solid fa-plus-minus"></i> Ajustar</button></td>
          </tr>
          <tr>
            <td>MED-003</td>
            <td>Ivermectina 1% (50ml)</td>
            <td>Antiparasitario</td>
            <td>0 Frascos</td>
            <td>10/11/2026</td>
            <td><span class="w3-tag w3-red w3-round">Agotado</span></td>
            <td><button class="w3-button w3-small w3-light-grey w3-round" onclick="ajustarStock('MED-003')"><i class="fa-solid fa-plus-minus"></i> Ajustar</button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div id="sec-entrada-medicamentos" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-cart-plus"></i> Recepción y Entrada de Suministros</h3>
      <form id="formEntradaMedicamentos">
        <div class="w3-row-padding">
          <div class="w3-half">
            <label>Nombre del Producto / Medicamento</label>
            <input class="w3-input w3-border" type="text" placeholder="Ej. Tramadol 50mg" required>
          </div>
          <div class="w3-half">
            <label>Categoría</label>
            <select class="w3-select w3-border" required>
              <option value="" disabled selected>Seleccione categoría</option>
              <option>Antibiótico</option>
              <option>Analgésico / Antiinflamatorio</option>
              <option>Antiparasitario</option>
              <option>Anestésico</option>
              <option>Insumo Médico / Curaciones</option>
            </select>
          </div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-quarter">
            <label>Cantidad Ingresada</label>
            <input class="w3-input w3-border" type="number" min="1" required>
          </div>
          <div class="w3-quarter">
            <label>N° Lote Fabricante</label>
            <input class="w3-input w3-border" type="text" placeholder="L-9021">
          </div>
          <div class="w3-half">
            <label>Proveedor / Distribuidora</label>
            <input class="w3-input w3-border" type="text" placeholder="Ej. VetPharma S.A.">
          </div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half">
            <label>Fecha de Vencimiento</label>
            <input class="w3-input w3-border" type="date" required>
          </div>
          <div class="w3-half">
            <label>Costo de Compra Unitario ($)</label>
            <input class="w3-input w3-border" type="number" step="0.01">
          </div>
        </div><br>
        <button type="button" class="w3-button w3-blue w3-round" onclick="guardarEntrada()"><i class="fa-solid fa-cart-arrow-down"></i> Ingresar al Inventario</button>
      </form>
    </div>

    <div id="sec-por-vencer" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-triangle-exclamation"></i> Control de Caducidad y Alertas</h3>
      
      <div class="w3-panel w3-pale-red w3-leftbar w3-border-red w3-padding card">
        <h4 class="w3-text-red"><i class="fa-solid fa-bell"></i> Lotes con Próximo Vencimiento (&lt; 60 días)</h4>
        <p>Asegúrese de dar prioridad de uso a estos lotes o gestionar devoluciones con los proveedores.</p>
      </div>

      <table class="w3-table-all w3-margin-top">
        <thead>
          <tr class="w3-red">
            <th>Producto</th>
            <th>Lote</th>
            <th>Ubicación</th>
            <th>Stock Restante</th>
            <th>Fecha Expiración</th>
            <th>Días Restantes</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Meloxicam 10ml</strong></td>
            <td>LT-4402</td>
            <td>Estante A-2</td>
            <td>3 unidades</td>
            <td>02/09/2026</td>
            <td><span class="w3-tag w3-red w3-round">45 días</span></td>
          </tr>
          <tr>
            <td><strong>Suero Fisiológico 500ml</strong></td>
            <td>LT-8810</td>
            <td>Almacén B</td>
            <td>12 unidades</td>
            <td>28/09/2026</td>
            <td><span class="w3-tag w3-amber w3-round">71 días</span></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div id="sec-nueva-factura" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-file-circle-plus"></i> Emitir Nueva Factura</h3>
      <form>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Cliente / Propietario</label><input class="w3-input w3-border" type="text"></div>
          <div class="w3-half"><label>DNI / RUC</label><input class="w3-input w3-border" type="text"></div>
        </div><br>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Concepto / Servicio</label><input class="w3-input w3-border" type="text" placeholder="Ej: Consulta + Vacunación"></div>
          <div class="w3-half"><label>Monto Total ($)</label><input class="w3-input w3-border" type="number" step="0.01"></div>
        </div><br>
        <button type="button" class="w3-button w3-green w3-round">Generar e Imprimir Factura</button>
      </form>
    </div>

    <div id="sec-historial-facturas" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-receipt"></i> Historial de Facturas</h3>
      <table class="w3-table-all w3-margin-top">
        <thead><tr class="w3-light-grey"><th>N° Factura</th><th>Cliente</th><th>Monto</th><th>Estado</th></tr></thead>
        <tr><td>F-00102</td><td>Juan Pérez</td><td>$45.00</td><td><span class="w3-tag w3-green">Pagado</span></td></tr>
        <tr><td>F-00103</td><td>María López</td><td>$120.00</td><td><span class="w3-tag w3-green">Pagado</span></td></tr>
      </table>
    </div>

    <div id="sec-pagos-pendientes" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-money-bill-transfer"></i> Pagos Pendientes / Cuentas por Cobrar</h3>
      <table class="w3-table-all w3-margin-top">
        <thead><tr class="w3-red"><th>Cliente</th><th>Servicio</th><th>Monto Pendiente</th><th>Acción</th></tr></thead>
        <tr>
          <td>Carlos Ruiz</td><td>Cirugía Ortopédica</td><td>$250.00</td>
          <td><button class="w3-button w3-small w3-green w3-round">Registrar Pago</button></td>
        </tr>
      </table>
    </div>

    <div id="sec-datos-clinica" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-hospital"></i> Configuración de la Clínica</h3>
      <form>
        <div class="w3-row-padding">
          <div class="w3-half"><label>Nombre Comercial</label><input class="w3-input w3-border" type="text" value="Clínica Veterinaria San Antón"></div>
          <div class="w3-half"><label>Teléfono de Contacto</label><input class="w3-input w3-border" type="text" value="+123 456 789"></div>
        </div><br>
        <label>Dirección Física</label>
        <input class="w3-input w3-border" type="text" value="Av. Principal #456, Ciudad"><br>
        <button type="button" class="w3-button w3-blue w3-round">Guardar Cambios</button>
      </form>
    </div>

    <div id="sec-usuarios" class="seccion-contenido w3-card w3-white w3-padding card">
      <h3><i class="fa-solid fa-users-gear"></i> Gestión de Usuarios del Sistema</h3>
      <ul class="w3-ul w3-card-4 w3-margin-top">
        <li class="w3-padding-16">
          <strong>Dr. Carlos Mendoza</strong> - <span class="w3-tag w3-blue">Administrador</span>
        </li>
        <li class="w3-padding-16">
          <strong>Dra. Ana Gómez</strong> - <span class="w3-tag w3-teal">Veterinario</span>
        </li>
      </ul><br>
      <button type="button" class="w3-button w3-green w3-round"><i class="fa-solid fa-user-plus"></i> Agregar Nuevo Usuario</button>
    </div>

  </div>
</div>

<script>

function toggleMenu(id) {
  var menu = document.getElementById(id);
  if (menu.classList.contains("w3-hide")) {
    menu.classList.remove("w3-hide");
  } else {
    menu.classList.add("w3-hide");
  }
}

function mostrarSeccion(idSeccion) {
  var secciones = document.getElementsByClassName("seccion-contenido");
  for (var i = 0; i < secciones.length; i++) {
    secciones[i].style.display = "none";
  }
  
  var seccionActiva = document.getElementById(idSeccion);
  if (seccionActiva) {
    seccionActiva.style.display = "block";
  }
}

function buscarHistorialVacunas() {
  var busqueda = document.getElementById("buscarMascotaVacuna").value;
  if(busqueda.trim() !== ""){
    document.getElementById("carnetHeader").style.display = "block";
    document.getElementById("carnetNombre").innerText = busqueda;
  } else {
    alert("Por favor ingrese un nombre para consultar.");
  }
}

function guardarVacuna() {
  alert("¡Vacuna registrada con éxito en el expediente!");
  document.getElementById("formVacuna").reset();
}

function enviarRecordatorio(mascota) {
  alert("Notificación de recordatorio enviada con éxito al propietario de " + mascota);
}

function filtrarInventario() {
  var inputTexto = document.getElementById("filtroFarmacia").value.toLowerCase();
  var selectEstado = document.getElementById("filtroEstado").value.toLowerCase();
  var tabla = document.getElementById("tablaInventario");
  var tr = tabla.getElementsByTagName("tr");

  for (var i = 1; i < tr.length; i++) {
    var tdNombre = tr[i].getElementsByTagName("td")[1];
    var tdEstado = tr[i].getElementsByTagName("td")[5];
    
    if (tdNombre && tdEstado) {
      var textoNombre = tdNombre.textContent || tdNombre.innerText;
      var textoEstado = tdEstado.textContent || tdEstado.innerText;
      
      var coincideTexto = textoNombre.toLowerCase().indexOf(inputTexto) > -1;
      var coincideEstado = selectEstado === "" || textoEstado.toLowerCase().indexOf(selectEstado) > -1;

      if (coincideTexto && coincideEstado) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }
  }
}

function ajustarStock(codigo) {
  var nuevoStock = prompt("Ingrese la actualización de stock para el ítem " + codigo + ":");
  if (nuevoStock !== null && nuevoStock !== "") {
    alert("Stock actualizado a: " + nuevoStock);
  }
}

function guardarEntrada() {
  alert("Suministro registrado y sumado al inventario.");
  document.getElementById("formEntradaMedicamentos").reset();
}

function cerrarSesion() {
  if (confirm("¿Estás seguro de que deseas cerrar sesión?")) {
    alert("Sesión finalizada correctamente.");
  }
}

window.onload = function() {
  mostrarSeccion('sec-registro-pacientes');
  toggleMenu('mascotas');
};
</script>

</body>
</html>
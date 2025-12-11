<?php
include("connection.php");
$con = connection();

$sql = "SELECT * FROM users";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NEXUS - Plataforma de Aprendizaje</title>
  <link rel="stylesheet" href="Estilos_Programas.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans text-[#002f4b]">

<!-- Header -->
 
<header class="border-b p-4 flex justify-between items-center">
  <!-- Logo y subtítulo -->
 <div class="flex items-center">
        
        <a href="index.php" class="mr-2 flex-shrink-0">
            <img src="IMAGENES PROYECTO\Capa_1.png" alt="Nexus" class="w-8 h-8"> 
        </a>
        
        <div>
            <a href="Nexus_SN.php" class="block no-underline">
                <span class="text-lg font-bold text-[#0F4D6B]">NEXUS</span>
            </a>
            
            <p class="font-normal text-xs text-[#0F4D6B]">Plataforma de Aprendizaje Personalizado</p>
        </div>
        
    </div>
   

  <!-- Iconos + Menú + Lupa -->
  <div class="flex items-center space-x-4">

<!-- ICONO NOTIFICACIONES -->
<div class="relative h-10 flex items-center justify-center -mr-2 text-[#0F4D6B] z-50">

  <button id="btnNotificaciones">
    <img src="IMAGENES PROYECTO/Notifications Button.png" class="w-5 h-5 object-contain">
  </button>

  <!-- PANEL -->
  <div id="panelNotificaciones"
     class="hidden absolute right-0 top-10 w-80 bg-white border border-nexus-red rounded-xl shadow-lg z-50
            opacity-0 translate-y-2 transition-all duration-200 ease-out">


    <!-- encabezado -->
    <div class="flex items-center justify-between px-4 py-2 border-b">
      <span class="text-[16px] font-semibold text-chathams-blue">Notificaciones</span>

      <div class="flex items-center gap-3">

        <!-- icono check -->
        <div class="relative group cursor-pointer">
          <img src="IMAGENES PROYECTO\check.svg" class="w-5 h-5">
          <span
            class="absolute top-6 -left-4 bg-black text-white text-xs px-2 py-1 rounded 
                   opacity-0 group-hover:opacity-100 transition">
            Marcar como leído
          </span>
        </div>

        <!-- icono ajustes -->
        <div class="relative group cursor-pointer">
          <img src="IMAGENES PROYECTO\settings.svg" class="w-5 h-5">
          <span
            class="absolute top-6 -left-12 bg-black text-white text-xs px-2 py-1 rounded 
                   opacity-0 group-hover:opacity-100 transition">
            Preferencias de notificación
          </span>
        </div>

      </div>
    </div>

    <!-- cuerpo -->
    <div class="p-4 text-center text-sm text-chathams-blue">
      No tienes notificaciones
    </div>

    <!-- footer -->
    <div class="text-center py-2 border-t">
      <a href="#" class="text-nexus-red font-semibold text-sm hover:underline">Ver todo</a>
    </div>
  </div>
</div>


  <!-- ICONO USUARIO -->
  <div class="relative h-10 flex items-center justify-center text-[#0F4D6B] z-50">

    <button id="btnMenuUsuario" aria-label="Perfil" class="h-10 flex items-center justify-center">
        <img src="IMAGENES PROYECTO\User.png" alt="Usuario" class="w-5 h-5 object-contain" />
    </button>
    
    <div id="panelMenuUsuario"
         class="hidden absolute right-0 top-10 w-48 bg-white border border-nexus-red rounded-xl shadow-lg z-50
                opacity-0 translate-y-2 transition-all duration-200 ease-out">
        
        <nav class="py-2 text-chathams-blue text-lg font-normal">
            
            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Perfil</a>
            
            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Mis programas</a>
            
            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Mis suscripciones</a>
            
            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Informes</a>

            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Mi cuenta</a>
            
            <div class="border-t mx-4 my-2"></div>
            
            <a href="#" class="block px-4 py-2 hover:bg-gray-100">Salir</a>
            
        </nav>
    </div>
</div>

   <!-- Navegación -->
    <nav class="text-xs space-x-1 text-[#0F4D6B] hidden md:block">
    <a href="index.php">Inicio Rápido</a> |
    <a href="Nexus_Programas.php">Estudios</a> |
    <a href="Nexus_Matriculate.php">Matricúlate</a> |
    <a href="Nexus_Equipo.php">Plantilla y Equipo</a> |
    <a href="Nexus_Eventos.php">Eventos</a> |
    <a href="Nexus_LP.php">La plataforma</a> |

    <div class="relative inline-block group">
        
        <a href="#" class="inline-block hover:underline">Más</a>
        
        <div id="panelMenuMas"
             class="absolute right-0 top-full w-56 bg-white border border-nexus-red rounded-xl shadow-lg z-40
                    hidden group-hover:block 
                    opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0
                    transition-all duration-200 ease-out">
            
            <nav class="py-2 text-chathams-blue text-lg font-normal">
                
                <a href="Nexus_Contacto.php" class="block px-4 py-2 hover:bg-gray-100 border-b">Contacto</a>
                <a href="Nexus_TyC.php" class="block px-4 py-2 hover:bg-gray-100 border-b">Términos y condiciones</a>
                <a href="Nexus_PDP.php" class="block px-4 py-2 hover:bg-gray-100 border-b">Política de privacidad</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b">Planes y precios</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100 border-b">Reserva online</a>
                <a href="#" class="block px-4 py-2 hover:bg-gray-100">Portafolio</a>
                
            </nav>
        </div>
    </div>
</nav>
</header>

<!-- Hero -->
<section class="relative h-[400px] bg-cover bg-center" style="background-image: url('IMAGENES  HERO/IMG_HERO_SESION_PROGRAMAS.jpg');">
  <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-center text-white text-center px-4">
    <h1 class="bg-[#0F4D6B] text-4xl font-bold mb-4 px-6 py-3 text-center rounded-md" >Los Programas</h1>
  </div>
</section>

    <!-- Sección Programas -->
    <section class="programas">

        <div class="grid-programas">
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\IA-2.jpg" alt="Programa 1">
                <h3>Inteligencia Artificial </h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\microscopio-ciencia-min-e1475005503352.jpg" alt="Programa 1">
                <h3>Estudios de la Ciencia</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\images.jpg" alt="Programa 1">
                <h3>Estudios de la Comunicación</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\images (1).jpg" alt="Programa 1">
                <h3>Estudios de la Economía</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\1-copia.jpg" alt="Programa 1">
                <h3>Estudios Globales</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\bellas-artes-e1576727081766.jpg" alt="Programa 1">
                <h3>Estudios del Arte</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\images (2).jpg" alt="Programa 1">
                <h3>Estudios Ambientales</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\images (3).jpg" alt="Programa 1">
                <h3>Estudios de la Historia</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\ingles-1.jpg" alt="Programa 1">
                <h3>Estudios de Inglés</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
            <div class="card-programa">
                <img src="IMAGENES SESION PROGRAMAS\images (4).jpg" alt="Programa 1">
                <h3>Tecnologías de Fabricación</h3>
                <button class="button-red" onclick="openProgramModal()">Ver más</button>
            </div>
    </section>

     <!-- Sección Opciones Academicas -->

  <section class="opciones-academicas">
    <h2 class="titulo-opciones-academicas">Opciones Académicas</h2>

    <div class="opciones-academicas-grid">
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\laptop.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Educacion Online</h3>
      <p class="opciones-academicas-desc">Programas académicos estructurados para construir una base sólida de conocimientos. Ideal para quienes buscan formación completa, progresiva y orientada al desarrollo profesional.</p>
    </div>
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\badge-check.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Grados</h3>
      <p class="opciones-academicas-desc">Aprende habilidades específicas y obtén certificados reconocidos que impulsan tu perfil. Programas cortos, prácticos y enfocados en el dominio de competencias clave.</p>
    </div>
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\features.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Certificados</h3>
      <p class="opciones-academicas-desc">Aplicamos principios de neurociencia para detectar tu curva de olvido y adaptar el contenido en tiempo real, garantizando la retención a largo plazo.</p>
    </div>
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\world.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Programa Internacional</h3>
      <p class="opciones-academicas-desc">Vive una experiencia educativa global con contenidos actualizados y estándares internacionales. Amplía tus oportunidades, conecta con nuevas perspectivas y fortalece tu perfil para el mundo.</p>
    </div>
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\graduation-cap.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Formación Profesional</h3>
      <p class="opciones-academicas-desc">Desarrolla competencias técnicas y prácticas alineadas con las necesidades reales del mercado. Formación orientada a la empleabilidad, la especialización y el crecimiento laboral.</p>
    </div>
    <!-- Tarjeta 1 -->
    <div class="opciones-academicas-card">
      <img src="IMAGENES PROYECTO\following.png" alt="Icono Cerebro" class="w-12 h-12 mx-auto mb-4 object-contain">
      <h3 class="opciones-academicas-titulo">Servicios Comunitarios</h3>
      <p class="opciones-academicas-desc">Participa en espacios de aprendizaje colaborativo y actividades sociales que fortalecen tu impacto en la comunidad. Aprende compartiendo, ayudando y generando valor para los demás.</p>
    </div>
</section>

<!-- Contacto -->
<section class="flex flex-col md:flex-row">
  <!-- Columna izquierda -->
  <div class="w-full md:w-1/2 bg-white flex justify-center items-start p-8">
    <div class="max-w-md text-left mt-10">
      <div class="flex items-center mb-4">
        <img src="IMAGENES PROYECTO\Capa_1.png" alt="Nexus" class="w-10 h-10 mr-3">
        <div>
          <h3 class="text-[24px] font-bold">NEXUS</h3>
          <p class="text-[13px]">Plataforma de Aprendizaje Personalizado</p>
        </div>
      </div>
      <p class="text-[16px]">
        En Nexus conectamos tu potencial con nuevas oportunidades. Somos un espacio donde el aprendizaje se transforma en crecimiento, y donde cada usuario encuentra un camino diseñado para avanzar con propósito...
      </p>
    </div>
  </div>
<!-- Columna derecha -->
 <div class="w-full md:w-1/2 bg-[#CAE6F5] flex justify-center items-center p-8">
     <form id="formulario-contacto" onsubmit="handleSubmit(event)" 
      action="insert_user.php" method="POST" 
      class="max-w-md bg-white p-6 rounded-lg shadow-md w-full">

    <h3 class="text-[24px] font-bold mb-6">Contáctanos</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Nombre -->
      <div>
        <label class="text-sm font-semibold block mb-1">Nombre *</label>
        <input type="text" name="name" required 
               class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-[#0F4D6B]" />
      </div>

      <!-- Apellido -->
      <div>
        <label class="text-sm font-semibold block mb-1">Apellido *</label>
        <input type="text" name="lastname" required 
               class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-[#0F4D6B]" />
      </div>
    </div>


    <!-- Username -->
    <div class="mt-4">
      <label class="text-sm font-semibold block mb-1">Username *</label>
      <input type="tel" name="username" required 
             class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-[#0F4D6B]" />
    </div>

    <!-- Contraseña -->
    <div class="mt-4">
      <label class="text-sm font-semibold block mb-1">Contraseña *</label>
      <input type="tel" name="password" required 
             class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-[#0F4D6B]" />
    </div>

    <!-- Email -->
    <div class="mt-4">
      <label class="text-sm font-semibold block mb-1">Email *</label>
      <input type="email" name="email" required 
             class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-[#0F4D6B]" />
    </div>

    <!-- Botón -->
    <button type="submit" value="Agregar"
            class="bg-nexus-red text-white text-sm font-semibold mt-6 px-6 py-2 rounded hover:bg-red-700 transition">
      ENVIAR
    </button>
  </form>
</div>

</section>
   
<!-- Footer -->
<footer class="bg-[#002f4b] text-white text-sm p-10 grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <div>
        <h4 class="font-bold mb-2">Enlaces Directos</h4>
        <ul class="space-y-1">
            <li><a href="Nexus_SN.php">Sobre Nosotros</a></li>
            <li><a href="Nexus_Programas.php">Estudios</a></li>
            <li><a href="Nexus_Eventos.php">Eventos</a></li>
            <li><a href="Nexus_Contacto.php">Soporte financiero</a></li>
        </ul>
    </div>
    
    <div>
        <h4 class="font-bold mb-2">Contacto</h4>
        <p>Oficina de registro<br>
        Tel: +52-1-33-1250-9548<br>
        atención@nexusmail.com</p>
    </div>
    
    <div>
        <h4 class="font-bold mb-2">Protección de Datos</h4>
        <ul class="space-y-1">
            <li><a href="Nexus_PTD.php">Política de tratamiento de datos personales</a></li>
            <li><a href="Nexus_PDP.php">Política de Privacidad</a></li>
            <li><a href="Nexus_TyC.php">Términos y condiciones</a></li>
        </ul>
    </div>
    
</footer>
    <!-- ============================ MODALES ============================ -->
    <div id="overlay-programas" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"></div>

<div id="modal-proximamente" class="modal hidden fixed inset-0 flex items-center justify-center z-50">
  <div class="bg-white w-[90%] max-w-md p-6 rounded-xl shadow-lg text-center">
    <h2 class="text-2xl font-bold text-[#0F4D6B] mb-4">Información del Programa</h2>
    <p class="text-xl font-semibold text-gray-700 mb-6">Este Programa estará disponible muy pronto.</p>
    <button onclick="closeProgramModal()" class="bg-nexus-red text-white px-6 py-3 rounded-md hover:bg-red-700 transition">Entendido</button>
  </div>
</div> 
<!-- ============================ MODAL DE ÉXITO FORMULARIO ============================ -->
<div id="overlay-formulario" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"></div>

<div id="modal-exito" class="modal hidden fixed inset-0 flex items-center justify-center z-50">
  <div class="bg-white w-[90%] max-w-md p-6 rounded-xl shadow-lg text-center">
    <h2 class="text-2xl font-bold text-[#0F4D6B] mb-4">Formulario Enviado</h2>
    <p class="text-gray-700 text-lg mb-6">Tu información ha sido enviada con éxito. Gracias por contactarnos.</p>

    <button onclick="closeSuccessModal()"
            class="bg-nexus-red text-white px-6 py-3 rounded-md hover:bg-red-700 transition">
      Entendido
    </button>
  </div>
</div>
<script>
    
    // 2. Lógica para el Menú de Notificaciones
    document.getElementById("btnNotificaciones").addEventListener("click", () => {
        const panel = document.getElementById("panelNotificaciones");
        
        // Cierra el menú de usuario si está abierto (para evitar superposición)
        const userPanel = document.getElementById("panelMenuUsuario");
        if (!userPanel.classList.contains("hidden")) {
            userPanel.classList.add("hidden", "opacity-0", "translate-y-2");
        }

        panel.classList.toggle("hidden");
        setTimeout(() => {
            panel.classList.toggle("opacity-0");
            panel.classList.toggle("translate-y-2");
        }, 10);
    });

    // 3. Lógica para el Menú de Usuario
    document.getElementById("btnMenuUsuario").addEventListener("click", () => {
        const panel = document.getElementById("panelMenuUsuario");
        
        // Cierra el panel de notificaciones si está abierto
        const notifPanel = document.getElementById("panelNotificaciones");
        if (!notifPanel.classList.contains("hidden")) {
            notifPanel.classList.add("hidden", "opacity-0", "translate-y-2");
        }

        panel.classList.toggle("hidden");
        setTimeout(() => {
            panel.classList.toggle("opacity-0");
            panel.classList.toggle("translate-y-2");
        }, 10);
    });
</script>
<script>
    // ... Tus otras funciones de menú y botones van aquí ...

    const programaModal = document.getElementById('modal-proximamente');
    const programaOverlay = document.getElementById('overlay-programas');

    function openProgramModal() {
        programaModal.classList.remove('hidden');
        programaOverlay.classList.remove('hidden');
        // Opcional: añade transiciones de opacidad si usas Tailwind para ellas
        // setTimeout(() => {
        //     programaModal.classList.remove('opacity-0');
        // }, 10);
    }

    function closeProgramModal() {
        // Opcional: añade transiciones inversas si las usaste al abrir
        // programaModal.classList.add('opacity-0');
        
        setTimeout(() => {
            programaModal.classList.add('hidden');
            programaOverlay.classList.add('hidden');
        }, 10); // Un pequeño retraso para la sensación de cierre
    }

    // Asegura que al hacer clic en el overlay se cierre el modal (buena práctica UX)
    programaOverlay.addEventListener('click', closeProgramModal);
</script>
<script>
  // ==================== MODAL DE ÉXITO FORMULARIO ====================

  const successModal = document.getElementById('modal-exito');
  const successOverlay = document.getElementById('overlay-formulario');

  function openSuccessModal() {
      successModal.classList.remove('hidden');
      successOverlay.classList.remove('hidden');
  }

  function closeSuccessModal() {
      setTimeout(() => {
          successModal.classList.add('hidden');
          successOverlay.classList.add('hidden');
      }, 10);
  }

  // Cerrar al hacer clic fuera (overlay)
  successOverlay.addEventListener('click', closeSuccessModal);
</script>
<script>
function handleSubmit(event) {
    
    openSuccessModal();
}
</script>
</body>
</html>
@extends('layouts.app')

@section('title', 'Política de privacidad')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-petroleo/15 p-8 shadow-sm space-y-5">
    <header class="space-y-1 border-b border-petroleo/10 pb-4">
        <h1 class="text-2xl font-bold text-tinta">Política de privacidad</h1>
        <p class="text-xs text-tinta/70">
            Rooms-Match · Proyecto académico de Desarrollo de Aplicaciones Web (Incremento 1)
        </p>
    </header>

    <div class="text-sm text-tinta bg-coral/10 border border-coral/30 rounded-xl p-4">
        <p class="font-semibold text-coral mb-1">Entorno académico y datos de demostración ficticios</p>
        <p>
            Esta aplicación forma parte de un proyecto educativo del ciclo de Desarrollo de Aplicaciones Web.
            Todos los usuarios, cuentas de prueba y datos mostrados en la demostración son ficticios.
            No se deben introducir datos personales reales en los formularios.
        </p>
    </div>

    <section class="space-y-2 text-sm text-tinta/85 leading-relaxed">
        <h2 class="text-base font-semibold text-petroleo">1. Datos mínimos que se recogen</h2>
        <p>
            Siguiendo el principio de minimización de datos, únicamente se solicitan y almacenan los datos
            necesarios para el funcionamiento básico del perfil en este incremento: nombre, correo electrónico,
            contraseña, rol (inquilino o propietario), sector profesional, ciudad y una breve descripción
            voluntaria (biografía). No se solicitan ni se registran número de teléfono, dirección postal ni
            documentos de identidad.
        </p>
    </section>

    <section class="space-y-2 text-sm text-tinta/85 leading-relaxed">
        <h2 class="text-base font-semibold text-petroleo">2. Finalidad del tratamiento</h2>
        <p>
            Los datos se utilizan exclusivamente para permitir el registro, el inicio y cierre de sesión,
            la asignación del panel correspondiente al rol de la persona usuaria y la visualización o edición
            de su propio perfil dentro de la aplicación.
        </p>
    </section>

    <section class="space-y-2 text-sm text-tinta/85 leading-relaxed">
        <h2 class="text-base font-semibold text-petroleo">3. Medidas de seguridad y protección</h2>
        <p>
            Las contraseñas se almacenan cifradas mediante algoritmo de hash (bcrypt) y nunca en texto plano.
            Los formularios incluyen protección CSRF, los datos se validan en el servidor, las consultas a la
            base de datos se realizan mediante el ORM del framework y el acceso a las zonas privadas y funciones
            por rol se controla en el servidor.
        </p>
    </section>

    <section class="space-y-2 text-sm text-tinta/85 leading-relaxed">
        <h2 class="text-base font-semibold text-petroleo">4. Derechos de la persona usuaria</h2>
        <p>
            En esta versión de demostración no existe un canal de solicitudes; la persona usuaria puede
            consultar y modificar en cualquier momento los datos de su propio perfil desde la sección de perfil
            una vez iniciada la sesión, y los datos de prueba se eliminan al reiniciar la base de datos.
        </p>
    </section>
</div>
@endsection
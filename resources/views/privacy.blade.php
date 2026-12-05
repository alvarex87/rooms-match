@extends('layouts.app')

@section('title', 'Política de privacidad')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm space-y-5">
    <header class="space-y-1 border-b border-slate-100 pb-4">
        <h1 class="text-2xl font-bold text-slate-900">Política de privacidad</h1>
        <p class="text-xs text-slate-500">
            Rooms-Match · Proyecto académico de Desarrollo de Aplicaciones Web (Incremento 1)
        </p>
    </header>

    <div class="text-sm text-amber-900 bg-amber-50 border border-amber-200 rounded-xl p-4">
        <p class="font-semibold mb-1">Entorno académico y datos de demostración ficticios</p>
        <p>
            Esta aplicación forma parte de un proyecto educativo del ciclo de Desarrollo de Aplicaciones Web.
            Todos los usuarios, cuentas de prueba y datos mostrados en la demostración son ficticios.
            No se deben introducir datos personales reales en los formularios.
        </p>
    </div>

    <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
        <h2 class="text-base font-semibold text-slate-900">1. Datos mínimos que se recogen</h2>
        <p>
            Siguiendo el principio de minimización de datos, únicamente se solicitan y almacenan los datos
            necesarios para el funcionamiento básico del perfil en este incremento: nombre, correo electrónico,
            contraseña, rol (inquilino o propietario), sector profesional, ciudad y una breve descripción
            voluntaria (biografía). No se solicitan ni se registran número de teléfono, dirección postal ni
            documentos de identidad.
        </p>
    </section>

    <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
        <h2 class="text-base font-semibold text-slate-900">2. Finalidad del tratamiento</h2>
        <p>
            Los datos se utilizan exclusivamente para permitir el registro, el inicio y cierre de sesión,
            la asignación del panel correspondiente al rol de la persona usuaria y la visualización o edición
            de su propio perfil dentro de la aplicación.
        </p>
    </section>

    <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
        <h2 class="text-base font-semibold text-slate-900">3. Medidas de seguridad y protección</h2>
        <p>
            Las contraseñas se almacenan cifradas mediante algoritmo de hash (bcrypt) y nunca en texto plano.
            Los formularios incluyen protección CSRF, los datos se validan en el servidor, las consultas a la
            base de datos se realizan mediante el ORM del framework y el acceso a las zonas privadas y funciones
            por rol se controla en el servidor.
        </p>
    </section>

    <section class="space-y-2 text-sm text-slate-700 leading-relaxed">
        <h2 class="text-base font-semibold text-slate-900">4. Derechos de la persona usuaria</h2>
        <p>
            La persona usuaria puede consultar y modificar en cualquier momento los datos de su propio perfil
            desde la sección de perfil una vez iniciada la sesión, así como solicitar la eliminación o corrección
            de sus datos de prueba dentro del entorno del proyecto conforme a los principios del RGPD.
        </p>
    </section>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Mi Perfil - Creando Vida | Unión CBTA 35')

@section('content')
<div class="w-full bg-gray-100 text-gray-800 flex-grow">

    <!-- PORTADA SUPERIOR VERDE -->
    <div class="bg-gradient-to-r from-green-800 to-emerald-700 h-44 w-full relative">
        <div class="max-w-7xl mx-auto px-6 pt-6 flex justify-end">
            <span class="bg-green-950/50 border border-green-400/40 text-green-100 text-xs font-semibold px-3 py-1 rounded-full">
                <i class="fa-solid fa-id-card mr-1"></i> Credencial Digital • CBTA 35
            </span>
        </div>
    </div>

    <!-- CONTENIDO DEL PERFIL -->
    <div class="max-w-7xl mx-auto px-6 -mt-20 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- COLUMNA IZQUIERDA: TARJETA DE IDENTIDAD -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
                    <!-- Avatar -->
                    <div class="w-28 h-28 mx-auto rounded-full bg-green-700 border-4 border-white shadow-lg flex items-center justify-center text-white text-4xl font-extrabold">
                        JR
                    </div>

                    <h2 class="text-xl font-extrabold text-gray-900 mt-4" id="perfil-nombre">
                        {{ Auth::user()->name ?? 'Julian Ramirez' }}
                    </h2>
                    <p class="text-xs font-semibold text-green-700 mt-0.5">
                        Brigadista Ambiental • 3°B
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        Centro de Bachillerato Tecnológico Agropecuario No. 35
                    </p>

                    <!-- Métricas personales -->
                    <div class="grid grid-cols-3 gap-2 my-6 py-4 border-y border-gray-100">
                        <div>
                            <p class="text-lg font-extrabold text-gray-900">68</p>
                            <p class="text-[11px] text-gray-500">Árboles</p>
                        </div>
                        <div class="border-x border-gray-100">
                            <p class="text-lg font-extrabold text-green-700">4</p>
                            <p class="text-[11px] text-gray-500">Jornadas</p>
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-gray-900">24h</p>
                            <p class="text-[11px] text-gray-500">Servicio</p>
                        </div>
                    </div>

                    <!-- Botón Constancia -->
                    <button type="button" onclick="mostrarConstancia()"
                            class="w-full bg-green-700 hover:bg-green-800 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-file-certificate"></i> Ver Constancia de Participación
                    </button>
                </div>

                <!-- INSIGNIAS OBTENIDAS -->
                <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                    <h3 class="text-sm font-extrabold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-award text-amber-500"></i> Insignias Ecológicas
                    </h3>
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="p-3 rounded-xl bg-green-50 border border-green-200">
                            <i class="fa-solid fa-seedling text-green-600 text-2xl mb-1"></i>
                            <p class="text-[11px] font-bold text-gray-800 leading-tight">Primer Brote</p>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                            <i class="fa-solid fa-mountain text-emerald-700 text-2
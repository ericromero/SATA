<x-layouts.app>
    <x-slot name="header">
        <h2>Integrar Usuarios</h2>
    </x-slot>

    <div style="padding: 20px;">

        @if(session('success'))
            <div style="background-color: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px; margin-bottom: 15px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Barra de herramientas -->
        <div style="margin-bottom: 20px;">
            <a href="/usuarios/consultar-academicos" style="text-decoration: none; color: black; border: 1px solid #ccc; padding: 5px 10px; background-color: #f9f9f9; font-size: 14px; margin-right: 5px;">
                Volver a Académicos
            </a>

            <input type="text" placeholder="Ingrese algún dato" style="border: 1px solid #ccc; padding: 5px; width: 250px; font-size: 14px; margin-right: 5px;">

            <button style="border: 1px solid #ccc; padding: 5px 10px; background-color: #f9f9f9; font-size: 14px; cursor: pointer;">
                Filtros
            </button>
        </div>

        <!-- Tabla Clásica de Alumnos Candidatos -->
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #ccc; background-color: white;">
            <thead style="background-color: #f3f4f6;">
                <tr>
                    <th style="padding: 10px; border: 1px solid #ccc; text-align: left; font-size: 14px;">Nombre Completo</th>
                    <th style="padding: 10px; border: 1px solid #ccc; text-align: left; font-size: 14px;">Número de Cuenta</th>
                    <th style="padding: 10px; border: 1px solid #ccc; text-align: left; font-size: 14px;">Correo Electrónico</th>
                    <th style="padding: 10px; border: 1px solid #ccc; text-align: center; font-size: 14px; width: 120px;">Modificar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumnos as $alumno)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ccc; font-size: 14px;">
                            {{ $alumno->user->name ?? 'N/A' }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ccc; font-size: 14px;">
                            {{ $alumno->account_number }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ccc; font-size: 14px;">
                            {{ $alumno->user->email ?? 'N/A' }}
                        </td>
                        <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                            <a href="/usuarios/integrar-usuarios/{{ $alumno->user_id }}" style="text-decoration: none; color: black; border: 1px solid #ccc; background-color: #e5e5e5; padding: 3px 8px; font-size: 12px;">
                                Integrar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 15px; border: 1px solid #ccc; text-align: center; color: #6b7280; font-size: 14px;">
                            No hay alumnos disponibles para integrar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</x-layouts.app>
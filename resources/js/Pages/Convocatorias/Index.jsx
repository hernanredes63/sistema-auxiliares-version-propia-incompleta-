import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ auth, convocatorias }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Gestión de Convocatorias</h2>}
        >
            <Head title="Convocatorias" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    
                    {/* Contenedor principal con sombra */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            
                            {/* Botón superior */}
                            <div className="flex justify-between items-center mb-6">
                                <h3 className="text-lg font-bold">Listado de Convocatorias</h3>
                                <Link 
    href={route('convocatorias.create')} 
    className="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out"
>
    + Nueva Convocatoria
</Link>
                            </div>

                            {/* Tabla de datos */}
                            <div className="overflow-x-auto">
                                <table className="min-w-full bg-white border border-gray-200">
                                    <thead className="bg-gray-100">
                                        <tr>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold text-gray-700">ID</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold text-gray-700">Nombre</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold text-gray-700">Gestión</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold text-gray-700">Recepción</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold text-gray-700">Estado</th>
                                            <th className="py-3 px-4 border-b text-center text-sm font-semibold text-gray-700">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {convocatorias.length > 0 ? (
                                            convocatorias.map((conv) => (
                                                <tr key={conv.conv_cod} className="hover:bg-gray-50 transition duration-150">
                                                    <td className="py-3 px-4 border-b text-sm text-gray-800">{conv.conv_cod}</td>
                                                    <td className="py-3 px-4 border-b text-sm text-gray-800">{conv.conv_nom}</td>
                                                    <td className="py-3 px-4 border-b text-sm text-gray-800">{conv.conv_gestion}</td>
                                                    <td className="py-3 px-4 border-b text-sm text-gray-800">
                                                        {conv.conv_fechaIniRecepcion} al {conv.conv_fechaFinRecepcion}
                                                    </td>
                                                    <td className="py-3 px-4 border-b text-sm text-gray-800">
                                                        <span className={`px-2 py-1 rounded text-xs text-white ${conv.conv_estado === 'Activa' ? 'bg-green-500' : 'bg-gray-500'}`}>
                                                            {conv.conv_estado || 'Borrador'}
                                                        </span>
                                                    </td>
                                                    <td className="py-3 px-4 border-b text-center space-x-2">
                                                        <button className="text-blue-500 hover:text-blue-700 text-sm font-semibold">Editar</button>
                                                        <button className="text-red-500 hover:text-red-700 text-sm font-semibold">Eliminar</button>
                                                    </td>
                                                </tr>
                                            ))
                                        ) : (
                                            <tr>
                                                <td colSpan="6" className="py-4 text-center text-gray-500">
                                                    No hay convocatorias registradas aún.
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
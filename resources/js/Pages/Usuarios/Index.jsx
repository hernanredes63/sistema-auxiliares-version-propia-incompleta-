import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ auth, usuarios }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Gestión de Usuarios</h2>}
        >
            <Head title="Usuarios" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            
                            <div className="flex justify-between items-center mb-6">
                                <h3 className="text-lg font-bold">Cuentas del Sistema</h3>
                                <Link 
                                    href={route('usuarios.create')} 
                                    className="bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    + Registrar Usuario
                                </Link>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="min-w-full bg-white border border-gray-200">
                                    <thead className="bg-gray-100">
                                        <tr>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold">CI</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold">Nombre Completo</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold">Cuenta</th>
                                            <th className="py-3 px-4 border-b text-left text-sm font-semibold">Rol Asignado</th>
                                            <th className="py-3 px-4 border-b text-center text-sm font-semibold">Estado</th>
                                            <th className="py-3 px-4 border-b text-center text-sm font-semibold">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {usuarios.map((user) => (
                                            <tr key={user.user_cod} className="hover:bg-gray-50">
                                                <td className="py-3 px-4 border-b text-sm">{user.per_ci}</td>
                                                <td className="py-3 px-4 border-b text-sm">
                                                    {user.persona ? `${user.persona.per_nom} ${user.persona.per_apell}` : 'Sin datos'}
                                                </td>
                                                <td className="py-3 px-4 border-b text-sm font-medium text-indigo-600">
                                                    {user.user_nom}
                                                </td>
                                                <td className="py-3 px-4 border-b text-sm">
                                                    <span className="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                                        {user.user_rol}
                                                    </span>
                                                </td>
                                                <td className="py-3 px-4 border-b text-center">
                                                    <span className={`px-2 py-1 rounded text-xs text-white ${user.user_est ? 'bg-green-500' : 'bg-red-500'}`}>
                                                        {user.user_est ? 'Activo' : 'Inactivo'}
                                                    </span>
                                                </td>

                                                <td className="py-3 px-4 border-b text-center space-x-3">
                                                    <Link href={route('usuarios.show', user.user_cod)} className="text-green-600 hover:text-green-900 mr-3">
                                                        Ver
                                                    </Link>

                                                    <Link 
                                                        href={route('usuarios.edit', user.user_cod)} 
                                                        className="text-blue-600 hover:text-blue-900 font-medium"
                                                    >
                                                        Editar
                                                    </Link>
                                                    <Link 
                                                        href={route('usuarios.destroy', user.user_cod)} 
                                                        method="delete"
                                                        as="button"
                                                        className={`font-medium ${user.user_est ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'}`}
                                                    >
                                                        {user.user_est ? 'Desactivar' : 'Activar'}
                                                    </Link>
                                                </td>
                                            </tr>
                                        ))}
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

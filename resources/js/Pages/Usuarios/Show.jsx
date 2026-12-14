import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Show({ auth, usuario }) {
    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Ficha Técnica del Usuario</h2>}
        >
            <Head title={`Perfil de ${usuario.user_nom}`} />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            
                            {/* Encabezado del Perfil */}
                            <div className="border-b pb-4 mb-6 flex justify-between items-center">
                                <div>
                                    <h3 className="text-2xl font-bold text-gray-800">
                                        {usuario.per_nom} {usuario.per_apell}
                                    </h3>
                                    <p className="text-gray-500">Cuenta: @{usuario.user_nom}</p>
                                </div>
                                <div>
                                    <span className={`px-3 py-1 rounded-full text-sm font-bold text-white ${usuario.user_est ? 'bg-green-500' : 'bg-red-500'}`}>
                                        {usuario.user_est ? 'Cuenta Activa' : 'Cuenta Inactiva'}
                                    </span>
                                </div>
                            </div>

                            {/* Cuadrícula de Datos */}
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                
                                {/* Bloque: Datos Personales */}
                                <div className="bg-gray-50 p-4 rounded-lg border">
                                    <h4 className="font-bold text-gray-700 mb-3 border-b pb-1">Datos Personales</h4>
                                    <ul className="space-y-2 text-sm">
                                        <li><span className="font-semibold w-24 inline-block">C.I.:</span> {usuario.per_ci}</li>
                                        <li><span className="font-semibold w-24 inline-block">Fecha Nac.:</span> {usuario.per_fNac || 'No registrada'}</li>
                                        <li><span className="font-semibold w-24 inline-block">Profesión:</span> {usuario.per_prof || 'No registrada'}</li>
                                    </ul>
                                </div>

                                {/* Bloque: Datos de Contacto */}
                                <div className="bg-gray-50 p-4 rounded-lg border">
                                    <h4 className="font-bold text-gray-700 mb-3 border-b pb-1">Datos de Contacto</h4>
                                    <ul className="space-y-2 text-sm">
                                        <li><span className="font-semibold w-24 inline-block">Teléfono:</span> {usuario.per_tel || 'No registrado'}</li>
                                        <li><span className="font-semibold w-24 inline-block">Correo:</span> {usuario.per_email || 'No registrado'}</li>
                                        <li><span className="font-semibold w-24 inline-block">Dirección:</span> {usuario.per_dir || 'No registrada'}</li>
                                    </ul>
                                </div>

                                {/* Bloque: Datos del Sistema */}
                                <div className="bg-gray-50 p-4 rounded-lg border md:col-span-2">
                                    <h4 className="font-bold text-gray-700 mb-3 border-b pb-1">Información de Acceso al Sistema</h4>
                                    <ul className="space-y-2 text-sm grid grid-cols-1 md:grid-cols-2">
                                        <li><span className="font-semibold w-32 inline-block">Rol de Negocio:</span> {usuario.user_rol}</li>
                                        <li><span className="font-semibold w-32 inline-block">Último Acceso:</span> {usuario['user_ult.aces'] || 'Nunca'}</li>
                                    </ul>
                                </div>

                            </div>

                            {/* Botonera de Acción */}
                            <div className="mt-8 flex justify-end space-x-3 border-t pt-4">
                                <Link 
                                    href={route('usuarios.index')} 
                                    className="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Volver al Listado
                                </Link>
                                <Link 
                                    href={route('usuarios.edit', usuario.user_cod)} 
                                    className="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded"
                                >
                                    Editar Usuario
                                </Link>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
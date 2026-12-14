import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Edit({ auth, usuario }) {
    // Inicializamos el formulario con los datos cruzados de usuario y persona
    const { data, setData, put, processing, errors } = useForm({
        per_nom: usuario.per_nom || '',
        per_apell: usuario.per_apell || '',
        per_email: usuario.per_email || '',
        per_dir: usuario.per_dir || '',
        per_fNac: usuario.per_fNac || '',
        per_prof: usuario.per_prof || '',
        per_tel: usuario.per_tel || '',
        user_nom: usuario.user_nom || '',
        user_rol: usuario.user_rol || '',
        user_pass: '', // Se deja vacío para que sea opcional
    });

    const submit = (e) => {
        e.preventDefault();
        // Usamos PUT porque estamos actualizando un registro existente
        put(route('usuarios.update', usuario.user_cod));
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Editar Usuario</h2>}
        >
            <Head title={`Editar - ${usuario.user_nom}`} />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <form onSubmit={submit} className="p-6 text-gray-900">
                            
                            <div className="border-b pb-4 mb-6">
                                <h3 className="text-2xl font-bold text-gray-800">
                                    Modificar Perfil: {usuario.per_nom} {usuario.per_apell}
                                </h3>
                                <p className="text-gray-500">Carnet de Identidad: {usuario.per_ci} (No editable por integridad)</p>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                                
                                {/* Bloque: Datos Personales */}
                                <div className="bg-gray-50 p-4 rounded-lg border">
                                    <h4 className="font-bold text-gray-700 mb-4 border-b pb-1">Datos Personales</h4>
                                    
                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Nombres *</label>
                                        <input type="text" value={data.per_nom} onChange={e => setData('per_nom', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                        {errors.per_nom && <span className="text-red-500 text-xs">{errors.per_nom}</span>}
                                    </div>

                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Apellidos *</label>
                                        <input type="text" value={data.per_apell} onChange={e => setData('per_apell', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                    </div>

                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Fecha de Nacimiento</label>
                                        <input type="date" value={data.per_fNac} onChange={e => setData('per_fNac', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>

                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Profesión</label>
                                        <input type="text" value={data.per_prof} onChange={e => setData('per_prof', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>
                                </div>

                                {/* Bloque: Datos de Contacto */}
                                <div className="bg-gray-50 p-4 rounded-lg border">
                                    <h4 className="font-bold text-gray-700 mb-4 border-b pb-1">Datos de Contacto</h4>
                                    
                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Teléfono</label>
                                        <input type="text" value={data.per_tel} onChange={e => setData('per_tel', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>

                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                                        <input type="email" value={data.per_email} onChange={e => setData('per_email', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>

                                    <div className="mb-4">
                                        <label className="block text-sm font-medium text-gray-700">Dirección</label>
                                        <input type="text" value={data.per_dir} onChange={e => setData('per_dir', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>
                                </div>

                                {/* Bloque: Datos de la Cuenta */}
                                <div className="bg-gray-50 p-4 rounded-lg border md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div className="md:col-span-3">
                                        <h4 className="font-bold text-gray-700 mb-2 border-b pb-1">Información de Acceso al Sistema</h4>
                                    </div>
                                    
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700">Cuenta de Usuario *</label>
                                        <input type="text" value={data.user_nom} onChange={e => setData('user_nom', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required />
                                    </div>

                                    <div>
                                        <label className="block text-sm font-medium text-gray-700">Rol asignado *</label>
                                        <select value={data.user_rol} onChange={e => setData('user_rol', e.target.value)} className="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="Administrador">Administrador</option>
                                            <option value="Decano">Decano</option>
                                            <option value="Vicedecano">Vicedecano</option>
                                            <option value="Evaluador">Evaluador</option>
                                            <option value="Postulante">Postulante</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label className="block text-sm font-medium text-gray-700">Nueva Contraseña</label>
                                        <input type="password" value={data.user_pass} onChange={e => setData('user_pass', e.target.value)} placeholder="Dejar en blanco para no cambiar" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                    </div>
                                </div>

                            </div>

                            {/* Botonera de Acción */}
                            <div className="mt-8 flex justify-end space-x-3 border-t pt-4">
                                <Link 
                                    href={route('usuarios.show', usuario.user_cod)} 
                                    className="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                                >
                                    Cancelar
                                </Link>
                                <button 
                                    type="submit" 
                                    disabled={processing}
                                    className="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                                >
                                    Guardar Cambios
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';

export default function Create({ auth }) {
    const { data, setData, post, processing, errors } = useForm({
        per_ci: '',
        per_nom: '',
        per_apell: '',
        per_email: '',
        user_nom: '',
        user_pass: '',
        user_rol: 'Postulante', // Rol por defecto
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('usuarios.store'));
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Registrar Nuevo Usuario</h2>}
        >
            <Head title="Nuevo Usuario" />

            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        
                        <form onSubmit={submit} className="space-y-8">
                            
                            {/* SECCIÓN 1: DATOS PERSONALES */}
                            <div>
                                <h3 className="text-lg font-medium text-gray-900 border-b pb-2 mb-4">1. Datos Personales</h3>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <InputLabel htmlFor="per_ci" value="Carnet de Identidad (CI)" />
                                        <TextInput
                                            id="per_ci"
                                            type="number"
                                            className="mt-1 block w-full"
                                            value={data.per_ci}
                                            onChange={(e) => setData('per_ci', e.target.value)}
                                        />
                                        <InputError message={errors.per_ci} className="mt-2" />
                                    </div>

                                    <div>
                                        <InputLabel htmlFor="per_email" value="Correo Electrónico" />
                                        <TextInput
                                            id="per_email"
                                            type="email"
                                            className="mt-1 block w-full"
                                            value={data.per_email}
                                            onChange={(e) => setData('per_email', e.target.value)}
                                        />
                                        <InputError message={errors.per_email} className="mt-2" />
                                    </div>

                                    <div>
                                        <InputLabel htmlFor="per_nom" value="Nombres" />
                                        <TextInput
                                            id="per_nom"
                                            type="text"
                                            className="mt-1 block w-full"
                                            value={data.per_nom}
                                            onChange={(e) => setData('per_nom', e.target.value)}
                                        />
                                        <InputError message={errors.per_nom} className="mt-2" />
                                    </div>

                                    <div>
                                        <InputLabel htmlFor="per_apell" value="Apellidos" />
                                        <TextInput
                                            id="per_apell"
                                            type="text"
                                            className="mt-1 block w-full"
                                            value={data.per_apell}
                                            onChange={(e) => setData('per_apell', e.target.value)}
                                        />
                                        <InputError message={errors.per_apell} className="mt-2" />
                                    </div>
                                </div>
                            </div>

                            {/* SECCIÓN 2: DATOS DE LA CUENTA */}
                            <div>
                                <h3 className="text-lg font-medium text-gray-900 border-b pb-2 mb-4">2. Credenciales de Acceso</h3>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <InputLabel htmlFor="user_nom" value="Nombre de Usuario" />
                                        <TextInput
                                            id="user_nom"
                                            type="text"
                                            className="mt-1 block w-full"
                                            value={data.user_nom}
                                            onChange={(e) => setData('user_nom', e.target.value)}
                                        />
                                        <InputError message={errors.user_nom} className="mt-2" />
                                    </div>

                                    <div>
                                        <InputLabel htmlFor="user_pass" value="Contraseña" />
                                        <TextInput
                                            id="user_pass"
                                            type="password"
                                            className="mt-1 block w-full"
                                            value={data.user_pass}
                                            onChange={(e) => setData('user_pass', e.target.value)}
                                        />
                                        <InputError message={errors.user_pass} className="mt-2" />
                                    </div>

                                    <div className="md:col-span-2">
                                        <InputLabel htmlFor="user_rol" value="Rol asignado *" />
                                        <select
                                            id="user_rol"
                                            className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            value={data.user_rol}
                                            onChange={(e) => setData('user_rol', e.target.value)}
                                        >
                                            <option value="Administrador">Administrador</option>
                                            <option value="Decano">Decano</option>
                                            <option value="Vicedecano">Vicedecano</option>
                                            <option value="Evaluador">Evaluador</option>
                                            <option value="Postulante">Postulante</option>
                                            
                                            
                                            
                                        </select>
                                        <InputError message={errors.user_rol} className="mt-2" />
                                    </div>
                                </div>
                            </div>

                            {/* Botones de acción */}
                            <div className="flex items-center justify-end mt-6 pt-4 border-t">
                                <Link
                                    href={route('usuarios.index')}
                                    className="text-gray-600 hover:text-gray-900 mr-4 font-semibold"
                                >
                                    Cancelar
                                </Link>
                                <PrimaryButton disabled={processing} className="bg-green-600 hover:bg-green-700">
                                    Guardar Usuario
                                </PrimaryButton>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
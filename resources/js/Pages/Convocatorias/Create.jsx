import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';

export default function Create({ auth }) {
    // Configuración del formulario
    const { data, setData, post, processing, errors } = useForm({
        conv_nom: '',
        conv_gestion: '2/2026', // Valor sugerido
        conv_fechaPublicacion: '',
        conv_fechaIniRecepcion: '',
        conv_fechaFinRecepcion: '',
        conv_estado: 'Activa',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('convocatorias.store'));
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Crear Nueva Convocatoria</h2>}
        >
            <Head title="Nueva Convocatoria" />

            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        
                        <form onSubmit={submit} className="space-y-6">
                            
                            {/* Nombre */}
                            <div>
                                <InputLabel htmlFor="conv_nom" value="Nombre de la Convocatoria" />
                                <TextInput
                                    id="conv_nom"
                                    type="text"
                                    className="mt-1 block w-full"
                                    value={data.conv_nom}
                                    onChange={(e) => setData('conv_nom', e.target.value)}
                                    placeholder="Ej: Convocatoria a Auxiliaturas FICCT 2026"
                                />
                                <InputError message={errors.conv_nom} className="mt-2" />
                            </div>

                            {/* Gestión y Fecha Publicación */}
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <InputLabel htmlFor="conv_gestion" value="Gestión" />
                                    <TextInput
                                        id="conv_gestion"
                                        type="text"
                                        className="mt-1 block w-full"
                                        value={data.conv_gestion}
                                        onChange={(e) => setData('conv_gestion', e.target.value)}
                                    />
                                    <InputError message={errors.conv_gestion} className="mt-2" />
                                </div>
                                <div>
                                    <InputLabel htmlFor="conv_fechaPublicacion" value="Fecha de Publicación" />
                                    <TextInput
                                        id="conv_fechaPublicacion"
                                        type="date"
                                        className="mt-1 block w-full"
                                        value={data.conv_fechaPublicacion}
                                        onChange={(e) => setData('conv_fechaPublicacion', e.target.value)}
                                    />
                                    <InputError message={errors.conv_fechaPublicacion} className="mt-2" />
                                </div>
                            </div>

                            {/* Fechas de Recepción */}
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <InputLabel htmlFor="conv_fechaIniRecepcion" value="Inicio de Recepción" />
                                    <TextInput
                                        id="conv_fechaIniRecepcion"
                                        type="date"
                                        className="mt-1 block w-full"
                                        value={data.conv_fechaIniRecepcion}
                                        onChange={(e) => setData('conv_fechaIniRecepcion', e.target.value)}
                                    />
                                    <InputError message={errors.conv_fechaIniRecepcion} className="mt-2" />
                                </div>
                                <div>
                                    <InputLabel htmlFor="conv_fechaFinRecepcion" value="Fin de Recepción" />
                                    <TextInput
                                        id="conv_fechaFinRecepcion"
                                        type="date"
                                        className="mt-1 block w-full"
                                        value={data.conv_fechaFinRecepcion}
                                        onChange={(e) => setData('conv_fechaFinRecepcion', e.target.value)}
                                    />
                                    <InputError message={errors.conv_fechaFinRecepcion} className="mt-2" />
                                </div>
                            </div>

                            {/* Botones de acción */}
                            <div className="flex items-center justify-end mt-4">
                                <Link
                                    href={route('convocatorias.index')}
                                    className="text-gray-600 hover:text-gray-900 mr-4"
                                >
                                    Cancelar
                                </Link>
                                <PrimaryButton disabled={processing}>
                                    Guardar Convocatoria
                                </PrimaryButton>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
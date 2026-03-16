import React, { useEffect, useState } from 'react';

// Interfaz para el objeto que viene de Django
interface Usuario {
  id: number;
  nombre: string;
  apellido: string;
  correo: string;
  active: boolean;
}

const ListaUsuarios = () => {
  const [usuarios, setUsuarios] = useState<Usuario[]>([]);
  const [cargando, setCargando] = useState(true);
  const [error, setError] = useState<string | null>(null);

  // Estado para los tres parámetros de búsqueda
  const [parametros, setParametros] = useState({
    nombre: '',
    apellido: '',
    correo: ''
  });

  const obtenerUsuarios = async () => {
    setCargando(true);
    setError(null);
    
    const apiBase = (import.meta.env.VITE_API_BASE_URL as string | undefined)?.trim();
    const urlBase = apiBase && apiBase.length > 0
      ? apiBase.replace(/\/+$/, '') + '/api/usuarios/'
      : '/api/usuarios/';

    const parametrosFiltrados: Record<string, string> = {};
    if (parametros.nombre) parametrosFiltrados.nombre = parametros.nombre;
    if (parametros.apellido) parametrosFiltrados.apellido = parametros.apellido;
    if (parametros.correo) parametrosFiltrados.correo = parametros.correo;

    const urlParams = new URLSearchParams(parametrosFiltrados);

    try {
      const respuesta = await fetch(`https://nc2662pl-8000.use2.devtunnels.ms/api/usuarios/`);

      if (!respuesta.ok) {
        throw new Error(`Error ${respuesta.status}: ${respuesta.statusText}`);
      }

      const datos: Usuario[] = await respuesta.json();
      setUsuarios(datos);
    } catch (err: unknown) {
      setError(err instanceof Error ? err.message : String(err));
    } finally {
      setCargando(false);
    }
  };

  useEffect(() => {
    obtenerUsuarios();
  }, []);

  const manejarCambioInput = (e: React.ChangeEvent<HTMLInputElement>) => {
    setParametros({
      ...parametros,
      [e.target.name]: e.target.value
    });
  };

  return (
    <div className="container mt-5">
      <h2 className="text-center mb-4 text-primary">Directorio de Usuarios</h2>

      {/* Inputs de Filtro */}
      <div className="row g-2 mb-4 p-3 bg-light border rounded shadow-sm">
        <div className="col-md-3">
          <input 
            type="text" 
            name="nombre" 
            className="form-control" 
            placeholder="Nombre..." 
            value={parametros.nombre} 
            onChange={manejarCambioInput} 
          />
        </div>
        <div className="col-md-3">
          <input 
            type="text" 
            name="apellido" 
            className="form-control" 
            placeholder="Apellido..." 
            value={parametros.apellido} 
            onChange={manejarCambioInput} 
          />
        </div>
        <div className="col-md-4">
          <input 
            type="text" 
            name="correo" 
            className="form-control" 
            placeholder="Correo (Gmail)..." 
            value={parametros.correo} 
            onChange={manejarCambioInput} 
          />
        </div>
        <div className="col-md-2">
          <button className="btn btn-primary w-100" onClick={obtenerUsuarios}>
            Filtrar
          </button>
        </div>
      </div>

      {/* Mensaje de Error */}
      {error && <div className="alert alert-danger text-center">{error}</div>}

      {/* Tabla de Usuarios */}
      <div className="table-responsive shadow-sm">
        <table className="table table-hover align-middle border">
          <thead className="table-primary">
            <tr>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Correo Electrónico</th>
            </tr>
          </thead>
          <tbody>
            {cargando ? (
              <tr><td colSpan={3} className="text-center py-4">Buscando datos...</td></tr>
            ) : (
              usuarios.map((usuario) => (
                <tr key={usuario.id}>
                  <td>{usuario.nombre}</td>
                  <td>{usuario.apellido}</td>
                  <td>
                    <span className="text-primary fw-bold">{usuario.correo}</span>
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
        
        {!cargando && !error && usuarios.length === 0 && (
          <div className="alert alert-warning text-center">
            No se encontraron coincidencias.
          </div>
        )}
      </div>
    </div>
  );
};

export default ListaUsuarios;
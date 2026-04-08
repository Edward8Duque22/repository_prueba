const API = 'api.php';

async function cargarProyectos(esAdmin = false) {
    const res = await fetch(`${API}?accion=listar`);
    const datos = await res.json();
    return datos;
}

async function agregarProyecto() {
    const foto = document.getElementById('foto').files[0];
    if(!foto) return alert("Sube una imagen");

    const reader = new FileReader();
    reader.onload = async (e) => {
        const proyecto = {
            titulo: document.getElementById('titulo').value,
            fecha:  document.getElementById('fecha').value,
            img:    e.target.result,
            repo:   document.getElementById('repo').value || '#',
            live:   document.getElementById('live').value || '#',
            desc:   document.getElementById('desc').value
        };

        const response = await fetch(`${API}?accion=guardar`, {
            method: 'POST',
            body: JSON.stringify(proyecto)
        });
        
        if(response.ok) {
            alert("✓ Proyecto guardado y cambio registrado en auditoría");
            location.reload();
        }
    };
    reader.readAsDataURL(foto);
}

async function eliminarProyecto(id) {
    if(confirm("¿Eliminar permanentemente? Esto se guardará en los registros.")) {
        await fetch(`${API}?accion=eliminar&id=${id}`);
        location.reload();
    }
}

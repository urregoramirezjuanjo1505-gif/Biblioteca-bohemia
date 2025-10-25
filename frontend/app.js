const API_BASE = '/biblioteca-bohemia-final/backend/api'; // ruta relativa si lo copias en htdocs/biblioteca-bohemia-final

async function fetchLibros(q='') {
  try {
    const res = await fetch(API_BASE + '/libros.php' + (q ? '?q=' + encodeURIComponent(q) : ''));
    if (!res.ok) throw new Error('Error en la petición');
    const data = await res.json();
    return data || [];
  } catch (err) {
    console.error('Error al obtener libros:', err);
    return [];
  }
}

function renderLibros(libros) {
  const body = document.getElementById('librosBody');
  body.innerHTML = '';
  libros.forEach(l => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${l.id}</td>
      <td>${l.titulo}</td>
      <td>${l.autor}</td>
      <td>${l.genero}</td>
      <td>${l.anio || ''}</td>
      <td>${l.disponibilidad == 1 ? '✅' : '❌'}</td>
    `;
    body.appendChild(tr);
  });
}

// carga inicial
document.addEventListener('DOMContentLoaded', async () => {
  const libros = await fetchLibros();
  renderLibros(libros);
});

document.getElementById('btnSearch').addEventListener('click', async () => {
  const q = document.getElementById('search').value.trim();
  const libros = await fetchLibros(q);
  renderLibros(libros);
});

// Analisis buttons — llaman al endpoint analisis.php y muestran en consola y en la página
document.getElementById('btnMost').addEventListener('click', async () => {
  const res = await fetch(API_BASE + '/analisis.php');
  const data = await res.json();
  console.log('Libro más prestado:', data.libro_mas_prestado);
  document.getElementById('analysisResults').innerText = 'Revisar consola para resultados detallados.';
});

document.getElementById('btnAvg').addEventListener('click', async () => {
  const res = await fetch(API_BASE + '/analisis.php');
  const data = await res.json();
  console.log('Promedio días por género:', data.promedio_por_genero);
  document.getElementById('analysisResults').innerText = 'Revisar consola para resultados detallados.';
});

document.getElementById('btnAuthor').addEventListener('click', async () => {
  const autor = document.getElementById('autorInput').value.trim();
  if (!autor) { alert('Escribe el nombre del autor'); return; }
  const res = await fetch(API_BASE + '/analisis.php?autor=' + encodeURIComponent(autor));
  const data = await res.json();
  console.log('Libros prestados por autor:', data.libros_prestados_por_autor);
  document.getElementById('analysisResults').innerText = 'Revisar consola para resultados detallados.';
});

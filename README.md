# Biblioteca Bohemia - Sistema de Análisis de Datos

## Descripción
Sistema de análisis de datos para la Biblioteca Bohemia, que incluye visualizaciones y reportes interactivos de los préstamos de libros.

## Estructura del Proyecto
```
biblioteca-bohemia-final/
├── analisis_datos/
│   ├── analisis.py         # Script principal de análisis
│   ├── visualizacion.py    # Módulo de generación de gráficos
│   ├── reporte.html        # Plantilla del reporte
│   └── style.css          # Estilos del reporte
├── data/
│   └── libros.csv         # Datos de libros y préstamos
├── backend/
│   └── ...                # Archivos del backend
└── frontend/
    └── ...                # Archivos del frontend
```

## Análisis Visual
El sistema genera visualizaciones y reportes que incluyen:
- Gráfico de libros más prestados
- Promedio de días de préstamo por categoría
- Estadísticas generales de la biblioteca
- Tablas interactivas con datos detallados

## Requisitos
- Python 3.x
- Pandas
- Matplotlib
- Seaborn

## Instalación
1. Clonar el repositorio:
```bash
git clone [URL_DEL_REPOSITORIO]
cd biblioteca-bohemia
```

2. Instalar dependencias:
```bash
pip install pandas matplotlib seaborn
```

## Uso
Para generar el reporte de análisis:
```bash
cd analisis_datos
python analisis.py
```
El reporte se generará en `analisis_datos/reporte.html`

## Desarrollo
El proyecto sigue un flujo de trabajo basado en Git:
1. Rama principal: `main`
2. Rama de desarrollo: `develop`
3. Ramas de características: `feature/*`

### Flujo de trabajo
1. Crear una rama feature desde develop
2. Desarrollar la funcionalidad
3. Crear un Pull Request a develop
4. Después de revisión, fusionar a develop
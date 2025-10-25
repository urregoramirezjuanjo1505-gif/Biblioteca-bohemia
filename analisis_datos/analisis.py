import pandas as pd
from src.visualizacion import graficar_libros_mas_prestados, graficar_promedio_dias_por_categoria

# Carga de datos
df = pd.read_csv("data/libros.csv")

# Análisis básico
libro_mas_prestado = df['Libro'].value_counts().idxmax()
promedio_dias = df.groupby('Categoría')['Días_prestamo'].mean()
autor = "Gabriel García Márquez"
libros_autor_prestados = df[df['Autor'] == autor].shape[0]

# Generar gráficos
graficar_libros_mas_prestados(df)
graficar_promedio_dias_por_categoria(df)

# Exportar tabla de promedio a HTML
tabla_html = promedio_dias.to_frame().to_html(classes='tabla-datos', border=0)

# Crear reporte.html
with open("src/reporte.html", "w", encoding="utf-8") as f:
    f.write(f"""
    <html>
        <head>
            <meta charset="UTF-8">
            <title>Reporte Biblioteca</title>
            <link rel="stylesheet" href="../estilos.css">
        </head>
        <body>
            <h1>📘 Reporte de Análisis - Biblioteca Bohemia</h1>
            <h2>Libro más prestado: {libro_mas_prestado}</h2>
            <h2>Libros del autor "{autor}" actualmente prestados: {libros_autor_prestados}</h2>

            <h3>Promedio de días de préstamo por categoría</h3>
            {tabla_html}

            <h3>Visualizaciones</h3>
            <img src="grafico_libros_prestados.png" alt="Gráfico Libros Prestados">
            <img src="grafico_promedio_dias.png" alt="Gráfico Promedio Días">
        </body>
    </html>
    """)
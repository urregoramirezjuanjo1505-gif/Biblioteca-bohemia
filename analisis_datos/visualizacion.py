import matplotlib.pyplot as plt
import seaborn as sns

def graficar_libros_mas_prestados(df):
    plt.figure(figsize=(8,5))
    top_libros = df['Libro'].value_counts().head(10)
    sns.barplot(x=top_libros.values, y=top_libros.index, palette='Blues_d')
    plt.title(' Libros más prestados')
    plt.xlabel('Cantidad de préstamos')
    plt.ylabel('Libro')
    plt.tight_layout()
    plt.savefig("src/grafico_libros_prestados.png")
    plt.close()

def graficar_promedio_dias_por_categoria(df):
    plt.figure(figsize=(8,5))
    promedio = df.groupby('Categoría')['Días_prestamo'].mean().sort_values(ascending=False)
    sns.barplot(x=promedio.values, y=promedio.index, palette='Greens_d')
    plt.title('⏱️ Promedio de días de préstamo por categoría')
    plt.xlabel('Promedio de días')
    plt.ylabel('Categoría')
    plt.tight_layout()
    plt.savefig("src/grafico_promedio_dias.png")
    plt.close()
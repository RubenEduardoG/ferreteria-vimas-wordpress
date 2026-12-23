# Ferretería Vimas: tema WordPress a medida + WooCommerce

Sitio de demostración de una **ferretería industrial ficticia**, con un tema de bloques de WordPress hecho desde cero (sin constructores visuales ni temas comprados) e integrado con WooCommerce y WhatsApp.

> **Demo en vivo:** https://ferreteria-vimas.vercel.app
> (WordPress completo corriendo en el navegador con WordPress Playground; también se puede abrir directo en [Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/RubenEduardoG/ferreteria-vimas-wordpress/main/blueprint.json))
>
> La primera carga tarda unos segundos porque instala WordPress, WooCommerce, el tema y los productos de prueba.

![Portada](docs/portada.jpg)

## Qué incluye

- **Tema de bloques propio** (`vimas/`): `theme.json` con paleta, tipografías y espaciados; plantillas y partes de plantilla; patrones de bloques editables desde el editor del sitio.
- **Diseño industrial**: tipografías Barlow y Barlow Condensed alojadas en el tema (sin llamadas a Google Fonts), paleta acero y amarillo de seguridad, ilustraciones vectoriales propias.
- **WooCommerce**: catálogo por categorías, fichas con especificaciones, precios en pesos sin decimales, ofertas, stock y carrito.
- **WhatsApp**: botón flotante, cotización para empresas y botón "Consultar stock o precio por cantidad" en cada producto, con el nombre y el código precargados en el mensaje. El número se configura en *Apariencia > Personalizar > WhatsApp*.
- **Contenido de prueba**: 6 categorías, 15 productos con imágenes y páginas Empresas, Nosotros y Contacto. Se cargan con `wp vimas import-demo` o automáticamente en la demo de Playground.
- **Responsive** y con foco visible para navegación con teclado.

| Catálogo | Ficha de producto | Celular |
|---|---|---|
| ![Catálogo](docs/catalogo.jpg) | ![Producto](docs/producto.jpg) | ![Celular](docs/movil.jpg) |

## Estructura

```
vimas/                      Tema de WordPress
├── theme.json              Paleta, tipografías, espaciados y estilos globales
├── templates/              Plantillas (portada, páginas, entradas, 404)
├── parts/                  Encabezado y pie
├── patterns/               Secciones reutilizables (hero, categorías, empresas…)
├── inc/
│   ├── whatsapp.php        Enlaces y botón flotante de WhatsApp
│   ├── woocommerce.php     Ajustes de la tienda y de la ficha de producto
│   └── demo-content.php    Importador del contenido de prueba (+ comando WP-CLI)
└── assets/                 CSS, tipografías, ilustraciones e imágenes de productos
blueprint.json              Receta para WordPress Playground
tools/make_images.py        Genera las ilustraciones SVG/JPG de los productos
```

## Instalación en un WordPress propio

1. Instalar y activar WooCommerce.
2. Copiar la carpeta `vimas` a `wp-content/themes/` y activar el tema **Vimas Industrial**.
3. (Opcional) Cargar el contenido de prueba: `wp vimas import-demo`.

## Cómo se hizo

Desarrollado por **Rubén Eduardo Gutiérrez** usando **Claude Code** como herramienta principal: diseño del sistema visual, plantillas de bloques, integración con WooCommerce, importador de contenido y pruebas visuales automatizadas con Playwright en escritorio y celular.

---

*Ferretería Vimas es un negocio ficticio. Productos, precios, stock y datos de contacto son de demostración; la tienda no procesa pedidos ni pagos.*

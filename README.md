# 🐾 Reportes Bacanos

**Herramienta gratuita para crear plantillas de reportes de animales en redes sociales**

Creada por [1azarito](1azarito.vercel.app) para [Bienestar Animal Cuba (BAC)](https://bacuba.org) — una iniciativa dedicada al bienestar y la protección animal en Cuba.

![1784328623072](img/logo-bac.png)

---

## ✨ ¿Qué es?

Una aplicación web que te permite generar **plantillas visuales profesionales** para publicar reportes de animales perdidos, en adopción, rescatados y mucho más. Solo necesitas completar un formulario con los datos del animalito y la herramienta genera una imagen lista para compartir.

### 📋 Tipos de reporte disponibles

| Reporte                    | Descripción                        |
| -------------------------- | ----------------------------------- |
| 🔴 Perdido                 | Para buscar animales extraviados    |
| 🐾 Adoptame                | Para publicar animales en adopción |
| 💜 Adoptado                | Para celebrar adopciones exitosas   |
| 🏠 Hogar temporal          | Buscar hogares transitorios         |
| 🤝 Rescatado               | Animales que fueron rescatados      |
| 📦 Abandonado              | Reportar animales abandonados       |
| 🚨 Accidentado             | Emergencias veterinarias            |
| 🚗 Atropello               | Atropellamientos                    |
| 🩹 Herido                  | Animales heridos                    |
| 🚫 Maltrato Animal         | Denuncias de maltrato               |
| 🦴 Mutilado                | Animales mutilados                  |
| 🍼 Busca Nodriza           | Buscar nodrizas                     |
| 💊 Medicamento             | Necesitan medicamentos              |
| 📈 Evolución              | Actualización de evolución        |
| 🔄 Actualización          | Noticias generales                  |
| 🚛 Busca Transporte        | Necesitan traslado                  |
| 📊 Recolección Económica | Recaudación de fondos              |
| 💀 Fallecido               | Despedidas                          |

---

## 🚀 Versión Web Estática (Vercel / Netlify / GitHub Pages)

Esta versión funciona como un sitio web **100% estático** — sin base de datos, sin servidor, sin WordPress. Solo archivos HTML, CSS y JavaScript.

### Estructura de archivos

```
├── index.html          ← Página principal
├── css/
│   └── styles.css      ← Estilos completos + iconos SVG
├── js/
│   ├── data.js         ← Datos: provincias, razas, estados
│   └── app.js          ← Toda la lógica de la aplicación
└── img/
    ├── logo-bac.png    ← Logo de BAC
    └── bg-generador.webp ← Fondo decorativo
```

### 🌐 Despliegue rápido

#### Opción 1: Vercel (recomendado)

1. Sube los archivos a un repositorio de GitHub
2. Conecta el repositorio en [vercel.com](https://vercel.com)
3. ¡Listo! Tu herramienta estará online en segundos

#### Opción 2: Netlify

1. Arrastra la carpeta del proyecto a [app.netlify.com/drop](https://app.netlify.com/drop)
2. ¡Funciona al instante!

#### Opción 3: GitHub Pages

1. Sube los archivos a un repositorio público
2. Ve a Settings → Pages → selecciona la rama `main`
3. Tu sitio estará disponible en `https://tuusuario.github.io/repo`

#### Opción 4: Cualquier servidor web

1. Sube los archivos a tu hosting
2. Asegúrate de que el servidor sirva archivos `.html`, `.css` y `.js`
3. ¡No necesita PHP ni base de datos!

---

## 🔧 Versión WordPress (Plugin PHP)

También existe una versión como **plugin de WordPress** que puedes insertar en cualquier sitio con el shortcode `[reportes_bacanos]`.

### 📌 Uso con el shortcode de WordPress

Simplemente agrega este shortcode en cualquier página o entrada:

```
[reportes_bacanos]
```

### 🔌 Uso con plugins de snippets de código

Si no puedes crear shortcodes directamente, puedes usar plugins populares de snippets:

| Plugin                               | Cómo usarlo                                                                             |
| ------------------------------------ | ---------------------------------------------------------------------------------------- |
| **WPCode** (gratuito)          | Crea un nuevo snippet → Tipo: shortcode → Pegar el código PHP → Asignar el shortcode |
| **Code Snippets** (gratuito)   | Nuevo snippet → Tipo: shortcode → Pegar el código → Activar                          |
| **Insert Headers and Footers** | Pegar el código PHP directamente en el contenido de la página                          |

### 📄 Código PHP para insertar

El archivo `reportes-bacanos.php` contiene toda la funcionalidad. Puedes:

1. **Subirlo como plugin** → Añadir archivo → Subir plugin → Activar
2. **Pegar el código** en un snippet de shortcode
3. **Insertarlo directamente** en el contenido de una página usando un bloque de código PHP

---

## 📱 ¿En qué funciona?

- ✅ Computadoras de escritorio
- ✅ Tablets
- ✅ Teléfonos móviles
- ✅ Navegadores modernos (Chrome, Firefox, Safari, Edge)

---

## 🛠️ Características principales

- 📸 Sube hasta **3 fotos** con control de zoom y posición
- 🗺️ **16 provincias** de Cuba con todos sus municipios
- 🐕 **Razas predefinidas** para perros, gatos, aves y más
- 📝 **Textos automáticos** personalizados para cada tipo de reporte
- 📥 **Descarga la imagen** directamente en tu dispositivo
- 📋 **Copia el texto** publicable con un solo clic
- 🌙 **Modo oscuro** automático según tu sistema
- 📱 **Diseño responsivo** para todos los tamaños de pantalla

---

## 🤝 ¿CómoContribuir?

Si quieres mejorar esta herramienta o reportar algún problema:

1. Abre un [issue en GitHub](https://github.com/tu-usuario/bac-tools/issues).
2. Realiza una [donación](bacuba.org/donate).

---

## 📄 Licencia

Esta herramienta fue creada con ❤️ para la comunidad de bienestar animal. Úsala, compártela y ayúdanos a proteger a los más vulnerables.

---

<p align="left">
  <strong>🐾 Juntos por el Bienestar Animal 🐾</strong><br>
  <a href="https://bacuba.org">bacuba.org</a> · <a href="https://instagram.com/bac_org">@bac_org</a>
</p>

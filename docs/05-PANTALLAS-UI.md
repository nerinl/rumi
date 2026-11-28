# 05. Pantallas, textos y sistema visual

## Principios

- **Mobile first.** Los jueces van a probar desde el celular. Diseña a 390 px de ancho y luego amplía. Contenido en una columna con ancho máximo de 640 px, alineado a la izquierda.
- **La compatibilidad es la protagonista.** El porcentaje y el "por qué" son lo único que se diseña con audacia. Todo lo demás es sobrio.
- **Honestidad sobre las diferencias.** La app también dice en qué no coinciden. Eso genera confianza y es parte del pitch.
- Usa los componentes de shadcn/ui del starter kit (`Button`, `Card`, `Dialog`, `Input`, `Select`, `Checkbox`, `Switch`, `ToggleGroup`, `Badge`, `Textarea`, `Label`). Ajusta su apariencia con las variables de color, no reescribiéndolos.

## Sistema visual

La identidad toma dos referencias de San Luis Potosí: la **cantera rosa** del Centro Histórico y el **turquesa** de los ríos de la Huasteca.

### Color

| Token | Hex | Uso |
|---|---|---|
| `cantera-cal` | `#F5ECE8` | Fondo de la app. |
| `superficie` | `#FFFFFF` | Tarjetas, diálogos, inputs. |
| `tinta` | `#20263A` | Texto principal (contraste 12.9:1 sobre el fondo). |
| `piedra` | `#5E5963` | Texto secundario (5.8:1). |
| `huasteca` | `#0A6F6D` | Color primario: botón principal, porcentaje, coincidencias (5.1:1 sobre fondo; texto blanco encima 6:1). |
| `cantera-rosa` | `#D9A796` | Fondos de chips de coincidencias y del bloque de puntaje. Solo con texto `tinta` encima (7:1). |
| `xoconostle` | `#A8323F` | Diferencias, errores y acciones de reporte (5.6:1). |
| `linea` | `#E2D3CD` | Bordes y separadores. |

Mapea estos tokens a las variables CSS que ya usa shadcn en el archivo CSS principal del starter kit (`--background`, `--foreground`, `--primary`, `--primary-foreground`, `--muted-foreground`, `--destructive`, `--border`, `--card`, etc.). Para el hackatón deja la app **solo en modo claro**: fija el tema claro y oculta el selector de apariencia (`TODO(post-hackaton): modo oscuro`).

### Tipografía

| Uso | Familia | Notas |
|---|---|---|
| Títulos y el porcentaje | Bricolage Grotesque | Peso 700 para el porcentaje, 600 para títulos. |
| Texto e interfaz | Atkinson Hyperlegible | Diseñada para máxima legibilidad. Peso 400 y 700. |

Cárgalas con el mismo proveedor de fuentes que ya usa el starter kit en la plantilla principal (`resources/views/app.blade.php`), reemplazando la fuente por defecto, y define la pila de respaldo `system-ui, sans-serif`.

Escala: 14 / 16 / 20 / 26 / 34 px. Cuerpo a 16 px con interlineado 1.5. El porcentaje en el detalle del perfil va a 56 px.

### Forma y espacio

- Radios con jerarquía: tarjetas 16 px, inputs y botones 10 px, chips completamente redondeados.
- Sin degradados ni sombras decorativas. Las tarjetas se separan del fondo por el color blanco y un borde `linea` de 1 px.
- Áreas táctiles de al menos 44 px de alto.
- Espaciado en múltiplos de 4 px.

### Movimiento

Un solo momento animado: la aparición del diálogo de match (escala de 0.96 a 1 y opacidad, 200 ms). Nada más se anima por sí solo. Respeta `prefers-reduced-motion`.

### Lo que no se hace

- Etiquetas en mayúsculas sostenidas, flechas añadidas a botones o enlaces, separadores con punto medio entre datos.
- Rejillas de tarjetas idénticas con sombra gris.
- Iconos decorativos que no aportan información.

## Textos de la interfaz

- Español de México, tuteando, frases cortas, mayúscula solo al inicio.
- Una acción conserva su nombre en todo el flujo: el botón "Me interesa" produce el estado "Ya te interesa".
- Los errores dicen qué pasó y cómo arreglarlo. No se disculpan.
- Navegación principal: **Explorar**, **Matches**, **Mi perfil**.

## Pantallas

### 1. Inicio (`/`, reemplaza la página de bienvenida del starter kit)

Objetivo: entender la propuesta en 5 segundos y registrarse.

- Título: "Encuentra con quién vivir en San Luis."
- Texto: "Antes de escribirse, ves qué tan compatibles son: horarios, orden, visitas y presupuesto. También si trabajas por turnos."
- Botón principal: "Crear mi perfil" (registro). Enlace secundario: "Ya tengo cuenta" (login).
- Visual principal: una tarjeta de ejemplo estática con el porcentaje (88), la etiqueta "Muy compatibles" y tres coincidencias. Es lo más característico del producto; no uses ilustraciones genéricas.
- Debajo, cómo funciona (es una secuencia, así que va numerada):
  1. Llenas tu perfil de convivencia en dos minutos.
  2. Ves primero a las personas más compatibles y por qué.
  3. Si los dos marcan "Me interesa", se escriben por WhatsApp.
- Si el usuario ya inició sesión, el botón principal dice "Ir a Explorar".

### 2. Cuestionario (`/perfil/crear`)

Cuatro pasos en una sola página de React con estado local y un solo `useForm` de Inertia. Arriba: "Paso 2 de 4" y una barra de progreso. Abajo: "Atrás" y "Siguiente"; en el último paso, "Guardar perfil".

Validación: el servidor valida todo al guardar. Si regresa errores, salta al primer paso que contenga un campo con error y muestra el mensaje debajo de cada campo. En el cliente basta con marcar los campos obligatorios.

**Paso 1. ¿Qué buscas?**
Tres opciones grandes seleccionables:
- "Busco cuarto": "Quiero mudarme a un lugar que ya existe."
- "Tengo cuarto": "Tengo un cuarto libre y busco con quién compartir."
- "Busco con quién rentar": "Quiero encontrar a alguien para rentar juntos un lugar nuevo."

**Paso 2. Sobre ti**
- Edad (número).
- Género (Mujer, Hombre, No binario).
- Ocupación (select con las opciones de `Occupation`) y "Cuéntanos un poco más" (opcional, ejemplo en el placeholder: "Maestría en la UASLP").
- WhatsApp (10 dígitos). Ayuda debajo: "Solo lo verá alguien con quien hagas match."
- Sobre ti (opcional, 500 caracteres): placeholder "Qué te gusta hacer, cómo es un día normal para ti…".

**Paso 3. Vivienda** (cambia según el paso 1)

Si busca cuarto o con quién rentar:
- Presupuesto mensual: "Desde" y "Hasta", en pesos.
- Colonias que te interesan: lista de casillas con todas las colonias del catálogo. Ayuda: "Si no eliges ninguna, te mostramos todas."
- "¿Cuándo quieres mudarte?" (fecha).

Si tiene cuarto:
- Colonia del cuarto (select).
- Renta mensual del cuarto, en pesos.
- Interruptores: "Está amueblado", "Tiene baño propio".
- Descripción del cuarto (opcional).
- "Disponible desde" (fecha).

**Paso 4. Convivencia**
- Horario: cuatro opciones con su descripción (ver `Schedule` en `03-MODELO-DATOS.md`).
- Tres escalas de 1 a 5 con `ToggleGroup` (no sliders) y texto en los extremos:
  - Orden: "Me da igual el desorden" a "Necesito todo en su lugar".
  - Reuniones en casa: "Nunca hago reuniones" a "Hago reuniones seguido".
  - Visitas: "Casi nunca recibo visitas" a "Recibo visitas muy seguido".
- Interruptores: "Trabajo o estudio desde casa", "Tengo mascota", "Acepto vivir con mascotas", "Fumo", "Acepto vivir con alguien que fuma".
- "Prefiero vivir con": Me da igual, Solo mujeres, Solo hombres.

Al guardar: redirige a Explorar con el aviso "Tu perfil está listo. Estas son las personas más compatibles contigo."

### 3. Explorar (`/explorar`)

- Título: "Compatibles contigo". Debajo, en `piedra`: "{n} perfiles, del más al menos compatible".
- Lista vertical de tarjetas (`profile-card.tsx`). Cada tarjeta es un enlace al detalle e incluye:
  - Avatar con iniciales (`initials-avatar.tsx`), fondo `cantera-rosa`, texto `tinta`.
  - Nombre y edad: "Andrea, 27".
  - Situación y ocupación en dos líneas: "Tiene cuarto en Tequisquiapan" (o "Busca cuarto en Centro Histórico, Jardín y 2 más") y "Diseñadora gráfica".
  - Dinero: "Renta: $4,200" o "Presupuesto: $3,500 a $5,000".
  - A la derecha, el porcentaje grande en `huasteca` con la etiqueta debajo ("Muy compatibles").
  - Hasta tres chips con las coincidencias (`highlights`), fondo `cantera-rosa` claro.
- Estado vacío: "Todavía no hay perfiles que encajen contigo. Prueba agregar más colonias o ampliar tu presupuesto." Botón: "Editar mi perfil".

### 4. Detalle de perfil (`/perfiles/{id}`)

De arriba hacia abajo:

1. Encabezado: avatar, "Andrea, 27", ocupación, tipo de perfil.
2. **Bloque de compatibilidad** (el elemento memorable de la app): fondo `cantera-rosa`, el número "88" en Bricolage Grotesque a 56 px con "%" más pequeño, la etiqueta "Muy compatibles" y la explicación en texto corrido (`explanation`).
3. **Cómo conviven** (`criterion-row.tsx`): para orden, reuniones y visitas, una pista de 5 puntos por fila con dos marcadores, "Tú" y el nombre de la otra persona, para que se vea de un vistazo dónde coinciden. Debajo, filas simples para horario, trabajo desde casa, mascotas y tabaco ("Tú: de día. Andrea: de día.").
4. **Su cuarto** (solo si tiene cuarto): colonia, renta, amueblado, baño propio, descripción, "Disponible desde el 1 de diciembre".
5. **Sobre {nombre}**: la bio, si existe.
6. **Desglose del puntaje**: lista de los 8 criterios con su etiqueta, puntos obtenidos sobre su peso ("15 de 20") y un color según `kind`: `huasteca` para strength, `piedra` para neutral, `xoconostle` para difference.
7. Al final, enlace en `xoconostle`: "Reportar perfil".

Barra fija inferior en móvil con el botón principal "Me interesa" (o deshabilitado "Ya te interesa").

Después de "Me interesa":
- Si hay match: redirige a `/matches` y ahí se abre el diálogo de match (ver Matches).
- Si no: redirige a Explorar con el aviso "Listo. Si {nombre} también marca que le interesas, aparecerá en tus matches."

### 5. Matches (`/matches`)

- Título: "Tus matches". Texto: "Personas con las que el interés es mutuo."
- Lista: avatar, "Andrea, 27", ocupación, porcentaje, y botón principal "Escribir por WhatsApp" que abre `whatsapp_url` en una pestaña nueva.
- Diálogo de nuevo match (cuando la página llega con el flash `new_match_id`): título "Hicieron match con {nombre}", texto "Los dos marcaron que les interesa vivir juntos. Ya pueden escribirse.", botón "Escribir por WhatsApp" y botón secundario "Cerrar".
- Mensaje prellenado de WhatsApp:
  - Si el otro tiene cuarto: "Hola {nombre}, hicimos match en DepaMatch ({score}% de compatibilidad). ¿Te late platicar sobre el cuarto en {colonia}?"
  - Si tú tienes cuarto: "Hola {nombre}, hicimos match en DepaMatch ({score}% de compatibilidad). ¿Te gustaría platicar sobre el cuarto que tengo disponible?"
  - Si ninguno tiene cuarto: "Hola {nombre}, hicimos match en DepaMatch ({score}% de compatibilidad). ¿Te late que platiquemos para rentar juntos?"
- Estado vacío: "Aún no tienes matches. Cuando alguien que te interesa también marque que le interesas, aparecerá aquí." Botón: "Ir a Explorar".

### 6. Reportar perfil (diálogo desde el detalle)

- Título: "Reportar a {nombre}".
- Opciones de `ReportReason` como radio buttons y "Detalles (opcional)".
- Botón: "Enviar reporte" en `xoconostle`. Botón secundario: "Cancelar".
- Después: redirige a Explorar con el aviso "Reporte enviado. Ya no verás este perfil."

### 7. Mi perfil (`/mi-perfil`)

- Reutiliza los mismos campos del cuestionario, agrupados en secciones en una sola página (Qué buscas, Sobre ti, Vivienda, Convivencia).
- Botón: "Guardar cambios". Aviso: "Cambios guardados."
- Si cambia el tipo de perfil, la sección Vivienda cambia en vivo.

## Avisos (flash)

Comparte `flash.success` y `flash.new_match_id` desde el middleware de Inertia del starter kit (`HandleInertiaRequests`). Muéstralos con el componente de toast que ya exista en `components/ui`; si no existe, usa un `Alert` arriba del contenido que se cierra solo a los 4 segundos.

## Calidad mínima

- Navegación completa con teclado y foco visible.
- Todos los inputs con `Label` asociado.
- Probar en 390 px y en escritorio.
- Los textos con dinero y fechas llegan ya formateados desde el backend (`money_label`, `move_in_label`). Si necesitas formatear en el frontend, usa `Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 })` y `toLocaleDateString('es-MX', { day: 'numeric', month: 'long' })`.

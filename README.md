# DepaMatch

Plataforma para encontrar roomie en San Luis Potosí con base en compatibilidad real: horarios (incluidos turnos de planta), orden, visitas, presupuesto y zona. Proyecto para el hackatón RBR San Luis Potosí (12 horas, desarrollador individual).

"DepaMatch" es un nombre de trabajo. Si lo cambias, búscalo y reemplázalo en estos documentos.

## Contenido de esta carpeta

| Archivo | Para qué sirve |
|---|---|
| `AGENTS.md` | Instrucciones permanentes para el agente de Cursor. Cursor lo lee solo si está en la raíz del proyecto. |
| `docs/01-PRD.md` | Qué se construye, para quién, alcance del MVP y lo que queda fuera. |
| `docs/02-ARQUITECTURA.md` | Stack, estructura de carpetas, rutas, privacidad de datos y despliegue. |
| `docs/03-MODELO-DATOS.md` | Tablas, columnas, enums, relaciones y validaciones. |
| `docs/04-COMPATIBILIDAD.md` | Especificación completa del algoritmo de compatibilidad, con ejemplos verificados y casos de prueba. |
| `docs/05-PANTALLAS-UI.md` | Pantallas, flujos, textos de interfaz y sistema visual. |
| `docs/06-DATOS-SEMILLA.md` | Colonias, perfiles de prueba y el escenario preparado para la demo. |
| `docs/07-PLAN-Y-PROMPTS.md` | Plan hora por hora con los prompts listos para pegar en Cursor. |
| `docs/08-PITCH.md` | Guion de la presentación final y respuestas a preguntas probables. |

## Requisitos

- PHP y Composer (la versión de PHP que pida la versión actual de Laravel).
- Node.js LTS y npm.
- Instalador de Laravel: `composer global require laravel/installer`.
- Git.
- Cursor con un modelo Claude seleccionado.

## Preparación (hazlo hoy en la noche)

1. Crea el proyecto con el starter kit oficial de React:

   ```bash
   laravel new depamatch
   ```

   En las preguntas del instalador elige: starter kit **React**, autenticación **integrada de Laravel** (no WorkOS), pruebas con **Pest**, base de datos **SQLite** y que instale las dependencias de npm.

2. Copia `AGENTS.md` y la carpeta `docs/` a la raíz del proyecto recién creado (al mismo nivel que `composer.json`).

3. Verifica que arranca:

   ```bash
   cd depamatch
   composer run dev
   ```

   Abre la URL que muestra la terminal, regístrate con un usuario de prueba y confirma que ves el dashboard.

4. Haz el primer commit:

   ```bash
   git init && git add . && git commit -m "Starter kit + documentación"
   ```

5. Abre la carpeta en Cursor, selecciona un modelo Claude y usa el modo **Agent**.

6. Lee `docs/07-PLAN-Y-PROMPTS.md` y revisa la sección "Antes del evento".

Antes de escribir código del proyecto, revisa las reglas del hackatón: algunos eventos exigen que todo el código del proyecto se escriba durante el día. Preparar el entorno, la documentación y las cuentas suele estar permitido, pero confírmalo.

## Cómo trabajar con Cursor

- Trabaja por fases, en el orden de `docs/07-PLAN-Y-PROMPTS.md`. Cada fase tiene un prompt listo para pegar.
- Menciona los documentos con `@` en el chat (por ejemplo `@docs/04-COMPATIBILIDAD.md`) para que el agente los lea completos.
- Al terminar cada fase: prueba en el navegador, corre `php artisan test` y haz commit. Si una fase sale mal, regresas al commit anterior en lugar de pelear con el código.
- Si el agente propone algo fuera de alcance (chat en tiempo real, subir fotos, pagos), recházalo y recuérdale `@docs/01-PRD.md`.

## Comandos frecuentes

```bash
composer run dev                    # servidor de Laravel + Vite
php artisan migrate:fresh --seed    # reinicia la base con datos de demo
php artisan test                    # pruebas (Pest)
vendor/bin/pint                     # formato de código PHP
npm run build                       # build de producción del frontend
```

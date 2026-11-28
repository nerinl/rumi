# 06. Datos semilla y escenario de demo

Los seeders deben producir siempre el mismo resultado: usa fechas fijas para los perfiles de la demo y una semilla fija para Faker (`fake()->seed(2026)`).

Orden en `DatabaseSeeder`:

1. `NeighborhoodSeeder`
2. `DemoScenarioSeeder`
3. `RoomieProfileSeeder` (perfiles generados)

Todos los usuarios de prueba usan la contraseña `password` (la misma que usa por defecto la factory del starter kit) y correos con dominio `@depamatch.test`.

## 1. Colonias (`NeighborhoodSeeder`)

Valores **ilustrativos** para la demo. Si puedes, hoy en la noche revisa nombres y rangos con anuncios reales y ajústalos. Los jueces son locales: un rango muy fuera de la realidad se nota.

| Colonia | Renta por cuarto (MXN) | Referencia |
|---|---|---|
| Centro Histórico | 3,000 a 5,000 | Cerca de plazas, museos y transporte |
| Barrio de San Miguelito | 2,800 a 4,500 | |
| Barrio de Tlaxcala | 2,500 a 4,000 | |
| Tequisquiapan | 3,500 a 5,500 | |
| Jardín | 3,200 a 5,000 | |
| Polanco | 3,000 a 4,800 | |
| Del Valle | 3,500 a 5,500 | |
| Los Filtros | 3,000 a 4,500 | |
| Himno Nacional | 3,000 a 4,800 | |
| Las Águilas | 2,500 a 4,000 | |
| Industrial Aviación | 2,500 a 4,000 | |
| Lomas 1ª Sección | 4,500 a 7,000 | |
| Lomas 4ª Sección | 5,000 a 8,000 | |
| Club de Golf La Loma | 6,000 a 9,000 | |
| Villa Magna | 5,000 a 8,000 | |
| Villa de Pozos | 2,300 a 3,800 | Cerca de la zona industrial |
| Soledad de Graciano Sánchez | 2,000 a 3,500 | Municipio conurbado |

## 2. Escenario de demo (`DemoScenarioSeeder`)

Estos perfiles están diseñados a mano para que la demo salga igual siempre. Los puntajes ya están calculados con el algoritmo de `04-COMPATIBILIDAD.md`.

### Usuaria de demo: Mariana

| Campo | Valor |
|---|---|
| Correo | `mariana@depamatch.test` |
| Nombre | Mariana López |
| Tipo | seeking_room |
| Edad / género / prefiere | 24 / female / female |
| Ocupación | student, "Maestría en la UASLP" |
| Horario | day |
| Orden / reuniones / visitas | 4 / 2 / 2 |
| Desde casa | no |
| Mascota / acepta mascotas | no / sí |
| Fuma / acepta fumadores | no / no |
| Mudanza | 2026-12-15 |
| Presupuesto | 3,500 a 5,000 |
| Colonias preferidas | Tequisquiapan, Jardín, Centro Histórico, Del Valle |
| Teléfono | `4440000001` (ficticio) |
| Bio | "Vengo de Zacatecas a estudiar la maestría. Me gusta cocinar y en las noches leo o veo series. Busco un lugar tranquilo." |

### Perfiles que Mariana ve en Explorar (en este orden)

Todos son mujeres con `offering_room`, sin fumar, `accepts_smokers = false` y `accepts_pets = true`.

| Nombre | Edad | Ocupación | Horario | Orden / reun. / visitas | Desde casa | Mascota | Prefiere | Cuarto | Renta | Disponible | Puntaje |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Andrea Ramírez | 27 | professional, "Diseñadora gráfica" | day | 5 / 2 / 4 | sí | sí (un gato) | female | Tequisquiapan, amueblado | 4,200 | 2026-12-01 | **88** |
| Daniela Torres | 30 | health_worker, "Enfermera, turno nocturno" | night | 2 / 3 / 2 | no | no | any | Centro Histórico, baño propio | 3,800 | 2027-01-10 | **80** |
| Fernanda Ruiz | 29 | professional, "Contadora" | day | 3 / 3 / 3 | sí | no | any | Del Valle, amueblado | 4,800 | 2027-01-05 | **79** |
| Regina Castillo | 26 | student, "Doctorado en la UASLP" | mixed | 3 / 4 / 3 | no | no | female | Tequisquiapan | 4,900 | 2026-12-20 | **76** |
| Karla Méndez | 31 | self_employed, "Repostera" | mixed | 3 / 4 / 4 | sí | sí (un perro) | female | Centro Histórico | 3,600 | 2027-02-01 | **67** |
| Itzel Hernández | 35 | plant_worker, "Supervisora de calidad" | rotating | 2 / 4 / 3 | no | no | any | Jardín | 5,300 | 2027-01-20 | **54** |

Andrea tiene la bio: "Trabajo desde casa como diseñadora. Vivo con mi gata Mora, que es muy tranquila. Me gusta tener la casa en orden y los fines de semana a veces vienen amigas a cenar." El cuarto: "Cuarto amueblado con escritorio y mucha luz. Se comparten cocina, sala y baño. Internet incluido."

### Perfiles que Mariana NO debe ver (para contarlo en el pitch)

| Nombre | Por qué no aparece |
|---|---|
| Sofía Navarro | Cuarto en Jardín por 4,000, pero `smokes = true` y Mariana no acepta fumadores. |
| Paola Gutiérrez | Cuarto en Lomas 4ª Sección por 6,000: no está en sus colonias y supera su presupuesto. |

### Match previo

| Nombre | Datos |
|---|---|
| Lucía Morales | offering_room, 25, female, prefiere female, student "Estudiante de Medicina", day, 4 / 1 / 2, no trabaja desde casa, sin mascota, no fuma, cuarto en Jardín por 3,900, disponible 2026-12-10. Puntaje con Mariana: 96. |

Crea interés en ambos sentidos entre Mariana y Lucía. Así la pantalla de Matches de Mariana no empieza vacía y Lucía no aparece en Explorar.

### Interés preparado para el momento de la demo

Crea un interés de **Andrea hacia Mariana** (solo ese sentido). Cuando en la demo Mariana marque "Me interesa" en el perfil de Andrea, se produce el match en ese instante.

Para que el botón de WhatsApp abra un chat real durante la presentación, pon tu propio número (o el de alguien que te dé permiso) como teléfono de Andrea. Todos los demás teléfonos son ficticios con el formato `444000XXXX`.

### Usuario de demo secundario: Luis (historia de turnos)

Para mostrar el diferenciador de la zona industrial si hay tiempo o si un juez pregunta.

| Campo | Valor |
|---|---|
| Correo | `luis@depamatch.test` |
| Tipo | seeking_room |
| Edad / género / prefiere | 28 / male / any |
| Ocupación | plant_worker, "Operador en planta automotriz" |
| Horario | rotating |
| Orden / reuniones / visitas | 3 / 2 / 2 |
| Presupuesto | 2,500 a 3,800 |
| Colonias preferidas | Villa de Pozos, Soledad de Graciano Sánchez, Las Águilas |
| Mudanza | 2026-12-10 |
| Desde casa | no |
| Mascota / acepta mascotas | no / sí |
| Fuma / acepta fumadores | no / sí |
| Teléfono | `4440000002` (ficticio) |

Crea también estos tres cuartos para que Luis vea buenos resultados (todos sin mascota, aceptan mascotas, no fuman, prefieren `any`, no trabajan desde casa):

| Nombre | Edad / género | Ocupación | Horario | Orden / reun. / visitas | Cuarto | Renta | Disponible |
|---|---|---|---|---|---|---|---|
| Ricardo Salazar | 31 / male | plant_worker, "Técnico de mantenimiento" | rotating | 3 / 2 / 2 | Villa de Pozos | 3,000 | 2026-12-05 |
| Jorge Medina | 34 / male | plant_worker, "Almacenista, turno nocturno" | night | 3 / 1 / 2 | Soledad de Graciano Sánchez | 2,800 | 2026-12-15 |
| Alejandra Rivas | 27 / female | plant_worker, "Ingeniera de calidad" | rotating | 4 / 2 / 3 | Las Águilas | 3,400 | 2026-12-20 |

## 3. Perfiles generados (`RoomieProfileSeeder`)

Unos 40 perfiles más para que la app se vea viva. Crea un usuario por perfil con nombre de Faker en `es_MX`.

Regla importante: **los perfiles generados de tipo `offering_room` nunca tienen su cuarto en Tequisquiapan, Jardín, Centro Histórico ni Del Valle.** Así ningún perfil aleatorio desplaza a Andrea del primer lugar en la demo de Mariana.

### Arquetipos

| Arquetipo | Tipo | Ocupación y detalle | Horario | Dinero | Colonias |
|---|---|---|---|---|---|
| Estudiante foráneo | seeking_room | student, "Licenciatura en la UASLP" | day | 2,500 a 4,000 | Centro Histórico, Barrio de Tlaxcala, Barrio de San Miguelito |
| Estudiante con más presupuesto | seeking_partner | student, "Ingeniería en el Tec" | mixed | 4,000 a 6,500 | Lomas 1ª Sección, Del Valle, Tequisquiapan |
| Operador de planta | seeking_room | plant_worker, "Operador en planta automotriz" | rotating | 2,300 a 3,800 | Villa de Pozos, Soledad de Graciano Sánchez, Las Águilas |
| Ingeniero reubicado | seeking_room | professional, "Ingeniería de procesos" | day | 5,500 a 9,000 | Lomas 4ª Sección, Club de Golf La Loma, Villa Magna |
| Trabajo remoto | seeking_partner | professional, "Desarrollo de software remoto" | day (desde casa) | 4,000 a 6,000 | Polanco, Himno Nacional, Los Filtros |
| Personal de salud | seeking_room | health_worker, "Enfermería" | night | 3,000 a 4,500 | Himno Nacional, Los Filtros, Polanco |
| Dueño de casa | offering_room | self_employed u other | day | renta 3,000 a 4,500 | Barrio de San Miguelito, Polanco, Himno Nacional |
| Joven con departamento | offering_room | professional | day o mixed | renta 4,500 a 7,000 | Lomas 1ª Sección, Villa Magna, Lomas 4ª Sección |
| Casa cerca de la planta | offering_room | plant_worker | rotating o night | renta 2,300 a 3,500 | Villa de Pozos, Soledad de Graciano Sánchez, Las Águilas |
| Estudiante que subarrienda | offering_room | student | mixed | renta 2,800 a 4,000 | Barrio de Tlaxcala, Los Filtros, Industrial Aviación |

Para los de presupuesto, `budget_min` y `budget_max` se eligen dentro del rango del arquetipo con al menos 1,000 pesos de diferencia, redondeados a cientos. Para los de cuarto, la renta se redondea a cientos.

### Distribución

- Tipos: 16 `seeking_room`, 14 `offering_room`, 10 `seeking_partner`.
- Género: mitad mujeres, mitad hombres, y 2 o 3 perfiles no binarios.
- Preferencia de género: 60% `any`, 30% su mismo género, 10% el otro.
- Mascotas: 20% tiene mascota; 70% acepta mascotas.
- Tabaco: 15% fuma; 40% acepta fumadores (todos los que fuman aceptan fumadores).
- Escalas de orden, reuniones y visitas: valores de 1 a 5, con más peso en 2, 3 y 4.
- Fechas de mudanza: entre el 1 de diciembre de 2026 y el 28 de febrero de 2027.
- `occupation_detail` del arquetipo. Bios: escribe dos o tres bios cortas por arquetipo y elige una al azar. Ejemplos:
  - Operador de planta: "Trabajo por turnos en una planta en la zona industrial. Cuando estoy en casa descanso; soy de pocas visitas."
  - Ingeniero reubicado: "Me cambiaron de planta hace poco y busco algo cerca de la zona poniente. Hago ejercicio temprano."
  - Estudiante foráneo: "Vengo de Matehuala a estudiar. Me gusta salir a caminar por el centro y estudio en las tardes."

## 4. Verificación del escenario

Agrega una prueba de feature (`tests/Feature/DemoScenarioTest.php`) que corra los seeders y compruebe:

1. El feed de Mariana empieza con Andrea (88), seguida de Daniela (80), Fernanda (79), Regina (76), Karla (67) e Itzel (54), y no contiene más perfiles.
2. Sofía, Paola y Lucía no aparecen en el feed de Mariana.
3. Mariana tiene exactamente un match (Lucía).
4. Después de que Mariana marca "Me interesa" en Andrea, tiene dos matches.

Si alguna vez cambias pesos o datos, esta prueba te avisa antes de que la demo falle en vivo.

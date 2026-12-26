# TrazaLab

Sistema web para la trazabilidad de la mantención de módems en un laboratorio. Registra cada etapa por la que pasa un equipo, quién la hizo y cuándo, y muestra cuántos módems hay en cada una.

Es mi proyecto de título y está en desarrollo. Todos los datos son ficticios.

**Tecnologías:** PHP 8.4, CodeIgniter 4.7, MariaDB, y HTML, CSS y JavaScript propios.

## Qué funciona hoy

- Ingreso con tres perfiles: técnico, técnico senior y supervisor.
- Bloqueo de la cuenta por 15 minutos tras 5 intentos fallidos.
- Módems por etapa.

## Tablero Kanban

Como máximo dos tareas de desarrollo en curso; los informes no cuentan en ese límite. Una tarea pasa a «Hecho» solo cuando pasan sus pruebas. Entre paréntesis va la fecha de término planificada.

<table>
<tr>
<th width="25%">Por hacer</th>
<th width="25%">En curso</th>
<th width="25%">En revisión</th>
<th width="25%">Hecho</th>
</tr>
<tr>
<td valign="top">

- **T10** · API REST, primera versión: historia de un módem (09-01)
- **T9** · Informe 2 (10-01)
- **T11** · Catálogos, apertura y salida de la mantención (10-01)
- **T12** · Registro de etapas y armado de equipos (14-01)
- **T13** · Dashboard, indicadores y vistas de módems y SIM (18-01)
- **T14** · Exportación a CSV y análisis en BigQuery (18-01)
- **T15** · Publicación del sistema completo (19-01)
- **T16** · Plan de pruebas completo y correcciones (21-01)
- **T17** · Informe 3, repositorio público y sitio comprimido (23-01)
- **T18** · Presentación (23-01)
- **T19** · Ensayo de la presentación (25-01)

</td>
<td valign="top">

- **T3** · Entorno local y prueba del hosting (21-12)
- **T6** · Revisión y formato del informe 1 (27-12)
- **T8** · Usuarios, acceso, recuperación por correo y estilos base (07-01)

</td>
<td valign="top">

</td>
<td valign="top">

- **T1** · Levantamiento del proceso y revisión de la planilla (16-12)
- **T2** · Requerimientos y factibilidad (20-12)
- **T4** · Modelo de datos y diagramas (24-12)
- **T5** · Prototipos de las pantallas (25-12)
- **T7** · Base de datos y 10.000 registros de prueba (03-01)

</td>
</tr>
</table>

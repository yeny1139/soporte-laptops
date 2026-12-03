# Pruebas del módulo Personal Técnico (Guía 04)

- **Fecha:** 03/12/2026
- **Responsable:** Tu Nombre
- **Módulo:** Técnicos (filtros combinados, Form Requests y baja lógica)

| Caso | Acción | Resultado esperado | Obtenido | RF/RN |
| :--- | :--- | :--- | :---: | :---: |
| CP01 | Abrir `/tecnicos` | Muestra técnicos activos con etiqueta verde y contador de órdenes | OK | RF08 |
| CP02 | Cambiar filtro de estado a Inactivos / Todos | Filtra correctamente según el estado seleccionado | OK | RF09 |
| CP03 | Combinar Especialidad + búsqueda por apellido/DNI | Devuelve solo coincidencias de esa especialidad (agrupación `where`) | OK | RF08 |
| CP04 | Guardar formulario vacío | Mensajes de error en español; cuenta de usuario es opcional | OK | RF08 |
| CP05 | Ingresar DNI de 7 dígitos o DNI/código duplicado | Mensajes de error específicos en español | OK | RN01 |
| CP06 | Registrar técnico nuevo con cuenta disponible | Redirige a la ficha con aviso verde | OK | RF08 |
| CP07 | Abrir selector de cuentas al registrar otro técnico | La cuenta ya vinculada deja de aparecer disponible | OK | RF08 |
| CP08 | Editar solo la especialidad de un técnico | Guarda cambios sin falsos errores de duplicado | OK | RF08 |
| CP09 | Editar con el código o DNI de otro técnico | Rechaza con mensaje de duplicado en español | OK | RN01 |
| CP10 | Desactivar un técnico desde su ficha | Cambia badge a Inactivo e informa órdenes en curso si las tiene | OK | RF09, RN04 |
| CP11 | Activar nuevamente al técnico | Cambia badge a Activo con aviso verde | OK | RF09 |
| CP12 | Ejecutar `php artisan route:list --path=tecnicos` | 7 rutas registradas; sin ruta `DELETE` | OK | RF09 |